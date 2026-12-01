<?php
$neMode = ($neMode ?? 'add') === 'sub' ? 'sub' : 'add';
$neIsAdd = $neMode === 'add';
$neTitle = $neIsAdd ? 'Ayo Belajar Penjumlahan!' : 'Ayo Belajar Pengurangan!';
$neKicker = $neIsAdd ? 'Penjumlahan Visual' : 'Pengurangan Visual';
$nePage = $neIsAdd ? 'number-explorer-ayo-belajar-penjumlahan.php' : 'number-explorer-belajar-pengurangan.php';
?>
<main class="w-full pt-20 bg-surface min-h-screen">
<div class="ne-root w-full max-w-7xl mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-lg" data-ne-root data-mode="<?= $neMode ?>" data-page="<?= $nePage ?>">
<section class="ne-card ne-head">
<div class="flex flex-col gap-space-xs">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="ne-pill"><span class="material-symbols-outlined" aria-hidden="true">calculate</span>Number Explorer</span>
<span class="font-label-sm text-label-sm text-on-surface-variant"><?= $neKicker ?></span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface"><?= $neTitle ?></h1>
</div>
<div class="ne-progress">
<span class="material-symbols-outlined text-primary" aria-hidden="true">flag</span>
<span class="font-label-lg text-label-lg text-on-surface" id="ne-progress-label">Soal 1 dari 5</span>
<div class="ne-dots" id="ne-dots" aria-hidden="true"></div>
</div>
</section>
<div class="ne-grid">
<div class="ne-col">
<section class="ne-card ne-area-q flex flex-col gap-space-lg">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<h2 class="font-headline-lg text-headline-lg text-on-surface" id="ne-question" tabindex="-1">Berapa hasilnya?</h2>
<button class="ne-btn ne-btn-soft" id="ne-read" type="button"><span class="material-symbols-outlined" aria-hidden="true">volume_up</span><span>Dengarkan</span></button>
</div>
<div class="ne-stage">
<div class="ne-groups" id="ne-groups"></div>
<div class="ne-equation" aria-live="polite">
<span class="ne-eq-num ne-eq-a" id="ne-eq-a">0</span>
<span class="ne-eq-op" id="ne-eq-op"><?= $neIsAdd ? '+' : '−' ?></span>
<span class="ne-eq-num ne-eq-b" id="ne-eq-b">0</span>
<span class="ne-eq-op">=</span>
<span class="ne-eq-result" id="ne-eq-result">?</span>
</div>
</div>
</section>
<section class="ne-card ne-area-line flex flex-col gap-space-md">
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">Garis Bilangan (0 – 10)</h3>
<p class="font-body-md text-body-md text-on-surface-variant" id="ne-line-hint"></p>
</div>
<div class="ne-line-wrap"><ol class="ne-line" id="ne-line" aria-label="Garis bilangan 0 sampai 10"></ol></div>
<div class="ne-legend" aria-hidden="true">
<span><i class="ne-dot-start"></i>Mulai</span>
<span><i class="ne-dot-step"></i>Langkah <?= $neIsAdd ? 'maju' : 'mundur' ?></span>
<span><i class="ne-dot-end"></i>Hasil</span>
</div>
</section>
</div>
<aside class="ne-col">
<section class="ne-card ne-card-soft ne-area-steps flex flex-col gap-space-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-space-xs"><span class="material-symbols-outlined text-primary" aria-hidden="true">lightbulb</span>Langkah demi Langkah</h3>
<ol class="ne-steps" id="ne-steps"></ol>
</section>
<section class="ne-card ne-area-opts flex flex-col gap-space-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pilih Jawabanmu</h3>
<div class="ne-options" id="ne-options" role="group" aria-label="Pilihan jawaban"></div>
<div class="ne-feedback" id="ne-feedback" role="status" aria-live="polite" hidden>
<span class="material-symbols-outlined" id="ne-feedback-icon" aria-hidden="true">check_circle</span>
<div><p class="ne-feedback-title" id="ne-feedback-title"></p><p class="ne-feedback-text" id="ne-feedback-text"></p></div>
</div>
</section>
</aside>
</div>
<section class="ne-card ne-nav">
<button class="ne-btn ne-btn-soft" id="ne-prev" type="button"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span><span>Soal Sebelumnya</span></button>
<button class="ne-btn ne-btn-ghost" id="ne-reset" type="button"><span class="material-symbols-outlined" aria-hidden="true">refresh</span><span>Ulangi dari Awal</span></button>
<button class="ne-btn ne-btn-primary" id="ne-next" type="button" disabled><span id="ne-next-label">Soal Berikutnya</span><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
</section>
<p class="ne-save" id="ne-save" role="status" aria-live="polite" hidden></p>
</div>
</main>
