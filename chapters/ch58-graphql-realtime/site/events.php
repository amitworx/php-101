<?php

declare(strict_types=1);

header('Content-Type: text/event-stream');
header('Cache-Control: no-store');
header('X-Accel-Buffering: no'); // tells nginx not to collect the output

$all = [1 => 'packed', 2 => 'on its way', 3 => 'delivered'];
$last = (int) ($_SERVER['HTTP_LAST_EVENT_ID'] ?? 0);

foreach ($all as $id => $status) {
    if ($id <= $last) {
        continue;
    }
    echo "id: $id\n";
    echo "event: status\n";
    echo 'data: ', json_encode(['status' => $status]), "\n\n";
    @ob_flush();
    flush();
    usleep(50_000); // in real life: wait for something to happen
}
