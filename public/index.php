<?php
/**
 * Front controller — единая точка входа.
 */
declare(strict_types=1);

use App\Controllers\DashboardController;
use App\Controllers\RestaurantController;
use App\Controllers\AuthController;
use App\Controllers\MenuItemController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\PanelController;
use App\Core\Router;
use App\Core\Database;
use App\Core\View;

define('BASE_PATH', dirname(__DIR__));

// Запуск сессии (для корзины и уведомлений)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Автозагрузка классов (PSR-4)
if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    // Запасной вариант
    spl_autoload_register(function (string $class): void {
        if (str_starts_with($class, 'App\\')) {
            $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
}

// 2. Чтение конфигурации БД
$configFile = BASE_PATH . '/config/config.php';
if (!is_file($configFile)) {
    $configFile = BASE_PATH . '/config/config.example.php';
}
$config = require $configFile;

// 3. Настройка отображения ошибок
ini_set('display_errors', $config['debug'] ? '1' : '0');
error_reporting(E_ALL);

// 4. Передача настроек в Database
Database::configure($config['db']);

// 5. Обработчик исключений (страница 500)
set_exception_handler(function (Throwable $e) use ($config): void {
    error_log((string)$e);
    http_response_code(500);
    $view = new View(BASE_PATH . '/views');
    echo $view->render('errors/404', [
        'title' => 'Внутренняя ошибка сервера',
        'message' => $config['debug'] ? $e->getMessage() : 'Попробуйте позже.',
    ]);
});

// 6. Инициализация роутера
$router = new Router();

// 7. Регистрация маршрутов
// Главная и рестораны
$router->get('/', [DashboardController::class, 'index']);
$router->get('/restaurants', [RestaurantController::class, 'index']);
$router->get('/restaurants/{id}', [RestaurantController::class, 'show']);
// Аутентификация
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->post('/logout', [AuthController::class, 'logout']);

// Корзина
$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/clear', [CartController::class, 'clear']);

// Заказы и отзывы (клиент)
$router->post('/order', [OrderController::class, 'place']);
$router->get('/orders', [OrderController::class, 'index']);
$router->post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
$router->post('/orders/{id}/review', [OrderController::class, 'review']);

// Панели (ресторан, курьер, админ)
$router->get('/dash', [PanelController::class, 'index']);
$router->post('/restaurant/orders/{id}/prepare', [PanelController::class, 'rPrepare']);
$router->post('/restaurant/orders/{id}/cancel', [PanelController::class, 'rCancel']);
$router->post('/restaurant/profile', [PanelController::class, 'rProfile']);
$router->post('/restaurant/menu/add', [PanelController::class, 'rMenuAdd']);
$router->post('/restaurant/menu/{id}/toggle', [PanelController::class, 'rMenuToggle']);
$router->post('/courier/orders/{id}/status', [PanelController::class, 'cStatus']);
$router->post('/admin/add', [PanelController::class, 'adminAdd']);
$router->post('/admin/delete', [PanelController::class, 'adminDelete']);

// CRUD для меню (MenuItemController)
$router->get('/menu-items', [MenuItemController::class, 'index']);
$router->get('/menu-items/create', [MenuItemController::class, 'create']);
$router->post('/menu-items/create', [MenuItemController::class, 'store']);
$router->get('/menu-items/{id}', [MenuItemController::class, 'show']);
$router->get('/menu-items/{id}/edit', [MenuItemController::class, 'edit']);
$router->post('/menu-items/{id}/edit', [MenuItemController::class, 'update']);
$router->post('/menu-items/{id}/delete', [MenuItemController::class, 'delete']);

// 8. Запуск
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);