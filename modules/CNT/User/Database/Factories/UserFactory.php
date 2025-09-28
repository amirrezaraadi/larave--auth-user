<?php

namespace CNT\User\Database\Factories;

use CNT\User\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use CNT\User\Enums\UserStatus;

class UserFactory extends Factory
{
    /**
     * مدل مرتبط با این فکتوری
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * پسورد پیش‌فرض
     */
    protected static ?string $password;

    /**
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'username' => $this->faker->unique()->userName(),
            'mobile' => $this->faker->unique()->numerify('09#########'),
            'headline' => $this->faker->sentence(6),
            'bio' => $this->faker->paragraph(),
            'status' => UserStatus::ACTIVE->value, // یا یک عدد ثابت مثل 1
            'ip' => $this->faker->ipv4(),
            'username_code' => $this->faker->unique()->numberBetween(100000, 999999),
            'telegram' => '@' . $this->faker->unique()->userName(),
            'national_code' => $this->faker->unique()->numerify('##########'),
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * حالت: ایمیل تایید نشده
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
