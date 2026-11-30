<?php
namespace App\Controllers;

use App\Core\Database;

final class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->currentUser()) {
            $u = $this->currentUser();
            $this->redirect($u['role'] === 'customer' ? '/' : '/dash');
        }
        $error = $_SESSION['auth_error'] ?? null;
        $oldEmail = $_SESSION['auth_old_email'] ?? '';
        unset($_SESSION['auth_error'], $_SESSION['auth_old_email']);

        $this->render('auth/login', [
            'title' => 'Ворид шудан — FoodGo',
            'active' => 'login',
            'error' => $error,
            'oldEmail' => $oldEmail,
        ], 200, 'layout');
    }

    public function authenticate(): void
    {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = Database::connection()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['auth_error'] = 'Email ё парол нодуруст аст';
            $_SESSION['auth_old_email'] = $email;
            $this->flash('Email ё парол нодуруст аст');
            $this->redirect('/login');
        }

        $_SESSION['uid'] = (int)$user['id'];
        $this->flash('Хуш омадед, ' . $user['name'] . '!');
        $this->redirect($user['role'] === 'customer' ? '/' : '/dash');
    }

    public function showRegister(): void
    {
        if ($this->currentUser()) {
            $this->redirect('/');
        }
        $error = $_SESSION['reg_error'] ?? null;
        $old = $_SESSION['reg_old'] ?? [];
        unset($_SESSION['reg_error'], $_SESSION['reg_old']);

        $this->render('auth/register', [
            'title' => 'Сабти ном — FoodGo',
            'active' => 'login',
            'error' => $error,
            'old' => $old,
        ], 200, 'layout');
    }

    public function register(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if (strlen($password) < 6 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '') {
            $_SESSION['reg_error'] = 'Маълумотро дуруст пур кунед (парол ≥ 6)';
            $_SESSION['reg_old'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
            $this->flash('Маълумотро дуруст пур кунед (парол ≥ 6)');
            $this->redirect('/register');
        }

        $db = Database::connection();
        $exists = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $_SESSION['reg_error'] = 'Ин email аллакай ҳаст';
            $_SESSION['reg_old'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
            $this->flash('Ин email аллакай ҳаст');
            $this->redirect('/register');
        }

        $stmt = $db->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
        $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);

        $_SESSION['uid'] = (int)$db->lastInsertId();
        $this->flash('Сабти ном бо муваффақият анҷом ёфт!');
        $this->redirect('/');
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ' . $this->getView()->url('/'));
        exit;
    }
}
