<?php
/**
 * Oznaka statusa tendera.
 *
 * @var \App\View\AppView $this
 * @var string $status Status tendera: open, closed ili awarded.
 */
use App\Model\Table\TendersTable;

$classes = [
    'open' => 'text-bg-success',
    'closed' => 'text-bg-secondary',
    'awarded' => 'text-bg-primary',
];
$label = TendersTable::STATUSES[$status] ?? $status;
?>
<span class="badge <?= $classes[$status] ?? 'text-bg-light' ?>"><?= h($label) ?></span>
