<?php

declare(strict_types=1);

namespace Pertemuan15\Models;

use Pertemuan15\Contracts\Evaluable;

class CodeReviewItem implements Evaluable
{
    public function __construct(
        private readonly string $aspect,
        private readonly bool $passed,
        private readonly string $notes = ''
    ) {}

    public function getAspect(): string
    {
        return $this->aspect;
    }

    public function isPassed(): bool
    {
        return $this->passed;
    }

    public function getScore(): float
    {
        return $this->passed ? 100.0 : 0.0;
    }

    public function getSummary(): string
    {
        $status = $this->passed ? 'PASS' : 'NEEDS_FIX';
        $notePart = $this->notes !== '' ? " - {$this->notes}" : '';
        return "[{$status}] {$this->aspect}{$notePart}";
    }
}
