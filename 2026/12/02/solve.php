<?php

declare(strict_types=1);

$pattern = 'roygbv';
$preferredInstructions = ['r', 'v', 'b', 'g', 'y', 'o'];


$fh = fopen('./input.txt', 'rb+');
$line = trim(fgets($fh));

fclose($fh);

$distance = static function (string $from, string $to) use ($pattern): int {
    $fromPos = strpos($pattern, $from);
    $toPos = strpos($pattern, $to);

    $result =  $toPos - $fromPos;

    return $result <= 0 ? strlen($pattern) + $result : $result;
};
$getTotalDistance = static function (string $line) use ($distance): int {
    $totalDistance = 0;
    $currentPosition = 'r';
    for ($i = 0, $l = strlen($line); $i < $l; $i++) {
        $nextPosition = $line[$i];
        $totalDistance += $distance($currentPosition, $nextPosition);
        $currentPosition = $nextPosition;
    }

    return $totalDistance;
};

$rearrangeInstructions = static function (string $instructions) use ($preferredInstructions): string {
    $result = '';
    foreach ($preferredInstructions as $letter) {
        $count = mb_substr_count($instructions, $letter);
        $result .= str_repeat($letter, $count);
    }

    return $result;
};

echo $getTotalDistance($rearrangeInstructions($line)) . PHP_EOL;