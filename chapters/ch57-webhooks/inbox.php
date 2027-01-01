<?php

declare(strict_types=1);

require __DIR__ . '/src/Inbox.php';

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE inbox (event_id TEXT PRIMARY KEY);
    CREATE TABLE orders (id TEXT PRIMARY KEY, status TEXT, points INTEGER DEFAULT 0);
    INSERT INTO orders (id, status) VALUES ('17', 'waiting')");

$paid = function (array $event) use ($pdo): void {
    $pdo->prepare("UPDATE orders SET status = 'paid', points = points + 10 WHERE id = ?")
        ->execute([$event['data']['order']]);
    echo "  handling {$event['id']}\n";
};

$inbox = new Inbox($pdo);
$body = '{"id": "evt_1", "type": "payment.succeeded", "data": {"order": "17"}}';
foreach ([1, 2, 3] as $delivery) {
    echo "Delivery $delivery\n";
    echo $inbox->handle($body, $paid) ? '' : "  seen before\n";
}
echo json_encode($pdo->query('SELECT * FROM orders')->fetch(PDO::FETCH_ASSOC)), "\n";
