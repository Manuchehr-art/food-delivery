<?php
namespace App\Controllers;

use App\Repositories\RestaurantRepository;

final class DashboardController extends Controller
{
    private RestaurantRepository $restaurants;

    public function __construct()
    {
        parent::__construct();
        $this->restaurants = new RestaurantRepository();
    }

    public function index(): void
    {
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'category' => $_GET['category'] ?? 'Ҳама',
        ];

        $allRestaurants = $this->restaurants->findAll($filters);
        $popularRestaurants = $this->restaurants->getPopular(6);
        $categories = $this->restaurants->getCategories();
        $stats = $this->restaurants->getStats();
        
        // ВАЖНО: получаем блюда
        $popularDishes = $this->restaurants->getPopularDishes(8);
        
        // ОТЛАДКА: выводим количество блюд в консоль браузера
        error_log('Dashboard: найдено блюд = ' . count($popularDishes));

        $this->render('dashboard/index', [
            'title' => 'FoodGo — расонидани хӯрок',
            'active' => 'home',
            'restaurants' => $allRestaurants,
            'popularRestaurants' => $popularRestaurants,
            'categories' => $categories,
            'filters' => $filters,
            'stats' => [
                'restaurants' => $stats['restaurants'] ?? 0,
                'dishes' => $stats['dishes'] ?? 0,
                'categories' => $stats['categories'] ?? 0,
                'delivered_orders' => $stats['delivered_orders'] ?? 0,
            ],
            'popularDishes' => $popularDishes, // <-- ВАЖНО: передаём в шаблон
        ]);
    }
}