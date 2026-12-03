<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class FantasyAuthenticator extends SessionAuthenticator
{
 protected function authenticate(string $username, string $password): ?IIdentity
 {
   $user = User::findByUsername($username);
   if ($user !== null && $user->verifyPassword($password)) {
       return $user;
   }
   return null;
 }
}