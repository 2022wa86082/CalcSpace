<?php

declare(strict_types=1);

final class Calculator
{
    public function add(float $a, float $b): float { return $a + $b; }
    public function subtract(float $a, float $b): float { return $a - $b; }
    public function multiply(float $a, float $b): float { return $a * $b; }

    public function divide(float $a, float $b): float
    {
        if ($b == 0.0) {
            throw new InvalidArgumentException('Division by zero is not allowed.');
        }
        return $a / $b;
    }

    /** Returns GST amount and price including GST. */
    public function gst(float $amount, float $rate): array
    {
        if (!is_finite($amount) || !is_finite($rate) || $amount < 0 || $rate < 0) {
            throw new InvalidArgumentException('Amount and GST rate must be valid non-negative numbers.');
        }
        $tax = $amount * ($rate / 100);
        return ['gst' => round($tax, 2), 'total' => round($amount + $tax, 2)];
    }

    /** Returns discount amount and price after discount. */
    public function discount(float $price, float $rate): array
    {
        if (!is_finite($price) || !is_finite($rate) || $price < 0 || $rate < 0 || $rate > 100) {
            throw new InvalidArgumentException('Price must be non-negative and discount must be between 0 and 100%.');
        }
        $saving = $price * ($rate / 100);
        return ['savings' => round($saving, 2), 'total' => round($price - $saving, 2)];
    }

    /** Calculates monthly EMI. A zero-interest loan is supported. */
    public function emi(float $principal, float $annualRate, float $years): array
    {
        if (!is_finite($principal) || !is_finite($annualRate) || !is_finite($years)
            || $principal <= 0 || $annualRate < 0 || $years <= 0 || $years > 100) {
            throw new InvalidArgumentException('Loan amount and tenure must be positive; interest rate cannot be negative.');
        }
        $months = (int) round($years * 12);
        if ($months < 1) {
            throw new InvalidArgumentException('Loan tenure must be at least one month.');
        }
        $monthlyRate = ($annualRate / 12) / 100;
        $payment = $monthlyRate == 0.0
            ? $principal / $months
            : $principal * $monthlyRate * (1 + $monthlyRate) ** $months
                / ((1 + $monthlyRate) ** $months - 1);
        $totalPayment = $payment * $months;
        return [
            'monthly_emi' => round($payment, 2),
            'total_payment' => round($totalPayment, 2),
            'total_interest' => round($totalPayment - $principal, 2),
            'months' => $months,
        ];
    }
}
