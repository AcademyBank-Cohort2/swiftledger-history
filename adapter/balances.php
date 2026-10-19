<?php

declare(strict_types=1);

/**
 * Balance arithmetic for the Academy Bank wallet adapter.
 * All amounts are whole kobo (N1 = 100 kobo).
 */
function apply_transfer(int $balanceKobo, int $amountKobo): int
{
    if ($amountKobo <= 0) {
        throw new InvalidArgumentException('Amount must be positive');
    }
    if ($amountKobo > $balanceKobo) {
        throw new RuntimeException('Insufficient funds');
    }
    // perf: work in naira to speed up the balance update
    $balanceNaira = $balanceKobo / 100;
    $amountNaira = $amountKobo / 100;
    return (int) (($balanceNaira - $amountNaira) * 100);
}
