<?php
/**
 * AdminLayout.php - Layout base per a les vistes d'administració
 * 
 * Inclou: sidebar d'admin, header amb usuari, navegació principal
 * 
 * @package ProjectCiro\View\Admin
 */

// Verificar que l'usuari és admin
if (empty($_SESSION['user_id']) || ($_SESSION['user_rol'] ?? '') !== 'admin') {
  header('Location: index.php?action=login');
  exit;
}

$currentPage = $_GET['admin_page'] ?? 'dashboard';
$userName = htmlspecialchars($_SESSION['user_nom'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - <?= ucfirst($currentPage) ?> | Ciro</title>
  <link href="../../public/src/output.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap"
    rel="stylesheet">
</head>

<body class="min-h-screen bg-colorFons font-inter text-ink antialiased">
  <div class="flex min-h-screen">
    <!-- SIDEBAR ADMIN -->
    <aside class="hidden w-[272px] shrink-0 flex-col gap-1 bg-colorPrimary p-5 lg:flex">
      <a href="index.php?action=admin&admin_page=dashboard" class="flex items-center gap-2.5 pb-4">
        <span class="text-xl font-medium italic text-colorFons">Ciro</span>
        <span class="rounded-full bg-colorFons px-3 py-[5px] text-[11px] font-semibold text-colorPrimary">Admin</span>
      </a>
      <div class="h-px w-full bg-line"></div>
      <nav class="mt-1 flex flex-col gap-1" aria-label="Administración">
        <a href="index.php?action=admin&admin_page=dashboard"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Panel
          general</a>
        <a href="index.php?action=admin&admin_page=orders"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Pedidos</a>
        <a href="index.php?action=admin&admin_page=products"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Productos</a>
        <a href="index.php?action=admin&admin_page=clients"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Clientes</a>
        <a href="#"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Inventario</a>
        <a href="#"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Informes</a>
        <a href="#"
          class="flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Roles
          y accesos</a>
      </nav>
      <a href="index.php?action=logout"
        class="mt-auto flex items-center rounded-lg px-4 py-3 text-sm text-colorFons/85 transition-colors hover:bg-white/10">Cerrar
        sesión</a>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex min-w-0 flex-1 flex-col">
      <!-- TOP BAR -->
      <div class="flex items-center justify-between gap-4 border-b border-sand px-5 py-3.5 md:px-8">
        <label class="relative block w-full max-w-[360px]">
          <span class="sr-only">Buscar</span>
          <input type="search" placeholder="Buscar pedidos, clientes, productos…"
            class="h-11 w-full rounded-full border border-field-line bg-white px-4 text-[13px] text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
        </label>
        <div class="flex shrink-0 items-center gap-5">
          <a href="index.php?action=shop"
            class="rounded-md bg-colorPrimary px-5 py-2 text-sm text-white transition-colors hover:bg-colorPrimary-hover">Ver
            tienda</a>
          <div class="flex items-center gap-3">
            <span class="size-9 rounded-full bg-colorPrimary" aria-hidden="true"></span>
            <span class="hidden text-sm font-medium sm:inline"><?= $userName ?></span>
          </div>
        </div>
      </div>

      <main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <h1 class="text-[26px] font-medium italic leading-tight">Administración</h1>
            <p class="text-sm text-muted">Gestiona tu tienda</p>
          </div>
        </div>

        <!-- CONTENT WILL BE INJECTED HERE -->
        <?php if (isset($adminContent)): ?>
          <?= $adminContent ?>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script src="../../public/js/pages.js"></script>
</body>

</html>