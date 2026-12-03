<?php

declare(strict_types=1);

require_once 'Solver.php';

$input = file_get_contents(__DIR__ . '/input.txt');

$solver = new Solver();

echo $solver->solve($input) . "\n";