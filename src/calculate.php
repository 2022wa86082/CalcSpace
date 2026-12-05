<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_THROW_ON_ERROR);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'error' => 'Use POST to calculate.']);
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload) || !isset($payload['operation'])) {
    respond(400, ['success' => false, 'error' => 'A calculation operation is required.']);
}

$operation = $payload['operation'];
$required = match ($operation) {
    'add', 'subtract', 'multiply', 'divide' => ['a', 'b'],
    'gst', 'discount' => ['amount', 'rate'],
    'emi' => ['principal', 'annualRate', 'years'],
    default => null,
};
if ($required === null) {
    respond(400, ['success' => false, 'error' => 'Unsupported operation.']);
}

$values = [];
foreach ($required as $field) {
    if (!array_key_exists($field, $payload) || $payload[$field] === '' || !is_numeric($payload[$field])) {
        respond(400, ['success' => false, 'error' => 'Please enter valid numbers for all fields.']);
    }
    $values[$field] = (float) $payload[$field];
    if (!is_finite($values[$field])) {
        respond(400, ['success' => false, 'error' => 'Numbers must be finite values.']);
    }
}

require_once __DIR__ . '/Calculator.php';
$calculator = new Calculator();
try {
    $result = match ($operation) {
        'add' => $calculator->add($values['a'], $values['b']),
        'subtract' => $calculator->subtract($values['a'], $values['b']),
        'multiply' => $calculator->multiply($values['a'], $values['b']),
        'divide' => $calculator->divide($values['a'], $values['b']),
        'gst' => $calculator->gst($values['amount'], $values['rate']),
        'discount' => $calculator->discount($values['amount'], $values['rate']),
        'emi' => $calculator->emi($values['principal'], $values['annualRate'], $values['years']),
    };
    respond(200, ['success' => true, 'result' => $result]);
} catch (InvalidArgumentException $error) {
    respond(422, ['success' => false, 'error' => $error->getMessage()]);
} catch (Throwable $error) {
    respond(500, ['success' => false, 'error' => 'An unexpected calculation error occurred.']);
}
