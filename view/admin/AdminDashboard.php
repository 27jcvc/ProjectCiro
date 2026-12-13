<?php
/**
 * AdminDashboard.php - Contingut del panel d'administració general
 * 
 * @package ProjectCiro\View\Admin
 */

require_once __DIR__ . '/../../model/UserModel.php';
require_once __DIR__ . '/../../model/ArticleClass.php';

// Estadístiques
$totalUsers = 0;
$totalProducts = 0;
$totalOrders = 0;
$totalRevenue = 0.0;

try {
    $pdo = Database::getConnection();
    if ($pdo) {
        $totalUsers = (int) $pdo->query("SELECT COUNT(*) FROM usuaris")->fetchColumn();
        $totalProducts = (int) $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
        // Orders i revenue - si existeixen les taules
        $totalOrders = (int) $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn() ?? 0;
        $totalRevenue = (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos")->fetchColumn() ?? 0.0;
    }
} catch (Throwable $e) {
    error_log("Error stats admin: " . $e->getMessage());
}

// Últims usuaris
$recentUsers = [];
try {
    $pdo = Database::getConnection();
    if ($pdo) {
        $stmt = $pdo->query("SELECT id, nom, email, rol, created_at FROM usuaris ORDER BY created_at DESC LIMIT 5");
        $recentUsers = $stmt->fetchAll();
    }
} catch (Throwable $e) {
    error_log("Error recent users: " . $e->getMessage());
}
?>

<!-- STATS CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Total usuaris</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= number_format($totalUsers) ?></p>
    </div>
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Total productes</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= number_format($totalProducts) ?></p>
    </div>
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Comandes (total)</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= number_format($totalOrders) ?></p>
    </div>
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Ingressos totals</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= number_format($totalRevenue, 2, ',', '.') ?> €</p>
    </div>
</div>

<!-- ACCIONS RÀPIDES -->
<div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
    <h2 class="text-lg font-medium text-colorTitol mb-4">Accions ràpides</h2>
    <div class="flex flex-wrap gap-4">
        <a href="index.php?action=shop"
            class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md text-sm transition-colors">
            Veure botiga
        </a>
        <a href="index.php?action=admin&admin_page=products"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            Gestió de productes
        </a>
        <a href="index.php?action=admin&admin_page=clients"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            Gestió d'usuaris
        </a>
        <a href="index.php?action=admin&admin_page=orders"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            Comandes
        </a>
    </div>
</div>

<!-- TAULA: ÚLTIMS USUARIS REGISTRATS -->
<div class="bg-white border border-colorBorderDark rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-colorBorderDark flex justify-between items-center">
        <h2 class="text-lg font-medium text-colorTitol">Últims usuaris registrats</h2>
        <a href="index.php?action=admin&admin_page=clients" class="text-sm text-colorPrimary hover:underline">Veure
            tots</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">ID
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">Nom
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                        Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">Rol
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">Data
                        registre</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-colorBorderDark">
                <?php if (empty($recentUsers)): ?>
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-colorSubtitol">No hi ha usuaris</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentUsers as $user): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-colorTitol"><?= (int) $user['id'] ?></td>
                            <td class="px-4 py-3 text-colorTitol"><?= htmlspecialchars($user['nom']) ?></td>
                            <td class="px-4 py-3 text-colorSubtitol"><?= htmlspecialchars($user['email']) ?></td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-0.5 rounded text-xs <?= $user['rol'] === 'admin' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
                                    <?= htmlspecialchars($user['rol']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-colorSubtitol"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>