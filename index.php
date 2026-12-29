<?php

    declare(strict_types=1);

    require __DIR__ . '/vendor/autoload.php';

    use Learn\Php\Database;
    use Learn\Php\LinkRepository;
    use Learn\Php\ShortCodeGenerator;

    $database = new Database();
    $database->initSchema();

    $generator = new ShortCodeGenerator();
    $repository = new LinkRepository($database->getConnection());

    // 1. Tạo và lưu 1 link mới
    $code = $generator->generate();
    $created = $repository->create($code, 'https://laravel.com/docs');
    echo "Created: " . json_encode($created->toArray(), JSON_PRETTY_PRINT) .
    PHP_EOL;

    // 2. Tìm lại đúng link vừa tạo
    $found = $repository->findByCode($code);
    echo "Found URL: " . ($found !== null ? $found->originalUrl : 'NOT FOUND') . PHP_EOL;

    // 3. Tìm 1 mã không tồn tại
    $missing = $repository->findByCode('khongtontai');
    echo "Missing: " . ($missing === null ? 'null (OK)' : 'ERROR') . PHP_EOL;
