<?php

namespace CNT\User\Providers;

use App\Support\Sidebar;
use CNT\User\Events\Auth\UserRegisteredEvent;
use CNT\User\Events\Auth\UserVerifiedEvent;
use CNT\User\Events\ForgotPasswordEvent;
use CNT\User\Listeners\Auth\SendWelcomeNotificationListener;
use CNT\User\Listeners\Auth\UserRegisteredListener;
use CNT\User\Listeners\ForgotPasswordListener;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/user-routes.php');
        $this->loadFactoriesFrom(__DIR__ . '/../Database/Factories');
        $this->loadViewsFrom(__DIR__.'/../Resources/Views', 'User');

    }
    public function boot(): void
    {
        Event::listen(UserRegisteredEvent::class, UserRegisteredListener::class);
        Event::listen(UserVerifiedEvent::class, SendWelcomeNotificationListener::class);
        Event::listen(ForgotPasswordEvent::class, ForgotPasswordListener::class);

        Sidebar::update('manager', 'users', [
            'icon' => "icons.user" ,
            'title' => 'کاربران',
            'url' =>  route('manager.users.index'),
//            'permission' => Permission::PERMISSION_MANAGE_USERS,
            'order' => 2,
        ]);
    }
}
