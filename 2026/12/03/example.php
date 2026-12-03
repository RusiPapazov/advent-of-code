<?php

declare(strict_types=1);

require_once 'Solver.php';

$input = <<<INPUT
#######
#######
#######
#######
#######
#######
#######
INPUT;

// 196
$solver = new Solver();

echo $solver->solve($input) . "\n";