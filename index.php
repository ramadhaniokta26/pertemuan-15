<?php

declare(strict_types=1);

use Pertemuan15\Models\CodeReviewItem;
use Pertemuan15\Models\PeerAssessment;
use Pertemuan15\Services\PresentationEvaluator;

spl_autoload_register(static function (string $class): void {
    $prefix = 'Pertemuan15\\';
    $baseDir = __DIR__ . '/src/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$evaluator = new PresentationEvaluator();

$evaluator->addItem(new CodeReviewItem('Struktur OOP & Namespace', true, 'Terpisah rapi di src/'));
$evaluator->addItem(new CodeReviewItem('Penerapan Design Pattern', true, 'Factory & Strategy terdokumentasi'));
$evaluator->addItem(new CodeReviewItem('Kesiapan Demo & Dokumentasi UAS', false, 'Lengkapi diagram revisi'));

$evaluator->addItem(new PeerAssessment(
    reviewer: 'Okta Ramadhani (24.24.032095)',
    targetRepo: 'https://github.com/contoh/proyek-kelompok-lain',
    oopDesignScore: 88,
    collaborationScore: 90,
    presentationScore: 86,
    feedback: 'Alur sudah jelas, perlu perapihan validasi input.'
));

foreach ($evaluator->reportLines() as $line) {
    echo $line . PHP_EOL;
}

echo 'Skor rata-rata evaluasi: ' . $evaluator->averageScore() . PHP_EOL;
