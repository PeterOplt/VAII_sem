<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\AppUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class FantasyAuthenticator extends SessionAuthenticator
{

    private ?AppUser $appUser = null;
     protected function authenticate(string $username, string $password): ?IIdentity
     {
       $user = User::findByUsername($username);
       if ($user !== null && $user->verifyPassword($password)) {
           return $user;
       }
       return null;
     }

     public function getUser(): AppUser
     {
         $sessionUser = parent::getUser();
         if (!$sessionUser->isLoggedIn()) {
            return $sessionUser;
         }

         if ($this->appUser === null) {
             $userId = $sessionUser->getId();
             $user = User::getOne($userId);
             $this->appUser = new AppUser($user);
         }

         return $this->appUser;
     }
}