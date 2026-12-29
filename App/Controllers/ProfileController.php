<?php

namespace App\Controllers;

use App\Services\AvatarStorage;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\User;
use Framework\Http\HttpException;

class ProfileController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        $session = $this->app->getSession();
        $error = $session->get('avatarError');
        $session->remove('avatarError');

        $profileUser = $this->findUser($request);
        if ($profileUser === null) {
            throw new HttpException(404, 'Profil používateľa neexistuje');
        }
        return $this->html([
            'error' => $error,
            'profileUser' => $profileUser,
        ]);
    }

    public function uploadAvatar(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }
        $avatarStorage = new AvatarStorage();
        $file = $request->file('avatar');
        $error = $avatarStorage->validate($file);

        if ($error !== null) {
            $this->app->getSession()->set('avatarError', $error);
            return $this->redirect($this->url('profile.index'));
        }
        $profileUser = $this->findUser($request);
        $oldAvatarPath = $profileUser->getAvatarPath();

        $fileName = $avatarStorage->upload($file);

        $profileUser->setAvatarPath($fileName);
        $profileUser->save();

        if ($oldAvatarPath !== null) {
            $avatarStorage->delete($oldAvatarPath);
        }

        return $this->redirect($this->url('profile.index'));
    }

    public function update(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }

        return $this->redirect($this->url('profile.index'));
    }

    private function findUser(Request $request): User
    {
        $userId = $this->user->getIdentity()->getId();
        $user = User::getOne($userId);
        if ($user === null) {
            throw new HttpException(404, 'Používateľ neexistuje');
        }
        return $user;
    }
}