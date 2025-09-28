<?php

namespace CNT\User\Http\Controllers;

use App\Http\Controllers\Controller;
use CNT\User\Repository\UserRepository;

class UserPanelController extends Controller
{
    public function __construct(public UserRepository $userRepository){}

    public function index()
    {
        $find_user = $this->userRepository->getFindUser(auth()->id());
        foreach ($find_user->unreadNotifications as $notification) {
            dd($notification);
        }
    }

    public function notification()
    {
        $find_user = $this->userRepository->getFindUser(auth()->id());

        $notifications = $find_user
            ->unreadNotifications()
            ->orderBy('created_at', 'desc')
            ->get();

    }

    public function profile()
    {

    }
}
