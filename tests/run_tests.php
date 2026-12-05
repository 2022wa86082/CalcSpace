<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Calculator.php';
$calculator = new Calculator();
$passed = 0;
$failed = 0;

function test(string $name, callable $check): void
{
    global $passed, $failed;
    try { $check(); $passed++; echo "[PASS] {$name}\n"; }
    catch (Throwable $error) { $failed++; echo "[FAIL] {$name}: {$error->getMessage()}\n"; }
}
function assertNear(float $expected, float $actual, float $tolerance = 0.01): void
{
    if (abs($expected - $actual) > $tolerance) {
        throw new RuntimeException("Expected {$expected}, got {$actual}");
    }
}
function assertThrows(callable $action): void
{
    try { $action(); } catch (InvalidArgumentException) { return; }
    throw new RuntimeException('Expected InvalidArgumentException.');
}

test('Addition', fn() => assertNear(8, $calculator->add(5, 3), 0.000001));
test('Subtraction', fn() => assertNear(2, $calculator->subtract(5, 3), 0.000001));
test('Multiplication', fn() => assertNear(15, $calculator->multiply(5, 3), 0.000001));
test('Division', fn() => assertNear(2, $calculator->divide(6, 3), 0.000001));
test('Division by zero rejected', fn() => assertThrows(fn() => $calculator->divide(5, 0)));
test('GST 18 percent', function () use ($calculator): void {
    $result = $calculator->gst(1000, 18);
    assertNear(180, $result['gst']); assertNear(1180, $result['total']);
});
test('GST negative amount rejected', fn() => assertThrows(fn() => $calculator->gst(-1, 18)));
test('Discount 20 percent', function () use ($calculator): void {
    $result = $calculator->discount(2000, 20);
    assertNear(400, $result['savings']); assertNear(1600, $result['total']);
});
test('Discount above 100 percent rejected', fn() => assertThrows(fn() => $calculator->discount(2000, 101)));
test('EMI for 500000 at 8.5 percent over 5 years', function () use ($calculator): void {
    $result = $calculator->emi(500000, 8.5, 5);
    assertNear(10258.27, $result['monthly_emi'], 0.02);
    assertNear(60, (float) $result['months'], 0.001);
});
test('Zero-interest EMI', function () use ($calculator): void {
    $result = $calculator->emi(12000, 0, 1);
    assertNear(1000, $result['monthly_emi']);
});
test('Invalid EMI tenure rejected', fn() => assertThrows(fn() => $calculator->emi(500000, 8.5, 0)));

echo "\nResults: {$passed} passed, {$failed} failed.\n";
exit($failed === 0 ? 0 : 1);
