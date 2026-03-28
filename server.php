<?php
use Swoole\Http\Server;
use Swoole\Http\Request;
use Swoole\Http\Response;

$http = new Server("0.0.0.0", 8080);

$http->on("request", function (Request $request, Response $response) {
    $_GET = $request->get ?? [];
    $_POST = $request->post ?? [];
    $_SERVER['REQUEST_METHOD'] = $request->server['request_method'];
    
    ob_start();
    include __DIR__ . '/index.php';
    $output = ob_get_clean();

    $response->header("Content-Type", "text/html; charset=utf-8");
    $response->end($output);
});

$http->start();
