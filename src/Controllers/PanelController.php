<?php
namespace App\Controllers;

use App\Core\Database;
use App\Services\OrderService;
use Throwable;

final class PanelController extends Controller
{
    public function index(): void
    {
        $u = $this->currentUser();
        if (!$u) {
            $this->redirect('/login');
        }
        if ($u['role'] === 'customer') {
            $this->redirect('/orders');
        }

        $db = Database::connection();
        OrderService::assignCouriers($db);

        if ($u['role'] === 'restaurant') {
            $this->restaurantDash($u, $db);
        } elseif ($u['role'] === 'courier') {
            $this->courierDash($u, $db);
        } elseif ($u['role'] === 'admin') {
            $this->adminDash($db);
        } else {
            $this->abort(403, 'Дастрасӣ нест');
        }
    }

    private function myRest(array $u, \PDO $db): array
    {
        $st = $db->prepare('SELECT * FROM restaurants WHERE owner_id = ?');
        $st->execute([$u['id']]);
        $r = $st->fetch();
        if (!$r) {
            $this->abort(403, 'Қаҳвахона ёфт нашуд');
        }
        return $r;
    }

    private function myCour(array $u, \PDO $db): array
    {
        $st = $db->prepare('SELECT * FROM couriers WHERE user_id = ?');
        $st->execute([$u['id']]);
        $c = $st->fetch();
        if (!$c) {
            $this->abort(403, 'Курйер ёфт нашуд');
        }
        return $c;
    }

