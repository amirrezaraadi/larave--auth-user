<?php namespace CNT\User\Http\Controllers;

use App\Http\Controllers\Controller;
use CNT\User\Enums\UserStatus;
use CNT\User\Events\Auth\UserRegisteredEvent;
use CNT\User\Events\Auth\UserVerifiedEvent;
use CNT\User\Events\ForgotPasswordEvent;
use CNT\User\Http\Requests\CheckCodeRequest;
use CNT\User\Http\Requests\ForgotPasswordRequest;
use CNT\User\Http\Requests\ResendCodeRequest;
use CNT\User\Http\Requests\UserLoginRequest;
use CNT\User\Http\Requests\UserRegisterRequest;
use CNT\User\Models\User;
use CNT\User\Repository\UserRepository;
use CNT\User\Services\CodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthUserController extends Controller
{
    public function __construct(public UserRepository $repo)
    {
    }

    public function showRegister()
    {
        return view('User::Auth.register');
    }

    public function register(UserRegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            return $this->repo->store($request->validated());
        });
        event(new UserRegisteredEvent($user, $request->validated()['type']));
        return redirect(route('auth.show-verify', ['key' => $user->remember_token, 'type' => $request->email_or_mobile]));
    }

    public function showLogin()
    {
        return view('User::Auth.login');
    }

    public function login(UserLoginRequest $request)
    {
        $data = $request->validated();
        $credentials = ['password' => $data['password'],];
        if ($data['type'] === 'email') {
            $credentials['email'] = $data['email'];
        } elseif ($data['type'] === 'mobile') {
            $credentials['mobile'] = $data['mobile'];
        }
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return redirect()->route('front.landing');
        }
        return back()->withErrors(['email_or_mobile' => 'اطلاعات ورود معتبر نیست.',]);
    }

    public function showVerify(string $key, \Illuminate\Http\Request $request)
    {
        $type = $request->query('type');
        return view('User::Auth.verify', ['key' => $key, 'type' => $type,]);
    }

    public function verify(CheckCodeRequest $request, string $key)
    {
        $validated = $request->validated();
        $user = User::where('remember_token', $key)->first();
        if (!$user) {
            return redirect()->back()->withErrors(['key' => 'کاربر یافت نشد یا لینک نامعتبر است.']);
        }
        $data = CodeService::get($user->id);
        if (!$data) {
            return redirect()->back()->withErrors(['code' => 'کد منقضی شده یا موجود نیست.']);
        }
        $expectedType = $data['type'] ?? null;
        $inputCode = $validated['code'];
        $ok = CodeService::check($user->id, $inputCode, $expectedType);
        if (!$ok) {
            return redirect()->back()->withErrors(['code' => 'کد وارد شده صحیح نمی‌باشد.']);
        }
        DB::transaction(function () use ($user, $expectedType) {
            if ($expectedType === 'email') {
                if (is_null($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }
            } elseif ($expectedType === 'mobile') {
                if (is_null($user->mobile_verified_at)) {
                    $user->mobile_verified_at = now();
                }
            }
            $user->status = $user->status === 'active' ? $user->status : UserStatus::ACTIVE->value;
            $user->remember_token = Str::uuid();
            $user->save();
        });
        event(new UserVerifiedEvent($user, $expectedType));
        Auth::loginUsingId($user->id);
        return redirect()->route('front.landing');
    }

    public function resendCode(ResendCodeRequest $request)
    {
        $data = $request->validated();
        $user = $this->repo->findByEmailOrMobile($data);
        $chach = CodeService::get($user->id);
        if ($chach) {
            CodeService::delete($user->id);
        }
        event(new UserRegisteredEvent($user, $data['type']));
        return back()->with('status', 'کد تایید دوباره ارسال شد.');
    }

    public function showResetPassword(): View
    {
        return view("User::Auth.reset-password.reset-password");
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $data = $request->validated();
        $user = $this->repo->findByEmailOrMobile($data);
        event(new ForgotPasswordEvent($user, $data['type']));
        return redirect(route('auth.confirm-forgot-password', ['key' => $user->remember_token, 'type' => $request->email_or_mobile]));
    }

    public function confirmForgotPassword(string $key, \Illuminate\Http\Request $request)
    {
        $type = $request->query('type');
        return view("User::Auth.reset-password.show-verify-forgot-password", ['key' => $key, 'type' => $type,]);
    }
}
