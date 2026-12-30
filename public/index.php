<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

 use Learn\Php\Database;
 use Learn\Php\LinkRepository;
 use Learn\Php\ShortCodeGenerator;
 use PDOException;
  use DateTimeImmutable;
    use DateTimeInterface;
    use DateTimeZone;
    use Exception;

/**
* @param array<string, mixed> $data
*/

function jsonResponse(array $data, int $status = 200 ):never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
$database = new Database();
    $database->initSchema();

    $generator = new ShortCodeGenerator();
    $repository = new LinkRepository($database->getConnection());
    
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url(is_string($uri) ? $uri : '/', PHP_URL_PATH);
    $path = is_string($path) ? $path : '/';

    if ($method === 'GET' && $path === '/health') {
        jsonResponse(['status' => 'ok']);
    }
    if ($method === 'POST' && $path === '/links') {
        $rawBody = file_get_contents('php://input');
        $body = is_string($rawBody) ? json_decode($rawBody, true) : null;

        if (!is_array($body)) {
            jsonResponse(['error' => 'Body phải là JSON hợp lệ'], 400);
        }

        $originalUrl = $body['original_url'] ?? null;
        if (!is_string($originalUrl) || filter_var($originalUrl,
        FILTER_VALIDATE_URL) === false) {
            jsonResponse(['error' => 'original_url không hợp lệ'], 422);
        }

        $scheme = parse_url($originalUrl, PHP_URL_SCHEME);
        if (!in_array($scheme, ['http', 'https'], true)) {
            jsonResponse(['error' => 'Chỉ hỗ trợ URL bắt đầu bằng http hoặc
            https'], 422);
        }
        $expiresAt = null;
           if (isset($body['expires_at']) && $body['expires_at'] !== null) {
               if (!is_string($body['expires_at'])) {
                   jsonResponse(['error' => 'expires_at phải là chuỗi thời gian hợp lệ'], 422);
               }

               try {
                   $expiresAt = (new DateTimeImmutable($body['expires_at'], new
                   DateTimeZone('UTC')))
                       ->setTimezone(new DateTimeZone('UTC'))
                       ->format(DateTimeInterface::ATOM);
               } catch (Exception) {
                   jsonResponse(['error' => 'expires_at không đúng định dạng thời gian'], 422);
               }
           }

        $created = null;
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                $code = $generator->generate();
              $created = $repository->create($code, $originalUrl, $expiresAt);
                break;
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
            }
        }

        if ($created === null) {
            jsonResponse(['error' => 'Không thể tạo mã rút gọn, vui lòng thử
            lại'], 500);
        }

        jsonResponse(['data' => $created->toArray()], 201);
    }

    jsonResponse(['error' => 'Not Found'], 404);