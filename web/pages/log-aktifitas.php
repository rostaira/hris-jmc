<?php
require '../yii-init.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userData = checkAuth();

$this->data([
    'pageTitle' => 'Log Aktivitas',
    'menuActive' => 'Log Aktivitas',
    'breadcrumbs' => ['Log Aktivitas']
]);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions/log_activity.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
if ($limit < 1) $limit = 20;

$offset = ($page - 1) * $limit;

// Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filterUser = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

$where = "1=1";

if (!empty($search)) {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $where .= " AND (a.title LIKE '%$searchEscaped%' OR a.content LIKE '%$searchEscaped%' OR u.nama LIKE '%$searchEscaped%')";
}

if ($filterUser > 0) {
    $where .= " AND a.created_by = " . (int)$filterUser;
}

$countSql = "SELECT COUNT(*) AS total 
             FROM activities a 
             LEFT JOIN user u ON a.created_by = u.id 
             WHERE $where";
$result = $conn->query($countSql);
$totalData = $result->fetch_assoc()['total'] ?? 0;
$totalPages = ceil($totalData / $limit);

$sql = "SELECT a.*, u.nama AS user_nama 
        FROM activities a 
        LEFT JOIN user u ON a.created_by = u.id 
        WHERE $where 
        ORDER BY a.created_at DESC 
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);
$logs = [];
while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
}
$users = $conn->query("SELECT id, nama FROM user ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="page" value="log-aktifitas">

                <div class="col-md-4">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari aktivitas..." value="<?= htmlspecialchars($search) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select">
                        <option value="0">Semua User</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $filterUser == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="?page=log-aktifitas" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive card-body p-0">
            <table class="table table-vcenter table-striped card-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Detail</th>
                        <th>Browser</th>
                        <th>IP</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block"></i>
                                Belum ada log aktivitas
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = $offset + 1; ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($log['user_nama'] ?? 'System') ?></strong>
                                </td>
                                <td>
                                    <?php
                                    $badgeColor = 'secondary';
                                    if (strpos($log['title'], 'Login') !== false) {
                                        $badgeColor = 'success';
                                    } elseif (strpos($log['title'], 'Logout') !== false || strpos($log['title'], 'Hapus') !== false) {
                                        $badgeColor = 'danger';
                                    } elseif (strpos($log['title'], 'Update') !== false) {
                                        $badgeColor = 'warning';
                                    } elseif (strpos($log['title'], 'Tambah') !== false) {
                                        $badgeColor = 'primary';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $badgeColor ?>">
                                        <?= htmlspecialchars($log['title']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span title="<?= htmlspecialchars($log['content'] ?? '') ?>">
                                        <?= htmlspecialchars(substr($log['content'] ?? '', 0, 50)) ?>...
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($log['browser'] ?? '-') ?>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars($log['platform'] ?? '-') ?></small>
                                </td>
                                <td><?= htmlspecialchars($log['ip'] ?? '-') ?></td>
                                <td><?= date('d M Y H:i:s', strtotime($log['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="card-footer d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted">
                    Menampilkan <?= min($totalData, $offset + 1) ?> - <?= min($totalData, $offset + $limit) ?> dari <?= $totalData ?> data
                </span>
            </div>
            <div>
                <?php if ($totalPages > 1): ?>
                    <ul class="pagination mb-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=log-aktifitas&page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&user_id=<?= $filterUser ?>">
                                &laquo;
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=log-aktifitas&page=<?= $i ?>&search=<?= urlencode($search) ?>&user_id=<?= $filterUser ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=log-aktifitas&page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&user_id=<?= $filterUser ?>">
                                &raquo;
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $this->end() ?>