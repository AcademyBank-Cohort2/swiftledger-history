<?php
// Quick check used by the team: exits with 0 if balances are right, 1 if not.
// Usage: php tests/check_balances.php
require __DIR__ . '/../adapter/balances.php';

$cases = [
    [1_000_000, 1_001, 998_999],
    [57, 1, 56],
    [10_000, 9_943, 57],
];
foreach ($cases as [$balance, $amount, $expected]) {
    $actual = apply_transfer($balance, $amount);
    if ($actual !== $expected) {
        echo "FAIL: $balance - $amount should be $expected, got $actual\n";
        exit(1);
    }
}
echo "OK\n";
exit(0);
