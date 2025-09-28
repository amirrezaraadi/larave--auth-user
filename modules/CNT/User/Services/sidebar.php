<?php
namespace CNT\User\Services;

use Illuminate\Support\Facades\Route;

return [
    'users' => [
        'icon' => 'x-icons.user',
        'title' => 'کاربران',
        'url' => route('manager.users.index'),
        // 'permission' => \App\Enums\Permission::MANAGE_USERS
    ],
];