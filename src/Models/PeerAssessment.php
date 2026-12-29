<?php

declare(strict_types=1);

namespace Pertemuan15\Models;

use InvalidArgumentException;
use Pertemuan15\Contracts\Evaluable;

class PeerAssessment implements Evaluable
{
    public function __construct(
        private readonly string $reviewer,
        private readonly string $targetRepo,
        private readonly float $oopDesignScore,
        private readonly float $collaborationScore,
        private readonly float $presentationScore,
        private readonly string $feedback
    ) {
        foreach ([$oopDesignScore, $collaborationScore, $presentationScore] as $score) {
            if ($score < 0 || $score > 100) {
                throw new InvalidArgumentException('Skor penilaian harus berada di rentang 0 - 100.');
            }
        }
    }

    public function getScore(): float
    {
        return round(
            ($this->oopDesignScore + $this->collaborationScore + $this->presentationScore) / 3,
            2
        );
    }

    public function getSummary(): string
    {
        return sprintf(
            'Reviewer: %s | Repo: %s | Rata-rata: %.2f | Catatan: %s',
            $this->reviewer,
            $this->targetRepo,
            $this->getScore(),
            $this->feedback
        );
    }
}
