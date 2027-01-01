<?php

declare(strict_types=1);

$pdo = new PDO('sqlite:' . getenv('BOOKS_DB'), options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$method = $_SERVER['REQUEST_METHOD'];
$path = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function reply(int $status, mixed $data = null, array $headers = []): never
{
    http_response_code($status);
    foreach ($headers as $name => $value) {
        header("$name: $value");
    }
    if ($data !== null) {
        header('Content-Type: application/json');
        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    exit;
}

function body(): array
{
    $data = json_decode((string) file_get_contents('php://input'), true);

    return is_array($data) ? $data : reply(400, ['error' => 'The body is not valid JSON.']);
}

if ($path === '/v1/books' && $method === 'GET') {
    $limit = max(1, min(50, (int) ($_GET['limit'] ?? 20)));
    $query = $pdo->prepare('SELECT id, title, price FROM books WHERE id > ? ORDER BY id LIMIT ?');
    $query->execute([(int) ($_GET['after'] ?? 0), $limit + 1]);
    $books = $query->fetchAll();
    $headers = [];
    if (count($books) > $limit) {
        array_pop($books);
        $headers['Link'] = "</v1/books?limit=$limit&after={$books[$limit - 1]['id']}>; rel=\"next\"";
    }
    reply(200, ['data' => $books], $headers);
}
if ($path === '/v1/books' && $method === 'POST') {
    require __DIR__ . '/create.php';
}
if (preg_match('~^/v1/books/(\d+)$~D', $path, $m) === 1) {
    $query = $pdo->prepare('SELECT id, title, price FROM books WHERE id = ?');
    $query->execute([$m[1]]);
    $book = $query->fetch() ?: reply(404, ['error' => 'There is no such book.']);
    switch ($method) {
        case 'GET':
            reply(200, $book);
        case 'PATCH':
            $new = array_intersect_key(body(), ['title' => 1, 'price' => 1]) + $book;
            $pdo->prepare('UPDATE books SET title = ?, price = ? WHERE id = ?')
                ->execute([$new['title'], $new['price'], $book['id']]);
            reply(200, ['id' => $book['id'], 'title' => $new['title'], 'price' => $new['price']]);
        case 'DELETE':
            $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$book['id']]);
            reply(204);
        default:
            reply(405, ['error' => 'This method is not allowed here.'], ['Allow' => 'GET, PATCH, DELETE']);
    }
}
reply(404, ['error' => 'There is nothing at this address.']);
