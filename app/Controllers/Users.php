<?php

namespace App\Controllers;

use App\Libraries\ImageUploader;
use App\Models\UserModel;

/**
 * Staff (user) accounts. Passwords are hashed by UserModel before saving.
 */
class Users extends BaseController
{
    private const AVATAR_FOLDER = 'avatars';

    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index(): string
    {
        return view('users/index', [
            'users' => $this->users->orderBy('full_name', 'ASC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->form(['username' => '', 'full_name' => '', 'avatar' => null]);
    }

    public function create()
    {
        $user = $this->input();

        if (! $this->validateUser($user, null)) {
            return $this->form($user + ['avatar' => null], $this->validator->getErrors());
        }

        $avatar = $this->request->getFile('avatar');
        if (ImageUploader::wasChosen($avatar)) {
            $user['avatar'] = (new ImageUploader())->store($avatar, self::AVATAR_FOLDER, 300, 300);
        }

        $user['created_at'] = date('Y-m-d H:i:s');
        $this->users->insert($user);

        return redirect()->to(site_url('users'))->with('success', 'Staff account created.');
    }

    public function edit(int $id): string
    {
        return $this->form($this->findOrFail($this->users, $id, 'Staff member'));
    }

    public function update(int $id)
    {
        $existing = $this->findOrFail($this->users, $id, 'Staff member');
        $user     = $this->input();

        if (! $this->validateUser($user, $id)) {
            return $this->form(array_merge($existing, $user), $this->validator->getErrors());
        }

        $avatar = $this->request->getFile('avatar');
        if (ImageUploader::wasChosen($avatar)) {
            $uploader = new ImageUploader();
            $user['avatar'] = $uploader->store($avatar, self::AVATAR_FOLDER, 300, 300);
            $uploader->delete(self::AVATAR_FOLDER, $existing['avatar']);
        }

        // A blank password means "keep the current password" (UserModel removes it).
        $this->users->update($id, $user);

        if ($id === $this->currentUserId()) {
            session()->set(['username' => $user['username'], 'full_name' => $user['full_name']]);
        }

        return redirect()->to(site_url('users'))->with('success', 'Staff account updated.');
    }

    /**
     * POST /users/{id}/delete
     */
    public function delete(int $id)
    {
        $user = $this->findOrFail($this->users, $id, 'Staff member');

        if ($id === $this->currentUserId()) {
            return redirect()->to(site_url('users'))->with('error', 'You cannot delete the account you are logged in with.');
        }

        $sales = $this->users->salesCount($id);
        if ($sales > 0) {
            return redirect()->to(site_url('users'))
                ->with('error', $user['full_name'] . ' recorded ' . $sales . ' sale(s) and cannot be deleted, so the sales history stays complete.');
        }

        $this->users->delete($id);
        (new ImageUploader())->delete(self::AVATAR_FOLDER, $user['avatar']);

        return redirect()->to(site_url('users'))->with('success', $user['full_name'] . ' was deleted.');
    }

    private function input(): array
    {
        return [
            'username'         => trim((string) $this->request->getPost('username')),
            'full_name'        => trim((string) $this->request->getPost('full_name')),
            'password'         => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];
    }

    /**
     * @param int|null $id null when creating a new account
     */
    private function validateUser(array &$user, ?int $id): bool
    {
        $unique = $id === null ? 'is_unique[users.username]' : 'is_unique[users.username,id,' . $id . ']';
        $passwordRequired = $id === null ? 'required' : 'permit_empty';

        $rules = [
            'username' => [
                'rules'  => 'required|max_length[50]|alpha_numeric_punct|' . $unique,
                'errors' => ['is_unique' => 'That username is already taken.'],
            ],
            'full_name' => ['label' => 'full name', 'rules' => 'required|max_length[100]'],
            'password'  => $passwordRequired . '|min_length[8]|max_length[72]',
            'password_confirm' => [
                'label'  => 'password confirmation',
                'rules'  => 'matches[password]',
                'errors' => ['matches' => 'The two passwords do not match.'],
            ],
        ];

        if (ImageUploader::wasChosen($this->request->getFile('avatar'))) {
            $rules += ImageUploader::rules('avatar', 'profile picture');
        }

        $valid = $this->validateData($user, $rules);

        // Never send passwords back to the form, and never save the confirmation field.
        unset($user['password_confirm']);
        if (! $valid) {
            unset($user['password']);
        }

        return $valid;
    }

    private function form(array $user, array $errors = []): string
    {
        $isNew = empty($user['id']);

        return view('users/form', [
            'title'       => $isNew ? 'Add Staff Member' : 'Edit Staff Member',
            'action'      => $isNew ? site_url('users') : site_url('users/' . $user['id']),
            'submitLabel' => $isNew ? 'Create Account' : 'Save Changes',
            'user'        => $user,
            'isNew'       => $isNew,
            'errors'      => $errors,
        ]);
    }
}
