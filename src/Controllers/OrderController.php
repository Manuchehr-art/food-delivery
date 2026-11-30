<?php
namespace App\Controllers;

use App\Core\Database;
use App\Services\OrderService;
use Throwable;

final class OrderController extends Controller
{
    public function index(): void
    {
        $u = $this->requireRole('customer');
        $db = Database::connection();

        $stmt = $db->prepare('
            SELECT o.*, r.name AS rname, cu.name AS cname,
                   (SELECT rating FROM reviews WHERE order_id = o.id) AS rating
            FROM orders o
            JOIN restaurants r ON r.id = o.restaurant_id
            LEFT JOIN couriers c ON c.id = o.courier_id
            LEFT JOIN users cu ON cu.id = c.user_id
            WHERE o.user_id = ?
            ORDER BY o.id DESC
        ');
        $stmt->execute([$u['id']]);
        $orders = OrderService::withItems($stmt->fetchAll(), $db);

        $this->render('orders/index', [
            'title' => 'Утоқи шахсӣ — FoodGo',
            'active' => 'orders',
            'orders' => $orders,
        ]);
    }

    public function place(): void
    {
        $u = $this->requireRole('customer');
        $addr = trim($_POST['address'] ?? '');
        $note = substr(trim($_POST['note'] ?? ''), 0, 200);
        $cart = $_SESSION['cart'] ?? [];
        $rid = (int)($_SESSION['cart_rest'] ?? 0);

        if ($addr === '' || empty($cart) || $rid <= 0) {
            $this->flash('Суроға ва сабадро пур кунед');
            $this->redirect('/cart');
        }

        $db = Database::connection();
        $db->beginTransaction();
        try {
            $tot = 0;
            $rows = [];
            $itemStmt = $db->prepare('SELECT id, price FROM menu_items WHERE id = ? AND restaurant_id = ? AND is_active = 1');

            foreach ($cart as $id => $q) {
                $itemStmt->execute([(int)$id, $rid]);
                $m = $itemStmt->fetch();
                $n = max(1, min(50, (int)$q));
                if ($m) {
                    $tot += $m['price'] * $n;
                    $rows[] = [$m['id'], $n, $m['price']];
                }
            }

            if (empty($rows)) {
                $db->rollBack();
                $this->flash('Сабад холӣ аст');
                $this->redirect('/cart');
            }

            $cols = array_column($db->query('SHOW COLUMNS FROM orders')->fetchAll(), 'Field');
            if (in_array('note', $cols, true) && in_array('delivery_fee', $cols, true)) {
                $insOrder = $db->prepare('INSERT INTO orders(user_id, restaurant_id, address, total, note, delivery_fee) VALUES(?, ?, ?, ?, ?, 5)');
                $insOrder->execute([$u['id'], $rid, $addr, $tot + 5, $note]);
            } else {
                $insOrder = $db->prepare('INSERT INTO orders(user_id, restaurant_id, address, total) VALUES(?, ?, ?, ?)');
                $insOrder->execute([$u['id'], $rid, $addr, $tot + 5]);
            }
            $oid = (int)$db->lastInsertId();

            $insItem = $db->prepare('INSERT INTO order_items(order_id, menu_item_id, qty, price) VALUES(?, ?, ?, ?)');
            foreach ($rows as $r) {
                $insItem->execute([$oid, $r[0], $r[1], $r[2]]);
            }

            $db->commit();
            $_SESSION['cart'] = [];
            unset($_SESSION['cart_rest']);
            $this->flash('Фармоиш қабул шуд!');
            $this->redirect('/orders');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->flash('Хатогӣ ҳангоми сабти фармоиш');
            $this->redirect('/cart');
        }
    }

    public function cancel(int $id): void
    {
        $u = $this->requireRole('customer');
        $db = Database::connection();
        $db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'accepted'")
           ->execute([$id, $u['id']]);
        $this->flash('Фармоиш бекор карда шуд');
        $this->redirect('/orders');
    }

    public function review(int $id): void
    {
        $u = $this->requireRole('customer');
        $db = Database::connection();

        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'delivered'");
        $stmt->execute([$id, $u['id']]);
        $o = $stmt->fetch();

        if (!$o) {
            $this->flash('Баҳо танҳо пас аз расонидан');
            $this->redirect('/orders');
        }

        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');

        $db->prepare('INSERT IGNORE INTO reviews(order_id, user_id, restaurant_id, rating, comment) VALUES(?, ?, ?, ?, ?)')
           ->execute([$o['id'], $u['id'], $o['restaurant_id'], $rating, $comment]);

        $this->flash('Ташаккур барои баҳо!');
        $this->redirect('/orders');
    }
}
