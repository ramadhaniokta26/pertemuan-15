<?php

declare(strict_types=1);

namespace Pertemuan15\Services;

use Pertemuan15\Contracts\Evaluable;

class PresentationEvaluator
{
    /** @var array<int, Evaluable> */
    private array $items = [];

    public function addItem(Evaluable $item): void
    {
        $this->items[] = $item;
    }

    public function averageScore(): float
    {
        if ($this->items === []) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->getScore();
        }

        return round($total / count($this->items), 2);
    }

    /** @return array<int, string> */
    public function reportLines(): array
    {
        return array_map(
            static fn(Evaluable $item): string => $item->getSummary(),
            $this->items
        );
    }
}
