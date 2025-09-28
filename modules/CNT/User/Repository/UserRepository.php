<?php

namespace CNT\User\Repository;

use CNT\User\Enums\UserStatus;
use CNT\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserRepository
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        return User::query()->paginate();
    }

    public function created(array $data)
    {
        [$username, $usernameCode] = $this->generateUsername($data['email'], $data['mobile'], $data['national_code']);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $username,
            'username_code' => $usernameCode,
            'mobile' => $data['mobile'],
            'national_code' => $data['national_code'],
            'status' => $data['status'],
            'password' => Hash::make($data['password']),
            'remember_token' => Str::uuid(),
        ]);

        $user->assignRole($data['role']);

        return $user;
    }

    protected function generateUsername(?string $email, ?string $mobile, ?string $nationalCode): array
    {
        $baseUsername = $email ? Str::before($email, '@') : 'user' . substr($mobile, -4);
        $hash = md5(($mobile ?? '') . ($nationalCode ?? ''));
        $num = base_convert(substr($hash, 0, 12), 16, 36);
        $shortNum = abs(crc32($hash));
        $username = $baseUsername . '-' . $num;
        return [$username, $shortNum];
    }

    public function show($id)
    {
        return User::query()->findOrFail($id);
    }

    public function getFindUser($id)
    {
        return User::query()->findOrFail($id);
    }

    public function update(array $data, int $id)
    {
        $user = $this->getFindUser($id);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->syncRoles([$data['role']]);
        return $user->update($data);
    }

    public function delete($id): ?bool
    {
        $user = $this->getFindUser($id);
        $user->roles()->detach();
        return $user->delete();
    }

    public function store(array $validated)
    {
        return DB::transaction(function () use ($validated) {

            [$username, $usernameCode] = $this->generateUsername(
                $validated['email'] ?? null,
                $validated['mobile'] ?? null,
                $validated['national_code'] ?? null
            );
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['type'] === 'email' ? $validated['email'] : null,
                'mobile' => $validated['type'] === 'mobile' ? $validated['mobile'] : null,
                'username' => $username,
                'username_code' => $usernameCode . rand(11 , 99),
                'national_code' =>  null,
                'status' => UserStatus::INACTIVE->value,
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::uuid(),
            ]);
            return $user;
        });
    }

    public function findByEmailOrMobile(array $data)
    {
        if ($data['type'] === 'email') {
            return User::where('email', $data['email'])->firstOrFail();
        }

        if ($data['type'] === 'mobile') {
            return User::where('mobile', $data['mobile'])->firstOrFail();
        }

        throw new \InvalidArgumentException("Invalid type provided.");
    }

}
