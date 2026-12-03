<?php

declare(strict_types=1);

enum Shape: string {
    case Tree = '#';
    case Ground = '.';
}

final readonly class Node {
    public function __construct(
        public Shape $type,
        public int $x,
        public int $y,
    ){}

    public function __toString(): string
    {
        // Don't care if not a tree.
        return "{$this->x}x$this->y";
    }
}

final readonly class Rectangle {
    public function __construct(
        /** @var Node[] $nodes */
        public array $nodes
    ) {}

    public function normalizeNodes(): string
    {
        $nodes = [...$this->nodes];
        uasort($nodes, function (Node $a, Node $b): int {
            return strcmp((string) $a, (string) $b);
        });

        return implode("|", $nodes);
    }
}

final readonly class Graph {
    public function __construct(
        /** @var Node[][] $nodes */
        public array $nodes,
    ) {}

    /**
     * Returns count of square with $node as its top left corner.
     */
    public function calculateSquareCounts(Node $a, array &$tuples): int
    {
        if ($a->type !== Shape::Tree) {
            throw new InvalidArgumentException('Not a tree.');
        }

        foreach ($this->getTreesToTheRightAndBelow($a) as $b) {
            // example
            // $a is 0x4
            // $b is 4x6
            // $dx = 2
            // $dy = 4
            // so other two potential nodes are:
            // $c 6x2 and $d 0x2
            // how do we find them?

            // $c is x = $b->x - $dy, y = b->y - $dx
            // $d is x = $a->x - $dy, y = a->y + $dx
            $dx = $b->x - $a->x;
            $dy = $b->y - $a->y;

            $c = $this->findNode($b->x - $dy, $b->y + $dx);
            if ($c?->type !== Shape::Tree) {
                continue;
            }
            $d = $this->findNode($a->x - $dy, $a->y + $dx);
            if ($d?->type !== Shape::Tree) {
                continue;
            }

            $normalized = new Rectangle([$a, $b, $c, $d])->normalizeNodes();
            if (in_array($normalized, $tuples, true)) {
                continue;
            }

            $tuples[] = $normalized;
        }

        return count($tuples);
    }

    private function findNode(int $x, int $y): ?Node
    {
        if (!isset($this->nodes[$y])) {
            return null;
        }

        return $this->nodes[$y][$x] ?? null;
    }

    private function getTreesToTheRightAndBelow(Node $node): array
    {
        $nodes = [];
        foreach ($this->nodes as $row) {
            foreach ($row as $n) {
                if ($n === $node || $n->type !== Shape::Tree) {
                    continue;
                }
                if ($n->x >= $node->x && $n->y >= $node->y) {
                    $nodes[] = $n;
                }
            }
        }

        return $nodes;
    }
}

final readonly class Solver
{
    public function solve(string $input): int
    {
        $result = [];
        $tree = $this->buildGraph($input);
        foreach ($tree->nodes as $y => $row) {
            // Walk all the graph but the last row and column.
            if ($y === count($tree->nodes) - 1) {
                break;
            }

            foreach ($row as $x => $node) {
                if ($x === count($row) - 1 || $node->type !== Shape::Tree) {
                    continue;
                }
                // Check whether and how many squares there are with it as the top-left corner.
                $tree->calculateSquareCounts($node, $result);
            }
        }

        return count($result);
    }

    private function buildGraph(string $grid): Graph
    {
        $result = [];
        $lines = explode("\n", $grid);
        foreach ($lines as $y => $line) {
            $line = trim($line);
            $result[$y] ??= [];
            for ($x = 0, $l = strlen($line); $x < $l; $x++) {
                $result[$y][$x] = new Node(Shape::from($line[$x]), $x, $y);
            }
        }

        return new Graph($result);
    }
}