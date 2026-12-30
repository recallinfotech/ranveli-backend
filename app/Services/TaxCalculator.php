<?php

namespace App\Services;

class TaxCalculator
{
    /**
     * Calculate GST breakdown for cart or order lines supporting both
     * tax-inclusive and tax-exclusive products.
     *
     * @param array<int, array{lineTotal: float, gstRate: float, taxIncluded: bool}> $lines
     */
    public static function calculateLines(array $lines, float $discountAmount = 0.0): array
    {
        $subtotal = 0.0;
        foreach ($lines as $line) {
            $subtotal += (float)($line['lineTotal'] ?? 0);
        }

        $effectiveDiscount = min(max(0.0, $discountAmount), $subtotal);
        $factor = $subtotal > 0 ? max(0.0, ($subtotal - $effectiveDiscount) / $subtotal) : 1.0;

        $includedTax = 0.0;
        $extraTax = 0.0;
        $taxableTotal = 0.0;

        foreach ($lines as $line) {
            $rawTotal = (float)($line['lineTotal'] ?? 0);
            $gstRate = max(0.0, (float)($line['gstRate'] ?? 5.0));
            $taxIncluded = (bool)($line['taxIncluded'] ?? true);

            $discounted = $rawTotal * $factor;

            if ($taxIncluded) {
                $taxable = $gstRate > 0 ? ($discounted / (1.0 + ($gstRate / 100.0))) : $discounted;
                $gst = $discounted - $taxable;
                $includedTax += $gst;
                $taxableTotal += $taxable;
            } else {
                $gst = $discounted * ($gstRate / 100.0);
                $extraTax += $gst;
                $taxableTotal += $discounted;
            }
        }

        $includedTax = round($includedTax, 2);
        $extraTax = round($extraTax, 2);
        $taxableTotal = round($taxableTotal, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'taxableTotal' => $taxableTotal,
            'includedTaxAmount' => $includedTax,
            'extraTaxAmount' => $extraTax,
            'totalTaxAmount' => round($includedTax + $extraTax, 2),
        ];
    }
}
