<?php

namespace CNT\User\Http\Controllers;
use App\Http\Controllers\Controller;
use CNT\User\Http\Requests\CreateUserRequest;
use CNT\User\Http\Requests\UpdateUserRequest;
use CNT\User\Repository\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(public UserRepository $userRepo){}

    public function index():View
    {
        $users = $this->userRepo->index();
        return view('User::users.index', compact('users'));
    }

    public function create():View
    {
        return view('User::users.create');
    }

    public function store(CreateUserRequest $request): RedirectResponse
    {
        $this->userRepo->created($request->validated());
        // TODO send message notification
        return redirect()->route('manager.users.index');
    }

    public function edit($id):View
    {
        $user = $this->userRepo->getFindUser($id);
        return view('User::users.edit' , compact('user'));
    }

    public function update(UpdateUserRequest $request , $id): RedirectResponse
    {
        $this->userRepo->update($request->validated() , $id);
        return redirect()->route('manager.users.index');
    }

    public function destroy($id): RedirectResponse
    {
        $this->userRepo->delete($id);
        return redirect()->route('manager.users.index');
    }

}
