<?php
// Prepara las direcciones de la cuenta. Al leer el formulario distingue el ID de la dirección del ID del usuario que ha iniciado sesión.
// Una dirección nueva puede sugerir el teléfono del perfil. Las direcciones guardadas mantienen su propio número.

// Carga las consultas para las direcciones guardadas del cliente. require_once evita repetir la carga.
require_once __DIR__ . '/../../../model/AddressesModel.php';
$userId = (int) $_SESSION['user_id'];
$action = $_GET['addr_action'] ?? 'list';
$addressId = isset($_GET['id']) ? (int) $_GET['id'] : null;
// Processar formularis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== 'list') {
    $nom = trim($_POST['nom'] ?? '');
    $cognoms = trim($_POST['cognoms'] ?? '');
    $adreca = trim($_POST['adreca'] ?? '');
    $ciutat = trim($_POST['ciutat'] ?? '');
    $codi_postal = trim($_POST['codi_postal'] ?? '');
    $provincia = trim($_POST['provincia'] ?? '');
    $pais = trim($_POST['pais'] ?? 'Espanya');
    $telefon = trim($_POST['telefon'] ?? '');
    $es_principal = isset($_POST['es_principal']) ? 1 : 0;

    if ($nom && $adreca && $ciutat && $codi_postal) {
        if ($action === 'create' || ($action === 'update' && $addressId)) {
            saveClientAddress($userId, $action === 'create' ? null : $addressId, [$nom, $cognoms, $adreca, $ciutat, $codi_postal, $provincia, $pais, $telefon, $es_principal]);
        }
        header('Location: index.php?action=client&client_page=addresses');
        exit;
    }
}

if ($action === 'delete' && $addressId) {
    // La eliminación solo se procesa por POST, después de la validación común del panel.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=client&client_page=addresses');
        exit;
    }
    deleteClientAddress($userId, $addressId);
    header('Location: index.php?action=client&client_page=addresses');
    exit;
}

$addresses = listClientAddresses($userId);
$editAddress = null;
if ($action === 'create') {
    // Carga las consultas para el perfil y los datos de la cuenta.
    require_once __DIR__ . '/../../../model/AccountModel.php';
    $defaultPhone = clientProfile($userId)['telefon'] ?? '';
}
if (($action === 'edit' || $action === 'view') && $addressId) {
    foreach ($addresses as $a) {
        // PDO puede devolver el identificador como texto. Ambos valores deben ser enteros al compararlos.
        if ((int) $a['id'] === $addressId) {
            $editAddress = $a;
            break;
        }
    }
}

return compact('action', 'editAddress', 'addresses') + ['defaultPhone' => $defaultPhone ?? null];
