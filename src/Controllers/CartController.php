<?php
namespace App\Controllers;

use App\Repositories\MenuItemRepository;

final class CartController extends Controller
{
    private MenuItemRepository $menuItems;

    public function __construct()
    {
        parent::__construct();
        $this->menuItems = new MenuItemRepository();
    }

    /** GET /cart — показать корзину */
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        $items = [];

        foreach ($cart as $id => $qty) {
            $item = $this->menuItems->find((int)$id);
            if ($item && (int)$item['is_active'] === 1) {
                $item['qty'] = (int)$qty;
                $item['subtotal'] = $item['price'] * $qty;
                $total += $item['subtotal'];
                $items[] = $item;
            }
        }

        $this->render('cart/index', [
            'title' => 'Сабад — FoodGo',
            'active' => 'cart',
            'items' => $items,
            'total' => $total,
            'delivery_fee' => 5,
            'user' => $this->currentUser(),
        ]);
    }

    /** POST /cart/add — добавить в корзину */
    public function add(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $qty = max(1, min(50, (int)($_POST['qty'] ?? 1)));

        if ($id > 0) {
            $item = $this->menuItems->find($id);
            if ($item && (int)$item['is_active'] === 1) {
                $rid = (int)$item['restaurant_id'];
                if (!empty($_SESSION['cart_rest']) && (int)$_SESSION['cart_rest'] !== $rid && !empty($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                $_SESSION['cart_rest'] = $rid;
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                $_SESSION['cart'][$id] = min(50, ($_SESSION['cart'][$id] ?? 0) + $qty);
                $this->flash('Ба сабад илова шуд');
            }
        }

        $back = $_SERVER['HTTP_REFERER'] ?? '';
        if ($back && str_contains($back, '/cart') === false) {
            header('Location: ' . $back);
            exit;
        }
        $this->redirect('/cart');
    }

    /** POST /cart/remove — убрать или уменьшить количество */
    public function remove(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $mode = $_POST['mode'] ?? 'remove';

        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            if ($mode === 'dec' && $_SESSION['cart'][$id] > 1) {
                $_SESSION['cart'][$id]--;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }

        if (empty($_SESSION['cart'])) {
            unset($_SESSION['cart_rest']);
        }

        $this->redirect('/cart');
    }

    /** POST /cart/clear — очистить корзину */
    public function clear(): void
    {
        $_SESSION['cart'] = [];
        unset($_SESSION['cart_rest']);
        $this->redirect('/cart');
    }
}
