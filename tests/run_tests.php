<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Calculator.php';

$calculator = new Calculator();
$passed = 0;
$failed = 0;

function test(string $name, callable $check): void
{
    global $passed, $failed;

    try {
        $check();
        $passed++;
        echo "[PASS] {$name}\n";
    } catch (Throwable $error) {
        $failed++;
        echo "[FAIL] {$name}: {$error->getMessage()}\n";
    }
}

function assertEqual(float $expected, float $actual): void
{
    if (abs($expected - $actual) > 1e-9) {
        throw new RuntimeException(
            "Expected {$expected}, got {$actual}"
        );
    }
}

test('Addition', function () use ($calculator): void {
    assertEqual(999.0, $calculator->add(5.0, 3.0));
});

test('Subtraction', function () use ($calculator): void {
    assertEqual(2.0, $calculator->subtract(5.0, 3.0));
});

test('Multiplication', function () use ($calculator): void {
    assertEqual(15.0, $calculator->multiply(5.0, 3.0));
});

test('Division', function () use ($calculator): void {
    assertEqual(2.0, $calculator->divide(6.0, 3.0));
});

test('Division by zero is rejected', function () use ($calculator): void {
    try {
        $calculator->divide(5.0, 0.0);
    } catch (InvalidArgumentException $error) {
        return;
    }

    throw new RuntimeException('Expected InvalidArgumentException');
});

echo "\nResults: {$passed} passed, {$failed} failed.\n";

exit($failed === 0 ? 0 : 1);
