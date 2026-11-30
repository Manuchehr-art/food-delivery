<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\View;

abstract class Controller
{
    protected ?View $view = null;
    private ?array $cachedUser = null;
    private bool $userLoaded = false;

    public function __construct()
    {
        $this->view = new View(BASE_PATH . '/views');
    }

    protected function currentUser(): ?array
    {
        if (!$this->userLoaded) {
            $this->userLoaded = true;
            if (!empty($_SESSION['uid'])) {
                $stmt = Database::connection()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
                $stmt->execute([$_SESSION['uid']]);
                $this->cachedUser = $stmt->fetch() ?: null;
            }
        }
        return $this->cachedUser;
    }

    protected function requireRole(string $role): array
    {
        $u = $this->currentUser();
        if (!$u) {
            $this->flash('Лутфан аввал ворид шавед');
            $this->redirect('/login');
        }
        if ($u['role'] !== $role) {
            $this->abort(403, 'Дастрасӣ нест');
        }
        return $u;
    }

    protected function flash(string $message): void
    {
        $_SESSION['flash'][] = $message;
    }

    protected function getView(): View
    {
        if ($this->view === null) {
            $this->view = new View(BASE_PATH . '/views');
        }
        return $this->view;
    }

    protected function render(string $template, array $data = [], int $status = 200, string $layout = 'layout'): void
    {
        http_response_code($status);
        echo $this->getView()->render($template, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $this->getView()->url($path));
        exit;
    }

    protected function abort(int $code, string $message = ''): never
    {
        http_response_code($code);
        echo $this->getView()->render('errors/404', [
            'title' => 'Ошибка ' . $code,
            'message' => $message,
        ]);
        exit;
    }
}