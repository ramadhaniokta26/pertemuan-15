<?php

declare(strict_types=1);

namespace Pertemuan15\Contracts;

interface Evaluable
{
    public function getScore(): float;

    public function getSummary(): string;
}
