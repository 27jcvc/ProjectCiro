<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Article.php';
require_once __DIR__ . '/ArticlePhotosModel.php';

// Operaciones de escritura y consultas por ID. Los listados filtrados están en CatalogModel.
// Inserta un artículo nuevo mediante una consulta preparada con bindParam.
// El alta devuelve el ID generado para poder recuperar la ficha. Si se omiten stock y disponibilidad, la joya se publica con cero unidades.
function addArticle(string $titol, string $cos, float $preu = 0.0, string $imatge = '', int $stock = 0, bool $disponible = true): int|false
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    if (articlePhotoTaken($imatge)) return false;

    // Usa parámetros enlazados con bindParam para separar los datos del texto SQL.
    $stmt = $connexio->prepare(
        'INSERT INTO articles (titol, cos, preu, imatge, disponible, stock, creada_el) VALUES (:titol, :cos, :preu, :imatge, :disponible, :stock, NOW())'
    );

    $disponibleInt = $disponible ? 1 : 0;

    // bindParam: vincula variables por referencia
    $stmt->bindParam(':titol', $titol, PDO::PARAM_STR);
    $stmt->bindParam(':cos', $cos, PDO::PARAM_STR);
    $stmt->bindParam(':preu', $preu, PDO::PARAM_STR); // PDO::PARAM_STR para decimales
    $stmt->bindParam(':imatge', $imatge, PDO::PARAM_STR);
    $stmt->bindParam(':disponible', $disponibleInt, PDO::PARAM_INT);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);

    $resultat = $stmt->execute();

    $lastId = $resultat ? (int)$connexio->lastInsertId() : false;

    Database::close($connexio);

    return $lastId;
}

// Elimina un artículo existente después de validar su identificador.
function deleteArticleById(int $id): bool
{
    // Rechaza identificadores vacíos o que no correspondan a un artículo existente.
    if ($id <= 0 || !verifyId($id)) {
        throw new Exception('Article inexistent');
    }

    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // Prepara y ejecuta el borrado restringido al ID validado con bindValue.
    $stmt = $connexio->prepare('DELETE FROM articles WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $executat = $stmt->execute();

    // Si la consulta falla, informa del resultado sin continuar como éxito.
    if (!$executat || $stmt->rowCount() !== 1) {
        Database::close($connexio);
        return false;
    }

    Database::close($connexio);

    return true;
}

// Comprueba en la base de datos si existe una fila con el identificador dado.
function verifyId(int $id): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // La consulta preparada busca únicamente el ID proporcionado.
    $stmt = $connexio->prepare(
        'SELECT id FROM articles WHERE id = :id'
    );
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // fetchColumn devuelve false cuando la consulta no encuentra una fila.
    $existeix = $stmt->fetchColumn() !== false;

    Database::close($connexio);

    return $existeix;
}

// Comprueba en la base de datos si existe una fila con el título dado.
function verifyTitol(string $title): bool
{
    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    // La consulta preparada busca únicamente el título proporcionado.
    $stmt = $connexio->prepare(
        'SELECT id FROM articles WHERE titol = :titol'
    );
    $stmt->bindValue(':titol', $title, PDO::PARAM_STR);
    $stmt->execute();

    $existeix = $stmt->fetchColumn() !== false;

    Database::close($connexio);

    return $existeix;
}

