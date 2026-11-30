<?php
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class RestaurantRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    public function findAll(array $filters = []): array
    {
        $sql = 'SELECT * FROM restaurants';
        $params = [];
        $conditions = [];

        if (!empty($filters['category']) && $filters['category'] !== 'Ҳама') {
            $conditions[] = 'category = :category';
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['q'])) {
            $like = '%' . addcslashes($filters['q'], '%_\\') . '%';
            $conditions[] = '(name LIKE :q1 OR description LIKE :q2)';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY id DESC LIMIT 12';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    
    /** Получить рестораны с пагинацией и общим количеством */
public function findAllWithCount(array $filters = [], int $limit = 9, int $offset = 0): array
{
    // 1. Считаем общее количество
    $countSql = 'SELECT COUNT(*) FROM restaurants';
    $countParams = [];
    $conditions = [];

    if (!empty($filters['category']) && $filters['category'] !== 'Ҳама') {
        $conditions[] = 'category = :category';
        $countParams[':category'] = $filters['category'];
    }

    if (!empty($filters['q'])) {
        $like = '%' . addcslashes($filters['q'], '%_\\') . '%';
        $conditions[] = '(name LIKE :q1 OR description LIKE :q2)';
        $countParams[':q1'] = $like;
        $countParams[':q2'] = $like;
    }

    if (!empty($conditions)) {
        $countSql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $stmt = $this->db->prepare($countSql);
    $stmt->execute($countParams);
    $total = (int)$stmt->fetchColumn();

    // 2. Получаем нужную страницу
    $sql = 'SELECT * FROM restaurants';
    $params = $countParams;

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY id DESC LIMIT :limit OFFSET :offset';

    $stmt = $this->db->prepare($sql);
    foreach ($params as $name => $value) {
        $stmt->bindValue($name, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'items' => $stmt->fetchAll(),
        'total' => $total,
    ];
}

    public function getPopular(int $limit = 6): array
    {
        $sql = 'SELECT * FROM restaurants ORDER BY id DESC LIMIT :limit';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT category FROM restaurants ORDER BY category');
        return array_column($stmt->fetchAll(), 'category');
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('
            SELECT r.*, ROUND(AVG(v.rating), 1) AS rating, COUNT(v.id) AS votes
            FROM restaurants r
            LEFT JOIN reviews v ON v.restaurant_id = r.id
            WHERE r.id = :id
            GROUP BY r.id
        ');
        $stmt->execute([':id' => $id]);
        $restaurant = $stmt->fetch();
        return $restaurant ?: null;
    }

    public function getReviews(int $restaurantId, int $limit = 8): array
    {
        $stmt = $this->db->prepare('
            SELECT v.rating, v.comment, u.name
            FROM reviews v
            JOIN users u ON u.id = v.user_id
            WHERE v.restaurant_id = :id
            ORDER BY v.id DESC
            LIMIT :limit
        ');
        $stmt->bindValue(':id', $restaurantId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStats(): array
    {
        $stats = [
            'restaurants' => 0,
            'dishes' => 0,
            'categories' => 0,
            'delivered_orders' => 0,
        ];

        try {
            $stmt = $this->db->query('SELECT COUNT(*) as restaurants, COUNT(DISTINCT category) as categories FROM restaurants');
            $row = $stmt->fetch();
            $stats['restaurants'] = (int)($row['restaurants'] ?? 0);
            $stats['categories'] = (int)($row['categories'] ?? 0);
        } catch (\PDOException $e) {}

        try {
            $stmt = $this->db->query('SELECT COUNT(*) as dishes FROM menu_items WHERE is_active = 1');
            $row = $stmt->fetch();
            $stats['dishes'] = (int)($row['dishes'] ?? 0);
        } catch (\PDOException $e) {}

        try {
            $stmt = $this->db->query('SELECT COUNT(*) as delivered FROM orders WHERE status = "delivered"');
            $row = $stmt->fetch();
            $stats['delivered_orders'] = (int)($row['delivered'] ?? 0);
        } catch (\PDOException $e) {}

        return $stats;
    }

    /** Получить популярные блюда — ИСПРАВЛЕНО */
    public function getPopularDishes(int $limit = 8): array
    {
        try {
            // LEFT JOIN вместо JOIN — блюда покажутся даже если ресторан удалён
            $sql = 'SELECT m.*, 
                           COALESCE(r.name, "Номаълум") as restaurant_name, 
                           COALESCE(r.category, "Дигар") as restaurant_category
                    FROM menu_items m
                    LEFT JOIN restaurants r ON r.id = m.restaurant_id
                    WHERE m.is_active = 1
                    ORDER BY m.id DESC
                    LIMIT :limit';
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $dishes = $stmt->fetchAll();
            
            // Отладка: если пусто — выводим в консоль браузера через лог
            if (empty($dishes)) {
                error_log('getPopularDishes: блюд не найдено. Проверьте таблицу menu_items.');
            }
            
            return $dishes;
        } catch (\PDOException $e) {
            error_log('getPopularDishes error: ' . $e->getMessage());
            return [];
        }
    }
}