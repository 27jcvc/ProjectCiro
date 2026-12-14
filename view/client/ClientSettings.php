<?php
/**
 * ClientSettings.php - Configuració del compte
 * 
 * @package ProjectCiro\View\Client
 */

require_once __DIR__ . '/../../model/UserModel.php';

$userId = (int) $_SESSION['user_id'];
$action = $_GET['settings_action'] ?? 'profile';

$pdo = Database::getConnection();
$user = getUserById($userId);

// Processar formularis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'profile') {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Verificar si l'email ja existeix (excloent l'usuari actual)
            $stmt = $pdo->prepare("SELECT id FROM usuaris WHERE email = :email AND id != :id");
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare("UPDATE usuaris SET nom = :nom, email = :email WHERE id = :id");
                $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
                $stmt->bindValue(':email', $email, PDO::PARAM_STR);
                $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
                $stmt->execute();

                $_SESSION['user_nom'] = $nom;
                $_SESSION['user_email'] = $email;
                $success = 'Perfil actualitzat correctament';
            } else {
                $errors[] = 'Aquest email ja està registrat';
            }
        }
    } elseif ($action === 'password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // FIX: getUserById() no devuelve el hash de la contraseña, así que $user['password'] no existía y cambiar la contraseña siempre fallaba. Se consulta el hash aparte.
        $stmtPwd = $pdo->prepare('SELECT password FROM usuaris WHERE id = :id');
        $stmtPwd->bindValue(':id', $userId, PDO::PARAM_INT);
        $stmtPwd->execute();
        $currentHash = $stmtPwd->fetchColumn();

        if ($currentHash && password_verify($currentPassword, $currentHash)) {
            if (strlen($newPassword) >= 8) {
                if ($newPassword === $confirmPassword) {
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE usuaris SET password = :pass WHERE id = :id");
                    $stmt->bindValue(':pass', $newHash, PDO::PARAM_STR);
                    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
                    $stmt->execute();
                    $success = 'Contrasenya actualitzada correctament';
                } else {
                    $errors[] = 'Les noves contrasenyes no coincideixen';
                }
            } else {
                // FIX: el missatge deia "La contrasenya actual és incorrecta" quan el problema era que la nova tenia menys de 8 caràcters; no indicava el requisit real.
                $errors[] = 'La nova contrasenya ha de tenir almenys 8 caràcters';
            }
        } else {
            // FIX: si la contrasenya actual era incorrecta no s'afegia cap error (el següent elseif comprovava delete_account), així que el formulari no donava cap feedback. Ara s'informa.
            $errors[] = 'La contrasenya actual és incorrecta';
        }
    } elseif ($action === 'delete_account') {
        // FIX: aquesta branca estava niuada dins del canvi de contrasenya, per la qual cosa no s'executava mai i el compte no es podia eliminar. Ara és germana de profile/password.
        $confirm = $_POST['confirm_delete'] ?? '';
        if ($confirm === 'ELIMINAR') {
            // Eliminar usuari (cascade eliminarà tokens, adreces, etc.)
            $stmt = $pdo->prepare("DELETE FROM usuaris WHERE id = :id");
            $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            // Tancar sessió
            session_destroy();
            header('Location: index.php?action=home');
            exit;
        } else {
            $errors[] = 'Has d\'escriure "ELIMINAR" per confirmar';
        }
    }
}

$tabs = [
    'profile' => 'Perfil',
    'password' => 'Contrasenya',
    'notifications' => 'Notificacions',
    'privacy' => 'Privacitat',
    'delete_account' => 'Eliminar compte'
];
$currentTab = $tabs[$action] ?? 'profile';
?>

<!-- HEADER -->
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Configuració del compte</h1>
        <p class="text-sm text-muted">Gestiona les teves dades i preferències</p>
    </div>
</div>

<!-- TABS -->
<nav class="mb-6 flex flex-wrap gap-1 bg-white/5 rounded-lg p-1" aria-label="Configuració">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="?action=client&client_page=settings&settings_action=<?= $key ?>"
            class="px-4 py-2 text-sm rounded-md transition-colors <?= $action === $key ? 'bg-colorFons text-colorPrimary font-medium' : 'text-colorFons/70 hover:text-colorFons' ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if (isset($success)): ?>
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm" role="alert">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm" role="alert">
        <ul class="list-disc list-inside space-y-1">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- PROFILE TAB -->
