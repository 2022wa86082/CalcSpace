<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode([
        'success' => false,
        'error' => 'Use POST to calculate.'
    ]);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);

if (
    !is_array($payload) ||
    !isset($payload['a'], $payload['b'], $payload['operation'])
) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Please provide two numbers and an operation.'
    ]);
    exit;
}

$a = filter_var($payload['a'], FILTER_VALIDATE_FLOAT);
$b = filter_var($payload['b'], FILTER_VALIDATE_FLOAT);
$operation = $payload['operation'];

if (
    $a === false || $b === false ||
    !is_finite((float) $a) || !is_finite((float) $b)
) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Enter valid finite numbers.'
    ]);
    exit;
}

if (!in_array($operation, ['add', 'subtract', 'multiply', 'divide'], true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Unsupported operation.'
    ]);
    exit;
}

require_once __DIR__ . '/Calculator.php';

$calculator = new Calculator();

try {
    switch ($operation) {
        case 'add':
            $result = $calculator->add((float) $a, (float) $b);
            break;
        case 'subtract':
            $result = $calculator->subtract((float) $a, (float) $b);
            break;
        case 'multiply':
            $result = $calculator->multiply((float) $a, (float) $b);
            break;
        case 'divide':
            $result = $calculator->divide((float) $a, (float) $b);
            break;
    }

    if (!is_finite($result)) {
        throw new RuntimeException('Result outside the supported numeric range.');
    }

    echo json_encode([
        'success' => true,
        'result' => $result
    ], JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException | RuntimeException $error) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => $error->getMessage()
    ]);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An unexpected calculation error occurred.'
    ]);
}
