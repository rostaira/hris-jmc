<?php
// partials/paginasi.php
// Parameter yang dibutuhkan:
// $totalData, $limit, $page, $totalPages, $baseUrl

if (!isset($totalPages) || $totalPages <= 1) {
    // Jika hanya 1 halaman atau tidak ada data, tampilkan kosong
    return;
}

// Tentukan halaman aktif
$currentPage = $page ?? 1;

// Tampilkan max 5 halaman di navigasi
$startPage = max(1, $currentPage - 2);
$endPage = min($totalPages, $currentPage + 2);

// Bangun base URL dengan parameter yang sudah ada
$queryParams = $_GET;
unset($queryParams['page_num']); // Hapus page_num biar gak dobel
$queryString = http_build_query($queryParams);
$baseUrl = '?' . ($queryString ? $queryString . '&' : '') . 'page_num=';
?>

<ul class="pagination ms-auto m-0">
    <!-- Tombol Previous -->
    <?php if ($currentPage > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $baseUrl . ($currentPage - 1) ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M15 6l-6 6l6 6"></path>
                </svg>
            </a>
        </li>
    <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M15 6l-6 6l6 6"></path>
                </svg>
            </span>
        </li>
    <?php endif; ?>

    <!-- Halaman Pertama -->
    <?php if ($startPage > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $baseUrl . '1' ?>">1</a>
        </li>
        <?php if ($startPage > 2): ?>
            <li class="page-item disabled">
                <span class="page-link">…</span>
            </li>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Halaman Tengah -->
    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
            <a class="page-link" href="<?= $baseUrl . $i ?>"><?= $i ?></a>
        </li>
    <?php endfor; ?>

    <!-- Halaman Terakhir -->
    <?php if ($endPage < $totalPages): ?>
        <?php if ($endPage < $totalPages - 1): ?>
            <li class="page-item disabled">
                <span class="page-link">…</span>
            </li>
        <?php endif; ?>
        <li class="page-item">
            <a class="page-link" href="<?= $baseUrl . $totalPages ?>"><?= $totalPages ?></a>
        </li>
    <?php endif; ?>

    <!-- Tombol Next -->
    <?php if ($currentPage < $totalPages): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $baseUrl . ($currentPage + 1) ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M9 6l6 6l-6 6"></path>
                </svg>
            </a>
        </li>
    <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M9 6l6 6l-6 6"></path>
                </svg>
            </span>
        </li>
    <?php endif; ?>
</ul>