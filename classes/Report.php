<?php
require_once __DIR__ . '/Database.php';

class Report {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getCustomersReport($search = '', $sort = 'spent', $dir = 'DESC', $limit = 10, $offset = 0) {
        $search = trim($search);
        $limit = max(1, min(100, (int)$limit));
        $offset = max(0, (int)$offset);
        
        $sortMap = ['spent' => 'total_spent', 'last' => 'last_order_date'];
        $dirMap  = ['ASC' => 'ASC', 'DESC' => 'DESC'];

        $sortCol = $sortMap[$sort] ?? 'total_spent';
        $dirCol  = $dirMap[strtoupper($dir)] ?? 'DESC';

        // Validate sort column to prevent SQL injection
        if (!in_array($sortCol, ['total_spent', 'last_order_date'])) {
            throw new InvalidArgumentException("Invalid sort column");
        }

        $query = "
            SELECT 
                c.id,
                c.name,
                c.email,
                COUNT(o.id) AS orders_count,
                COALESCE(SUM(o.total_amount), 0) AS total_spent,
                ROUND(AVG(o.total_amount), 2) AS avg_order_value,
                MAX(o.order_date) AS last_order_date
            FROM customers c
            LEFT JOIN orders o ON c.id = o.customer_id
            WHERE c.name LIKE :search OR c.email LIKE :search
            GROUP BY c.id, c.name, c.email
            ORDER BY $sortCol $dirCol
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomersCount($search = '') {
        $search = trim($search);
        
        $query = "
            SELECT COUNT(*) as total
            FROM customers c
            WHERE c.name LIKE :search OR c.email LIKE :search
        ";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->execute();
        
        return (int)$stmt->fetchColumn();
    }

    public function getOrdersByCustomer($customerId) {
        $customerId = (int)$customerId;
        
        if ($customerId <= 0) {
            throw new InvalidArgumentException("Invalid customer ID");
        }
        
        $stmt = $this->pdo->prepare("
            SELECT o.id AS order_id, o.order_date, o.total_amount,
                   oi.product_name, oi.quantity, oi.price
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.customer_id = :cid
            ORDER BY o.order_date DESC
        ");
        $stmt->bindValue(':cid', $customerId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
