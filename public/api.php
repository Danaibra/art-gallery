<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Invalid request header.']);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

$routes = require __DIR__ . '/../src/routes.php';

try {
    $action = input('action');

    // Check that the action exists, the request type (GET/POST) matches, and the user has permission
    if (!isset($routes[$action])) {
        throw new HttpException('Unknown action.', 404);
    }
    $route = $routes[$action];

    if ($route['method'] !== $_SERVER['REQUEST_METHOD']) {
        throw new HttpException('Method not allowed.', 405);
    }

    if ($route['method'] === 'POST') {
        verifyCsrfToken();
    }

    if ($action === 'auth.login') {
        enforceRateLimit('login:' . clientIp(), 10, 300);
    } elseif ($action === 'auth.forgot' || $action === 'auth.reset') {
        enforceRateLimit('auth_reset:' . clientIp(), 5, 600);
    } elseif ($action === 'recommend') {
        enforceRateLimit('recommend:' . clientIp(), 10, 300);
    }

    requireAccess($route['access']);

    $data = call_user_func($route['handler']);
    sendJson(['data' => $data]);
} catch (HttpException $exception) {
    // Known error (wrong input, not logged in, etc.): send the message to the browser
    sendJson(['error' => $exception->getMessage()], $exception->getCode());
} catch (Throwable $exception) {
    // Unexpected crash: log the real error on the server and show a safe message to the user
    error_log($exception->getMessage());
    sendJson(['error' => 'Something went wrong. Please try again.'], 500);
}