    private function restaurantDash(array $u, \PDO $db): void
    {
        $r = $this->myRest($u, $db);

        $ordStmt = $db->prepare('
            SELECT o.*, u.name AS uname, cu.name AS cname
            FROM orders o
            JOIN users u ON u.id = o.user_id
            LEFT JOIN couriers c ON c.id = o.courier_id
            LEFT JOIN users cu ON cu.id = c.user_id
            WHERE o.restaurant_id = ?
            ORDER BY o.id DESC
            LIMIT 40
        ');
        $ordStmt->execute([$r['id']]);
        $orders = OrderService::withItems($ordStmt->fetchAll(), $db);

        $menuStmt = $db->prepare('SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY id DESC');
        $menuStmt->execute([$r['id']]);
        $menu = $menuStmt->fetchAll();

        $dailyStmt = $db->prepare("
            SELECT DATE(created_at) AS d, COUNT(*) AS n, SUM(total) AS s
            FROM orders
            WHERE restaurant_id = ? AND status = 'delivered'
            GROUP BY d
            ORDER BY d DESC
            LIMIT 7
        ");
        $dailyStmt->execute([$r['id']]);
        $daily = $dailyStmt->fetchAll();

        $topStmt = $db->prepare("
            SELECT m.name, SUM(oi.qty) AS n
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            JOIN menu_items m ON m.id = oi.menu_item_id
            WHERE o.restaurant_id = ? AND o.status = 'delivered'
            GROUP BY m.id
            ORDER BY n DESC
            LIMIT 5
        ");
        $topStmt->execute([$r['id']]);
        $top = $topStmt->fetchAll();

        $this->render('panels/restaurant', [
            'title' => $r['name'] . ' — Панел',
            'active' => 'dash',
            'rest' => $r,
            'orders' => $orders,
            'menu' => $menu,
            'daily' => $daily,
            'top' => $top,
        ]);
    }

    public function rPrepare(int $id): void
    {
        $u = $this->requireRole('restaurant');
        $db = Database::connection();
        $r = $this->myRest($u, $db);
        $db->prepare("UPDATE orders SET status = 'preparing' WHERE id = ? AND restaurant_id = ? AND status = 'accepted'")
           ->execute([$id, $r['id']]);
        OrderService::assignCouriers($db);
        $this->flash('Фармоиш ба омодасозӣ гузашт');
        $this->redirect('/dash');
    }

    public function rCancel(int $id): void
    {
        $u = $this->requireRole('restaurant');
        $db = Database::connection();
        $r = $this->myRest($u, $db);
        $db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND restaurant_id = ? AND status = 'accepted'")
           ->execute([$id, $r['id']]);
        $this->flash('Фармоиш рад карда шуд');
        $this->redirect('/dash');
    }

    public function rProfile(): void
    {
        $u = $this->requireRole('restaurant');
        $db = Database::connection();
        $r = $this->myRest($u, $db);
        $cat = trim($_POST['category'] ?? '') ?: 'Дигар';
        $db->prepare('UPDATE restaurants SET description = ?, image = ?, category = ? WHERE id = ?')
           ->execute([trim($_POST['description'] ?? ''), trim($_POST['image'] ?? ''), $cat, $r['id']]);
        $this->flash('Профил захира шуд');
        $this->redirect('/dash');
    }

    public function rMenuAdd(): void
    {
        $u = $this->requireRole('restaurant');
        $db = Database::connection();
        $r = $this->myRest($u, $db);
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        if ($name === '' || $price <= 0) {
            $this->flash('Ном ва нархи таомро дуруст ворид кунед');
            $this->redirect('/dash');
        }
        $db->prepare('INSERT INTO menu_items(restaurant_id, name, description, price, image) VALUES(?, ?, ?, ?, ?)')
           ->execute([$r['id'], $name, trim($_POST['description'] ?? ''), $price, trim($_POST['image'] ?? '')]);
        $this->flash('Таом илова шуд');
        $this->redirect('/dash');
    }

    public function rMenuToggle(int $id): void
    {
        $u = $this->requireRole('restaurant');
        $db = Database::connection();
        $r = $this->myRest($u, $db);
        $db->prepare('UPDATE menu_items SET is_active = 1 - is_active WHERE id = ? AND restaurant_id = ?')
           ->execute([$id, $r['id']]);
        $this->redirect('/dash');
    }

    private function courierDash(array $u, \PDO $db): void
    {
        $c = $this->myCour($u, $db);

        $doneStmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE courier_id = ? AND status = 'delivered' AND DATE(updated_at) = CURDATE()");
        $doneStmt->execute([$c['id']]);
        $done = (int)$doneStmt->fetchColumn();

        $ordStmt = $db->prepare('
            SELECT o.*, r.name AS rname, u.name AS uname, u.phone
            FROM orders o
            JOIN restaurants r ON r.id = o.restaurant_id
            JOIN users u ON u.id = o.user_id
            WHERE o.courier_id = ?
            ORDER BY o.id DESC
            LIMIT 20
        ');
        $ordStmt->execute([$c['id']]);
        $orders = $ordStmt->fetchAll();

        $this->render('panels/courier', [
            'title' => 'Панели курйер — FoodGo',
            'active' => 'dash',
            'free' => (int)$c['is_free'],
            'done' => $done,
            'orders' => $orders,
        ]);
    }

    public function cStatus(int $id): void
    {
        $u = $this->requireRole('courier');
        $db = Database::connection();
        $c = $this->myCour($u, $db);

        $st = $db->prepare('SELECT * FROM orders WHERE id = ? AND courier_id = ?');
        $st->execute([$id, $c['id']]);
        $o = $st->fetch();

        if ($o && $o['status'] === 'preparing') {
            $db->prepare("UPDATE orders SET status = 'on_the_way' WHERE id = ?")->execute([$o['id']]);
            $this->flash('Фармоиш дар роҳ аст');
        } elseif ($o && $o['status'] === 'on_the_way') {
            $db->prepare("UPDATE orders SET status = 'delivered' WHERE id = ?")->execute([$o['id']]);
            $db->prepare('UPDATE couriers SET is_free = 1, last_done = NOW() WHERE id = ?')->execute([$c['id']]);
            OrderService::assignCouriers($db);
            $this->flash('Фармоиш расонида шуд!');
        }
        $this->redirect('/dash');
    }

    private function adminDash(\PDO $db): void
    {
        $rests = $db->query('SELECT r.id, r.name, u.email FROM restaurants r JOIN users u ON u.id = r.owner_id')->fetchAll();
        $couriers = $db->query('SELECT c.id, u.name, u.email, c.is_free FROM couriers c JOIN users u ON u.id = c.user_id')->fetchAll();
        $stats = $db->query("SELECT COUNT(*) AS n, COALESCE(SUM(total), 0) AS s FROM orders WHERE status = 'delivered'")->fetch();
        $users = (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $orders = $db->query('SELECT o.id, o.total, o.status, r.name AS rname, u.name AS uname FROM orders o JOIN restaurants r ON r.id = o.restaurant_id JOIN users u ON u.id = o.user_id ORDER BY o.id DESC LIMIT 12')->fetchAll();

        $this->render('panels/admin', [
            'title' => 'Панели маъмур — FoodGo',
            'active' => 'dash',
            'rests' => $rests,
            'couriers' => $couriers,
            'stats' => $stats,
            'users' => $users,
            'orders' => $orders,
        ]);
    }

    public function adminAdd(): void
    {
        $this->requireRole('admin');
        $db = Database::connection();
        $type = $_POST['type'] ?? '';
        $role = $type === 'courier' ? 'courier' : 'restaurant';
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $this->flash('Маълумотро дуруст пур кунед (парол ≥ 6)');
            $this->redirect('/dash');
        }

        $exists = $db->prepare('SELECT id FROM users WHERE email = ?');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $this->flash('Email аллакай ҳаст');
            $this->redirect('/dash');
        }

        $db->prepare('INSERT INTO users(name, email, password, role) VALUES(?, ?, ?, ?)')
           ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        $uid = (int)$db->lastInsertId();

        if ($type === 'courier') {
            $db->prepare('INSERT INTO couriers(user_id) VALUES(?)')->execute([$uid]);
        } else {
            $db->prepare('INSERT INTO restaurants(owner_id, name, description) VALUES(?, ?, ?)')
               ->execute([$uid, $name, 'Қаҳвахонаи нав']);
        }

        $this->flash('Илова карда шуд');
        $this->redirect('/dash');
    }

    public function adminDelete(): void
    {
        $this->requireRole('admin');
        $db = Database::connection();
        $type = $_POST['type'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        $sql = $type === 'courier'
            ? 'SELECT user_id AS x FROM couriers WHERE id = ?'
            : 'SELECT owner_id AS x FROM restaurants WHERE id = ?';
        $st = $db->prepare($sql);
        $st->execute([$id]);
        $uid = (int)($st->fetch()['x'] ?? 0);

        try {
            $db->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            $this->flash('Нест карда шуд');
        } catch (Throwable $e) {
            $this->flash('Бо фармоишҳо вобаста аст, нест намешавад');
        }
        $this->redirect('/dash');
    }
}
