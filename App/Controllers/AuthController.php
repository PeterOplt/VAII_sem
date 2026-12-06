<?php

namespace App\Controllers;

use App\Configuration;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;
use App\Models\User;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        if($this->app->getAppUser()->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }
        $logged = null;
        if ($request->hasValue('submit')) {
            $logged = $this->app->getAuthenticator()->login($request->value('username'), $request->value('password'));
            if ($logged) {
                $newUser = $this->app->getAppUser();
                $page = $newUser->isAdmin() ? "admin.index" : "home.index";
                return $this->redirect($this->url($page));
            }
        }

        $message = $logged === false ? 'Bad username or password' : null;
        return $this->html(compact("message"));
    }

    /**
     * Registrácia nového používateľa.
     *
     * Zobrazí registračný formulár a spracuje ho. Pri chybách vráti formulár s chybami a vyplneným menom
     * a e-mailom. Po úspechu uloží používateľa (heslo iba ako hash), prihlási ho a presmeruje na Domov.
     * Prihláseného používateľa hneď presmeruje na Domov.
     *
     * @throws Exception
     */
    public function register(Request $request): Response
    {
        if ($this->app->getAppUser()->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $errors = [];
        $username = '';
        $email = '';

        if ($request->hasValue('submit')) {
            $username = trim((string)$request->value('username'));
            $email = trim((string)$request->value('email'));
            $password = (string)$request->value('password');
            $confirmPassword = (string)$request->value('confirm_password');

            $errors = $this->validateRegistration($username, $email, $password, $confirmPassword);

            if (empty($errors)) {
                // Rolu a body zámerne nenastavujeme: model má predvolene "user" a 0,
                // takže sa nikto nezaregistruje ako admin podvrhnutím poľa v requeste.
                $newUser = new User();
                $newUser->setUsername($username);
                $newUser->setEmail($email);
                $newUser->setPassword($password);
                $newUser->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(compact('errors', 'username', 'email'));
    }

    /**
     * Serverová validácia registračného formulára.
     *
     * @return string[] Chybové hlásenia; prázdne pole znamená, že údaje sú v poriadku.
     */
    private function validateRegistration(
        string $username,
        string $email,
        string $password,
        string $confirmPassword
    ): array {
        $errors = [];

        $usernameLength = mb_strlen($username);
        if ($usernameLength < 3 || $usernameLength > 50) {
            $errors[] = 'Používateľské meno musí mať 3 až 50 znakov.';
        } elseif (User::findByUsername($username) !== null) {
            $errors[] = 'Toto používateľské meno je už obsadené.';
        }

        if (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Zadaj platnú e-mailovú adresu.';
        } elseif (User::findByEmail($email) !== null) {
            $errors[] = 'Účet s týmto e-mailom už existuje.';
        }

        if (mb_strlen($password) < 8) {
            $errors[] = 'Heslo musí mať aspoň 8 znakov.';
        } elseif ($password !== $confirmPassword) {
            $errors[] = 'Heslá sa nezhodujú.';
        }

        return $errors;
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }
}
