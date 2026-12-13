<?php
/**
 * AdminClients.php - Gestió de clients (usuaris)
 * 
 * @package ProjectCiro\View\Admin
 */

require_once __DIR__ . '/../../model/UserModel.php';

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$search = trim($_GET['search'] ?? '');

$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE nom LIKE :search OR email LIKE :search";
    $params[':search'] = "%{$search}%";
}

$pdo = Database::getConnection();
$total = 0;
$users = [];

if ($pdo) {
    // Total
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuaris {$where}");
    foreach ($params as $k => $v)
        $stmt->bindValue($k, $v);
    $stmt->execute();
    $total = (int) $stmt->fetchColumn();

    // Usuaris
    $offset = ($page - 1) * $perPage;
    $stmt = $pdo->prepare("SELECT id, nom, email, rol, created_at FROM usuaris {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v)
        $stmt->bindValue($k, $v);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $users = $stmt->fetchAll();
}

$totalPages = max(1, (int) ceil($total / $perPage));
?>

<!-- HEADER SECTION -->
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Clients</h1>
        <p class="text-sm text-muted">Consulta els clients registrats</p>
    </div>

    <!-- SEARCH FORM -->
    <form method="get" class="flex items-center gap-2">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="admin_page" value="clients">
        <input type="search" name="search" placeholder="Buscar clients..." value="<?= htmlspecialchars($search) ?>"
            class="h-11 w-full max-w-[360px] rounded-full border border-field-line bg-white px-4 text-[13px] text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
        <button type="submit" class="sr-only">Buscar</button>
    </form>
    </form>

    <!-- CLIENTS TABLE -->
    <section class="rounded-xl border border-card-line bg-white shadow-card min-h-[460px] p-3.5">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse">
                <thead class="bg-thead">
                    <tr>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Client</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Email</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Telèfon</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Comandes</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Registre</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Total gastat</th>
                        <th
                            class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                            Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-muted">No s'han trobat clients</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="px-3 py-[17px] text-[13px] font-medium"><?= htmlspecialchars($user['nom']) ?></td>
                                <td class="px-3 text-[13px] text-muted"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="px-3 text-[13px] text-muted">—</td>
                                <td class="px-3 text-[13px] text-muted">0</td>
                                <td class="px-3 text-[13px] text-muted"><?= date('d M Y', strtotime($user['created_at'])) ?>
                                </td>
                                <td class="px-3 text-[13px] text-muted">0,00 €</td>
                                <td class="px-3">
                                    <div class="flex gap-2">
                                        <a href="index.php?action=admin&admin_page=client_edit&id=<?= (int) $user['id'] ?>"
                                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel">
                                            Editar
                                        </a>
                                        <a href="index.php?action=admin&admin_page=client_delete&id=<?= (int) $user['id'] ?>"
                                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel"
                                            onclick="return confirm('Eliminar aquest client?');">
                                            Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- PAGINATION -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-6 flex flex-wrap items-center justify-between gap-4" aria-label="Paginació">
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?action=admin&admin_page=clients&page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>"
                        class="inline-flex items-center gap-2 rounded-md border border-colorPrimary px-4 py-1.5 text-sm text-colorPrimary transition-colors hover:bg-colorPrimary hover:text-white">
                        <i class="fa-solid fa-arrow-left text-xs"></i> Anterior
                    </a>
                <?php endif; ?>

                <?php
                $start = max(1, $page - 2);
                $end = min($totalPages, $start + 4);
                $start = max(1, $end - 4);
                for ($i = $start; $i <= $end; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white"
                            aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?action=admin&admin_page=clients&page=<?= $i ?>&search=<?= urlencode($search) ?>"
                            class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?action=admin&admin_page=clients&page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>"
                        class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-1.5 text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                        Següent <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>