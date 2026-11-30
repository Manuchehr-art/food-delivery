<?php
namespace App\Services;

use App\Core\Database;
use PDO;

final class OrderService
{
    /**
     * Тақсими худкори фармоишҳо байни курйерҳои озод
     */
    public static function assignCouriers(?PDO $db = null): void
    {
        $db = $db ?? Database::connection();
        $preparing = $db->query("SELECT id FROM orders WHERE status = 'preparing' AND courier_id IS NULL ORDER BY id")->fetchAll();
        foreach ($preparing as $o) {
            $c = $db->query('SELECT id FROM couriers WHERE is_free = 1 ORDER BY last_done LIMIT 1')->fetch();
            if (!$c) {
                break;
            }
            $db->prepare('UPDATE couriers SET is_free = 0 WHERE id = ?')->execute([$c['id']]);
            $db->prepare('UPDATE orders SET courier_id = ? WHERE id = ?')->execute([$c['id'], $o['id']]);
        }
    }

    /**
     * Илова кардани рӯйхати таомҳо ба ҳар як фармоиш
     */
    public static function withItems(array $rows, ?PDO $db = null): array
    {
        if (empty($rows)) {
            return $rows;
        }
        $db = $db ?? Database::connection();
        $ids = array_map('intval', array_column($rows, 'id'));
        $sql = 'SELECT order_id, CONCAT(qty, "× ", m.name) AS t
                FROM order_items oi
                JOIN menu_items m ON m.id = oi.menu_item_id
                WHERE order_id IN (' . implode(',', $ids) . ')';
        $items = [];
        foreach ($db->query($sql)->fetchAll() as $x) {
            $items[$x['order_id']][] = $x['t'];
        }
        foreach ($rows as &$r) {
            $r['items'] = $items[$r['id']] ?? [];
        }
        return $rows;
    }
}
