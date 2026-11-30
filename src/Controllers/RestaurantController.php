<?php
namespace App\Controllers;

use App\Repositories\MenuItemRepository;
use App\Repositories\RestaurantRepository;

final class RestaurantController extends Controller
{
    private RestaurantRepository $restaurants;
    private MenuItemRepository $menuItems;
    private const PER_PAGE = 9; // 9 карточек на странице (3x3)

    public function __construct()
    {
        parent::__construct();
        $this->restaurants = new RestaurantRepository();
        $this->menuItems = new MenuItemRepository();
    }

    /** GET /restaurants — список всех ресторанов */
    public function index(): void
    {
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'category' => $_GET['category'] ?? 'Ҳама',
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));

        // Получаем все рестораны с учётом пагинации
        $allRestaurants = $this->restaurants->findAllWithCount($filters, self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        $total = $allRestaurants['total'];
        $restaurants = $allRestaurants['items'];

        // Пагинация
        $pages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);

        // Получаем категории для фильтра
        $categories = $this->restaurants->getCategories();

        $this->render('restaurants/index', [
            'title' => 'Ресторанҳо — FoodGo',
            'active' => 'restaurants',
            'restaurants' => $restaurants,
            'categories' => $categories,
            'filters' => $filters,
            'pagination' => [
                'page' => $page,
                'pages' => $pages,
                'total' => $total,
                'perPage' => self::PER_PAGE,
            ],
        ]);
    }

    /** GET /restaurants/{id} — карточка одного ресторана с меню */
    public function show(int $id): void
    {
        $restaurant = $this->restaurants->find($id);
        if ($restaurant === null) {
            $this->abort(404, 'Ресторан ёфт нашуд');
        }

        $menuResult = $this->menuItems->paginate([
            'restaurant_id' => $id,
            'is_active' => 1,
        ], 1, 100);
        $reviews = $this->restaurants->getReviews($id, 8);

        $this->render('restaurants/show', [
            'title' => $restaurant['name'] . ' — FoodGo',
            'active' => 'restaurants',
            'restaurant' => $restaurant,
            'menuItems' => $menuResult['items'],
            'reviews' => $reviews,
        ]);
    }
}