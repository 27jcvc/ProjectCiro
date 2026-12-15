<?php
// Entrada de compatibilidad para código que cargaba la entidad y las consultas juntas.
// Carga las consultas para la lectura y escritura de artículos por ID. require_once evita repetir la
// carga.
require_once __DIR__ . '/ArticleModel.php';
