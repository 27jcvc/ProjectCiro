<?php
// Prepara la consulta de clientes para el administrador. Para cambiar qué datos se muestran en pantalla, revisa AdminClients.php.
// Carga las consultas para el listado de cuentas de administración. require_once evita repetir la
// carga.
require_once __DIR__ . '/../../../model/AdminClientsModel.php';
/**
 * ClientsController.php - Gestión de clientes (admin)
 *
 * @package ProjectCiro\Controllers\Admin
 */

// Carga las consultas para las cuentas, las credenciales y los accesos persistentes.
require_once __DIR__ . '/../../../model/UserModel.php';

class ClientsController {
    /**
     * Prepara y muestra el listado de clientes.
     *
     * @return void No devuelve ningún valor.
     */
    public function index(): void {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        [$users, $total] = listAdminClients($page, $perPage, $search);

        $totalPages = max(1, (int)ceil($total / $perPage));

        \App\Helpers\View::render('admin/AdminClients', compact(
            'users', 'total', 'page', 'totalPages', 'search'
        ));
    }

    /**
     * Procesa la baja del cliente seleccionado.
     *
     * @return void No devuelve ningún valor.
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=clients');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=clients');
            exit;
        }

        deleteClient($id);

        header('Location: index.php?action=admin&admin_page=clients');
        exit;
    }
}
