<?php
/**
 * ProductsController.php - Gestión de productos (CRUD)
 * 
 * @package ProjectCiro\Controllers\Admin
 */

require_once __DIR__ . '/../../../model/ArticleClass.php';

class ProductsController {
    private $view = 'grid'; // grid, table, form
    
    public function index(): void {
        $action = $_GET['action'] ?? 'list';
        $view = $_GET['view'] ?? 'grid';
        
        switch ($action) {
            case 'list':
                $this->list($view);
                break;
            case 'create':
                $this->create();
                break;
            case 'store':
                $this->store();
                break;
            case 'edit':
                $this->edit();
                break;
            case 'update':
                $this->update();
                break;
            case 'delete':
                $this->delete();
                break;
            case 'view':
                $this->view();
                break;
            default:
                $this->list($view);
        }
    }
    
    private function list(string $view = 'grid'): void {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');
        
        $where = '';
        $params = [];
        if ($search !== '') {
            // FIX: el mismo placeholder :search se usaba dos veces; con ATTR_EMULATE_PREPARES=false MySQL nativo rechaza parámetros repetidos ("Invalid parameter number"). Se usan dos marcadores.
            $where = "WHERE titol LIKE :search_title OR cos LIKE :search_body";
            $params[':search_title'] = "%{$search}%";
            $params[':search_body'] = "%{$search}%";
        }
        
        $pdo = Database::getConnection();
        $total = 0;
        $products = [];
        
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles {$where}");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->execute();
            $total = (int)$stmt->fetchColumn();
            
            $offset = ($page - 1) * 20;
            $stmt = $pdo->prepare("SELECT * FROM articles {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->bindValue(':limit', 20, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $products = $stmt->fetchAll();
        }
        
        $totalPages = max(1, (int)ceil($total / 20));
        
        // Load appropriate view based on view mode
        $viewFile = match($view) {
            'compact' => '/../../../view/admin/AdminProductsCompact.php',
            'table' => '/../../../view/admin/AdminProductsTable.php',
            default => '/../../../view/admin/AdminProductsGrid.php',
        };
        
        require_once __DIR__ . $viewFile;
    }
    
    private function create(): void {
        // FIX: view/admin/ProductForm.php no existe; la vista real es AdminProductsNew.php (antes el require lanzaba un fatal error).
        require_once __DIR__ . '/../../../view/admin/AdminProductsNew.php';
    }
    
    private function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $titol = trim($_POST['titol'] ?? '');
        $cos = trim($_POST['cos'] ?? '');
        $preu = filter_var($_POST['preu'] ?? 0, FILTER_VALIDATE_FLOAT);
        $imatge = trim($_POST['imatge'] ?? '');
        
        $errors = [];
        if ($titol === '' || $cos === '') {
            $errors[] = 'Títol i descripció són obligatoris.';
        }
        if ($preu === false || $preu < 0) {
            $errors[] = 'Preu no vàlid.';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['titol' => $titol, 'cos' => $cos, 'preu' => $preu, 'imatge' => $imatge];
            header('Location: index.php?action=admin&admin_page=products&action=create');
            exit;
        }
        
        $id = addArticle($titol, $cos, $preu, $imatge);
        if ($id) {
            header('Location: index.php?action=admin&admin_page=products');
        } else {
            header('Location: index.php?action=admin&admin_page=products&action=create');
        }
        exit;
    }
    
    private function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $pdo = Database::getConnection();
        if (!$pdo) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
        
        if (!$product) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        // FIX: ProductForm.php no existe; se reutiliza AdminProductsNew.php para no romper la ruta de edición.
        require_once __DIR__ . '/../../../view/admin/AdminProductsNew.php';
    }
    
    private function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $titol = trim($_POST['titol'] ?? '');
        $cos = trim($_POST['cos'] ?? '');
        $preu = filter_var($_POST['preu'] ?? 0, FILTER_VALIDATE_FLOAT);
        $imatge = trim($_POST['imatge'] ?? '');
        
        $errors = [];
        if ($titol === '' || $cos === '') {
            $errors[] = 'Títol i descripció són obligatoris.';
        }
        if ($preu === false || $preu < 0) {
            $errors[] = 'Preu no vàlid.';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['titol' => $titol, 'cos' => $cos, 'preu' => $preu, 'imatge' => $imatge];
            header("Location: index.php?action=admin&admin_page=products&action=edit&id=$id");
            exit;
        }
        
        $result = modifyArticle($id, $titol, $cos, $preu, $imatge);
        if ($result) {
            header('Location: index.php?action=admin&admin_page=products');
        } else {
            header("Location: index.php?action=admin&admin_page=products&action=edit&id=$id");
        }
        exit;
    }
    
    private function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        // FIX: deleteArticleById() lanza Exception si el artículo no existe; al no capturarla se mostraba la página de error del servidor. Se registra y se vuelve al listado.
        try {
            deleteArticleById($id);
        } catch (Throwable $e) {
            error_log("Error eliminant article $id: " . $e->getMessage());
        }
        header('Location: index.php?action=admin&admin_page=products');
        exit;
    }
    
    private function view(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $pdo = Database::getConnection();
        if (!$pdo) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
        
        if (!$product) {
            header('Location: index.php?action=admin&admin_page=products');
            exit;
        }
        
        // FIX: view/admin/ProductView.php no existe; la vista de detalle real es AdminProductsDetail.php.
        require_once __DIR__ . '/../../../view/admin/AdminProductsDetail.php';
    }
}