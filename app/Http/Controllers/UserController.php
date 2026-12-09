<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::orderBy('username')->simplePaginate(20)]);
    }

    public function create(): View
    {
        return view('users.form', ['account' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->save(new User, $request->validated());

        return to_route('users.index')->with('status', 'Usuario registrado.');
    }

    public function edit(User $user): View
    {
        return view('users.form', ['account' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->save($user, $request->validated());

        return to_route('users.index')->with('status', 'Usuario actualizado.');
    }

    private function save(User $user, array $data): void
    {
        if (($data['password'] ?? null) === null) {
            unset($data['password']);
        }

        try {
            $user->fill($data)->save();
        } catch (UniqueConstraintViolationException) {
            $usernameTaken = User::query()->where('username', $data['username'])->whereKeyNot($user->id)->exists();
            $field = $usernameTaken ? 'username' : 'email';

            throw ValidationException::withMessages([$field => UserRequest::fieldMessages()[$field.'.unique']]);
        }
    }
}
