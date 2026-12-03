<?php

declare(strict_types=1);

// identify the 3 most common ids, multiply them.

$fh = fopen('./input.txt', 'rb');
$ids = [];
while ($line = fgets($fh)) {
    if (! is_numeric($line)) {
        continue;
    }

    $id = (int) $line;
    $ids[$id] ??= [
        'count' => 0,
        'id' => $id,
    ];
    $ids[$id]['count']++;
}
uasort($ids, static fn ($a, $b) => $b['count'] <=> $a['count']);

$multiplication = static fn ($carry, $item) => $carry * $item['id'];

$mostOften = array_reduce(
    array_slice($ids, 0, 3),
    $multiplication,
    1,
);

$leastOften = array_reduce(
    array_slice($ids, -3),
    $multiplication,
    1,
);

fclose($fh);

echo "Most often: " . $mostOften . PHP_EOL;
echo "Least often: " . $leastOften . PHP_EOL;