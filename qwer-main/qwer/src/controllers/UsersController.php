<?php
namespace src\controllers;

use src\exceptions\InvalidArgumentException;
use src\models\User;
use src\models\UserAuthService;

class UsersController extends Controller
{
    public function signUp()
    {
        if (!empty($_POST)) {
            try {
                $user = User::signUp($_POST);
                UserAuthService::createToken($user);
                header('Location: ../articles/');
                exit;
            } catch (InvalidArgumentException $e) {
                $this->view->renderHtml('users/signUp.php', ['error' => $e->getMessage()]);
                return;
            }
        }
        $this->view->renderHtml('users/signUp.php');
    }

    public function logIn()
    {
        if (!empty($_POST)) {
            try {
                $user = User::logIn($_POST);
                UserAuthService::createToken($user);
                header('Location: ../articles/');
                exit;
            } catch (InvalidArgumentException $e) {
                $this->view->renderHtml('users/logIn.php', ['error' => $e->getMessage()]);
                return;
            }
        }
        $this->view->renderHtml('users/logIn.php');
    }

    public function logOut()
    {
        $user = UserAuthService::getUserByToken();
        if ($user !== null) {
            $user->refreshAuthToken();
            $user->save();
        }
        UserAuthService::deleteToken();
        
        header('Location: ../articles/');
        exit;
    }

    public function allUsers()
    {
        $users = User::findAll();
        $this->view->renderHtml('users/all.php', ['users' => $users]);
    }

    public function all()
    {
    $users = User::findAll(); 
    $this->view->renderHtml('users/all.php', ['users' => $users]);
    }

}