<?php
/**
 * Partial Pagination.
 * Parameter: $pagination (array dari Model::paginate), $baseUrl (opsional)
 */
$pagination = $pagination ?? null;
if (!$pagination) return;

$totalPages = $pagination['totalPages'];
$current = $pagination['currentPage'];
$perPage = $pagination['perPage'];
$total = $pagination['total'];

$currentUrl = trim($_GET['url'] ?? '', '/');

// Pertahankan query string (search, sort, filter)
$queryParams = $_GET;
unset($queryParams['page'], $queryParams['url']);
$queryString = http_build_query($queryParams);
$qs = $queryString ? ($queryString . '&') : '';

$pageUrl = function ($page) use ($currentUrl, $qs) {
    return base_url($currentUrl . '?' . $qs . 'page=' . $page);
};

if ($totalPages <= 1) return;

$range = 2;
$pages = [];
for ($i = 1; $i <= $totalPages; $i++) {
    if ($i == 1 || $i == $totalPages || abs($i - $current) <= $range) {
        $pages[] = $i;
    } elseif (end($pages) !== '...') {
        $pages[] = '...';
    }
}
?>

<nav class="flex items-center justify-between flex-col sm:flex-row gap-3 mt-5">
    <p class="text-sm text-gray-500">
        Menampilkan
        <span class="font-semibold text-gray-700">
            <?= $total == 0 ? 0 : ($pagination['offset'] + 1) ?>-<?= min($pagination['offset'] + $perPage, $total) ?>
        </span>
        dari <span class="font-semibold text-gray-700"><?= e($total) ?></span> data
    </p>

    <div class="flex items-center gap-1">
        <?php if ($current > 1): ?>
            <a href="<?= e($pageUrl($current - 1)) ?>"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
        <?php endif; ?>

        <?php foreach ($pages as $p): ?>
            <?php if ($p === '...'): ?>
                <span class="w-9 h-9 flex items-center justify-center text-sm text-gray-400">...</span>
            <?php else: ?>
                <a href="<?= e($pageUrl($p)) ?>"
                   class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-semibold border <?= $p == $current ? 'bg-red-600 text-white border-red-600 shadow-sm' : 'text-gray-600 border-gray-200 hover:bg-gray-100' ?>">
                    <?= e($p) ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($current < $totalPages): ?>
            <a href="<?= e($pageUrl($current + 1)) ?>"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 border border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        <?php endif; ?>
    </div>
</nav>
