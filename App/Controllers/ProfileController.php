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

        $userId = $this->user->getIdentity()->getId();
        $profileUser = User::getOne($userId);
        if ($profileUser === null) {
            throw new HttpException(404, 'Profil používateľa neexistuje');
        }
        return $this->html([
            'profileUser' => $profileUser,
        ]);
    }

    public function uploadAvatar(Request $request): Response
    {
        if(!$request->isPost()) {
            throw new HttpException(405, 'Method not allowed');
        }

        $file = $request->file('avatar');
        $error = (new AvatarStorage())->validate($file);
        if ($error !== null) {
            $this->app->getSession()->set('Avatarerror', $error);
            return $this->redirect($this->url('home.index'));
        }
        return $this->redirect($this->url('profile.index'));
    }
}