// Actualiza el título y el contenido del artículo identificado por su ID.
function modifyArticle(int $id, string $title, string $cos, float $preu, string $imatge, int $stock = 0, bool $disponible = true): bool
{
    // Evita ejecutar la actualización si no existe el artículo solicitado.
    if (!verifyId($id)) {
        throw new Exception('Article inexistent');
    }

    $connexio = Database::getConnection();

    if ($connexio === null) {
        return false;
    }

    if (articlePhotoTaken($imatge, $id)) return false;

    // Prepara la actualización y utiliza bindParam para los valores.
    $stmt = $connexio->prepare(
        'UPDATE articles
         SET titol = :titol,
             cos = :cos,
             preu = :preu,
             imatge = :imatge,
             disponible = :disponible,
             stock = :stock
         WHERE id = :id'
    );

    $disponibleInt = $disponible ? 1 : 0;

    // bindParam para cada parámetro
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':titol', $title, PDO::PARAM_STR);
    $stmt->bindParam(':cos', $cos, PDO::PARAM_STR);
    $stmt->bindParam(':preu', $preu, PDO::PARAM_STR);
    $stmt->bindParam(':imatge', $imatge, PDO::PARAM_STR);
    $stmt->bindParam(':disponible', $disponibleInt, PDO::PARAM_INT);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);

    $resultat = $stmt->execute();

    Database::close($connexio);

    return $resultat;
}

// Recupera todos los artículos y los devuelve como una lista de objetos Article.
function getArticles(): array
{
    $connexio = Database::getConnection();
    $articles = [];

    // Solo consulta y transforma filas si se obtuvo una conexión válida.
    if ($connexio != null) {
        // Prepara la consulta que obtiene todas las filas de artículos.
        $stmt = $connexio->prepare('SELECT * FROM articles');

        // Ejecuta la consulta; no requiere parámetros porque no tiene filtros.
        $stmt->execute();

        // Recupera el conjunto de filas devueltas por la consulta.
        $resultats = $stmt->fetchAll();

        // Convierte cada fila asociativa en un objeto Article.
        foreach ($resultats as $fila) {
            array_push($articles, new Article(
                $fila['id'],
                $fila['titol'],
                $fila['cos'],
                $fila['preu'],
                $fila['imatge'],
                $fila['disponible'] ?? 1,
                $fila['stock'] ?? 0
            ));
        }
    }

    Database::close($connexio);

    return $articles;
}

// Recupera un número limitado de artículos (LIMIT con bindValue).
function getQtArticles(int $qt): array
{
    $connexio = Database::getConnection();
    $articles = [];

    if ($connexio != null) {
        // Prepara la consulta con placeholder para LIMIT
        $stmt = $connexio->prepare('SELECT * FROM articles LIMIT :qt');

        // bindValue para LIMIT (debe ser entero)
        $stmt->bindValue(':qt', $qt, PDO::PARAM_INT);
        $stmt->execute();

        $resultats = $stmt->fetchAll();

        foreach ($resultats as $fila) {
            array_push($articles, new Article(
                $fila['id'],
                $fila['titol'],
                $fila['cos'],
                $fila['preu'],
                $fila['imatge'],
                $fila['disponible'] ?? 1,
                $fila['stock'] ?? 0
            ));
        }
    }

    Database::close($connexio);

    return $articles;
}

// Obtiene el total de artículos (COUNT)
function getTotalArticles(): int
{
    $connexio = Database::getConnection();
    $total = 0;

    if ($connexio != null) {
        // Prepara la consulta para contar los registros
        $stmt = $connexio->prepare('SELECT COUNT(*) FROM articles');
        $stmt->execute();

        // fetchColumn() obtiene directamente el valor numérico de la primera columna
        $total = (int) $stmt->fetchColumn();
    }

    Database::close($connexio);

    return $total;
}

// Recupera artículos paginados con LIMIT y OFFSET usando bindValue
function getArticlesPaginados(int $limite, int $offset): array
{
    $db = Database::getConnection();

    if ($db === null) {
        return [];
    }

    $stmt = $db->prepare("SELECT * FROM articles ORDER BY id DESC LIMIT :limite OFFSET :offset");

    // bindValue para LIMIT y OFFSET (enteros)
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $resultats = $stmt->fetchAll();

    $articles = [];
    foreach ($resultats as $fila) {
        $articles[] = new Article(
            $fila['id'],
            $fila['titol'],
            $fila['cos'],
            $fila['preu'],
            $fila['imatge'],
            $fila['disponible'] ?? 1,
            $fila['stock'] ?? 0
        );
    }

    Database::close($db);

    return $articles;
}