<?php if ($action === 'profile'): ?>
    <div class="max-w-xl mx-auto">
        <h2 class="text-[26px] font-medium italic leading-tight mb-6">Perfil</h2>

        <form method="post" class="space-y-6">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))) ?>">

            <div class="rounded-xl border border-card-line bg-white shadow-card p-6">
                <div class="space-y-4">
                    <div>
                        <label for="nom" class="block text-sm font-medium mb-1">Nom complet *</label>
                        <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($user['nom'] ?? '') ?>"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email *</label>
                        <input type="email" id="email" name="email" required
                            value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Rol</label>
                        <input type="text" value="<?= ucfirst($user['rol'] ?? 'user') ?>" disabled
                            class="w-full rounded-lg border border-field-line bg-gray-100 px-4 py-2.5 text-sm text-muted">
                        <p class="mt-1 text-xs text-muted">El rol només pot ser modificat per un administrador</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Membre des de</label>
                        <input type="text" value="<?= date('d M Y', strtotime($user['created_at'])) ?>" disabled
                            class="w-full rounded-lg border border-field-line bg-gray-100 px-4 py-2.5 text-sm text-muted">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-line">
                <button type="submit"
                    class="rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">Guardar
                    canvis</button>
            </div>
        </form>
    </div>

<?php elseif ($action === 'password'): ?>
    <!-- PASSWORD TAB -->
    <div class="max-w-xl mx-auto">
        <h2 class="text-[26px] font-medium italic leading-tight mb-6">Canviar contrasenya</h2>

        <form method="post" class="space-y-6">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))) ?>">

            <div class="rounded-xl border border-card-line bg-white shadow-card p-6">
                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium mb-1">Contrasenya actual *</label>
                        <input type="password" id="current_password" name="current_password" required
                            autocomplete="current-password"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium mb-1">Nova contrasenya *</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                        <p class="mt-1 text-xs text-muted">Mínim 8 caràcters, majúscula, minúscula i número</p>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium mb-1">Confirmar nova contrasenya
                            *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-line">
                <button type="submit"
                    class="rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">Actualitzar
                    contrasenya</button>
            </div>
        </form>
    </div>

<?php elseif ($action === 'delete_account'): ?>
    <!-- DELETE ACCOUNT TAB -->
    <div class="max-w-xl mx-auto">
        <div class="rounded-xl border border-red-200 bg-red-50 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-2xl"></i>
                <div>
                    <h2 class="text-[22px] font-medium text-red-700">Eliminar compte</h2>
                    <p class="text-red-600 text-sm">Aquesta acció és irreversible</p>
                </div>
            </div>

            <div class="space-y-4 text-sm text-red-700 mb-6">
                <p><strong>Què passa quan elimines el teu compte:</strong></p>
                <ul class="list-disc list-inside space-y-2 mt-2">
                    <li>S'eliminaran totes les teves dades personals</li>
                    <li>S'eliminaran les teves comandes i historial</li>
                    <li>S'eliminaran les teves adreces i mètodes de pagament</li>
                    <li>No podràs recuperar el compte</li>
                </ul>
            </div>

            <form method="post" class="space-y-4">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))) ?>">

                <div>
                    <label for="confirm_delete" class="block text-sm font-medium mb-1">Escriu "ELIMINAR" per confirmar
                        *</label>
                    <input type="text" id="confirm_delete" name="confirm_delete" required autocomplete="off"
                        class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-line">
                    <a href="index.php?action=client&client_page=settings"
                        class="rounded-lg border border-field-line bg-white px-5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-panel">Cancel·lar</a>
                    <button type="submit"
                        class="rounded-[10px] bg-red-600 px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-red-700">Eliminar
                        el meu compte</button>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- NOTIFICATIONS / PRIVACY PLACEHOLDERS -->
    <div class="max-w-xl mx-auto text-center py-12">
        <i class="fa-solid fa-gear text-4xl text-muted mb-4"></i>
        <h3 class="text-lg font-medium text-colorTitol mb-2">En desenvolupament</h3>
        <p class="text-muted mb-6">Aquesta secció estarà disponible aviat</p>
        <a href="index.php?action=client&client_page=settings&settings_action=profile"
            class="inline-flex items-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">
            Tornar al perfil
        </a>
    </div>
<?php endif; ?>