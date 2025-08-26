<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require __DIR__ . '/../../classes/Database.php';
require __DIR__ . '/../../classes/Report.php';
require __DIR__ . '/../../classes/Paginator.php';

try {
    $requestData = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
    
    $search = trim($requestData['q'] ?? '');
    $sort   = $requestData['sort'] ?? 'spent';
    $dir    = strtoupper($requestData['dir'] ?? 'DESC');
    $page   = max(1, (int)($requestData['page'] ?? 1));
    $limit  = 10;

    // Basic validation
    if (!in_array($sort, ['spent', 'last'])) {
        throw new Exception('Invalid sort parameter');
    }
    if (!in_array($dir, ['ASC', 'DESC'])) {
        throw new Exception('Invalid direction parameter');
    }
    if (strlen($search) > 100) {
        throw new Exception('Search term too long');
    }

    $report = new Report();

    $totalRows  = $report->getCustomersCount($search);
    $paginator  = new Paginator($totalRows, $limit, $page);

    $customers = $report->getCustomersReport(
        $search,
        $sort,
        $dir,
        $paginator->getLimit(),
        $paginator->getOffset()
    );

    $response = [
        'success' => true,
        'data' => [
            'customers' => $customers,
            'pagination' => [
                'current_page' => $paginator->getCurrentPage(),
                'total_pages' => $paginator->getTotalPages(),
                'total_rows' => $totalRows,
                'has_prev' => $paginator->hasPrev(),
                'has_next' => $paginator->hasNext(),
                'prev_page' => $paginator->getPrevPage(),
                'next_page' => $paginator->getNextPage()
            ]
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while processing your request'
    ], JSON_UNESCAPED_UNICODE);
}
?>
