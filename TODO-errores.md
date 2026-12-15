# ProjectCiro · Seguimiento de errores

Revisión local del 14 de diciembre de 2026 en [ProjectCiro](http://localhost/ProjectCiro/). Las rutas de código parten de la raíz del repositorio. Las pruebas propuestas para cerrar cada tarea deben hacerse con datos de prueba.

## Cambios MVC aplicados

Se separaron el procesamiento de peticiones, el acceso a datos y la presentación. Los detalles de cada tarea describen el problema original. La tienda y su filtro AJAX comparten consultas, los listados administrativos usan datos reales y los ingresos excluyen pedidos cancelados.

Se verificaron rutas públicas por HTTP y paneles por CLI con sesiones simuladas. Ejecutar `C:\xampp\php\php.exe tests/mvc.php` desde la raíz para comprobar la separación de capas y las operaciones con SQLite en memoria. Queda por validar visualmente el panel y probar el interruptor de disponibilidad en un navegador con sesión de administrador.

## Prioridad alta

- [ ] **01 · Hacer que Contacte entregue el mensaje y el adjunto.** HTML y código. En [Contacte](http://localhost/ProjectCiro/index.php?action=contacto) el formulario usa GET por defecto. Los datos pasan a la URL, se pierde la acción de contacto y el archivo no se transmite. El script solo cambia las pestañas. En `view/public/contacto.php:81–128,211–232` y `app/Controllers/MainController.php`, implementar un POST multipart, procesar el tipo de consulta y desactivar los campos ocultos. **Prueba** — enviar una consulta y un encargo con foto. Comprobar recepción, adjunto y confirmación sin datos personales en la URL.

- [x] **02 · Guardar los cambios del interruptor «Visible».** Código. `view/admin/AdminLayout.php:36` enlaza a `index.php?action=admin&admin_page=products`. En `public/js/pages.js:27–36` cambia la etiqueta, pero se busca «admin» en el pathname, que termina en index.php. Así se omite la petición. Identificar el panel mediante el marcado o el parámetro action. **Prueba** — cambiar un producto en tabla y cuadrícula, comprobar una petición por cambio y recargar para verificar el valor.

- [x] **03 · Respetar la visibilidad en el catálogo público.** Código. Aunque se guarde el cambio anterior, las consultas de `model/ArticleClass.php:305,326` y `app/Controllers/Api/AjaxController.php:370–416,435–478` incluyen productos ocultos. Aplicar el mismo criterio de disponibilidad al listado público y al recuento, conservando el acceso administrativo. **Prueba** — ocultar un artículo y verificar portada de tienda, búsqueda por título, filtros y total de páginas. Debe seguir apareciendo en administración.

## Prioridad media

- [ ] **04 · Completar la recuperación de contraseña.** HTML y código. [Iniciar sesión](http://localhost/ProjectCiro/index.php?action=login) carece de enlace a [recuperación](http://localhost/ProjectCiro/index.php?action=forgot-password). El envío está simulado en `app/Controllers/Auth/ForgotPasswordController.php:43–65` y `view/login/ForgotPasswordView.php:48–61`. Añadir el enlace en `view/login/LoginView.php` y configurar la entrega real antes de publicar. **Prueba** — completar el recorrido desde el inicio de sesión usando un buzón de prueba y entrar con la nueva contraseña.

- [ ] **05 · Corregir la ordenación «Valoració».** HTML y código. En `view/shop/ShopView.php:657,675`, tanto «Novetats» como «Valoració» envían id descendente. `app/Controllers/Api/AjaxController.php:366–367` solo admite id, título y precio. Implementar la ordenación por puntuación o retirar la opción hasta disponer de valoraciones. **Prueba** — con dos productos cuya puntuación y fecha sigan órdenes contrarios, comprobar que el mejor valorado sale primero.

- [ ] **06 · Conservar página y cantidad al recargar la tienda.** HTTP y código. Abrir la [tienda](http://localhost/ProjectCiro/index.php?action=shop) en una sesión nueva, elegir 12 y avanzar a la página 2. `public/js/shop.js:1099–1120` intercepta ambos controles sin actualizar la URL. La petición AJAX usa limit y page, mientras que `app/Controllers/Shop/ShopController.php:31,86–104` lee p y qt_pagines y solo entonces guarda la preferencia. Sincronizar ambos flujos. **Prueba** — recargar y usar Atrás. La página, la cantidad y los productos deben corresponder al estado elegido.

- [ ] **07 · Evitar que una búsqueda anterior sobrescriba la última.** Riesgo detectado en código, pendiente de reproducir con latencia. En `public/js/shop.js:845–884,1019–1042` cada respuesta actualiza la cuadrícula aunque haya otra petición más reciente. Cancelar solicitudes anteriores o ignorar respuestas obsoletas, incluido su indicador de carga. **Prueba** — retrasar la primera de dos búsquedas y comprobar que la última conserva sus artículos y paginación.

- [ ] **08 · Dar destino a los enlaces del pie.** HTTP. En `view/main/index.php:190–194`, `view/shop/ShopView.php:715–719` y `view/public/contacto.php:146–150` los enlaces de ayuda, seguimiento, devoluciones, envíos y contacto apuntan a `#`. Enlazar Contacte con su página y completar u ocultar los demás destinos pendientes. **Prueba** — recorrer los tres pies y comprobar que cada enlace abre el contenido anunciado.

## Prioridad baja

- [ ] **09 · Reparar «Qui som» en dos vistas públicas.** HTTP. [Productes](http://localhost/ProjectCiro/index.php?action=home_productes) y [Preferits](http://localhost/ProjectCiro/index.php?action=tienda_favoritos_login) enlazan a un identificador local inexistente. En `view/public/home_productes.php:35` y `view/public/tienda_favoritos_login.php:34` usar `index.php?action=home#qui-som`. **Prueba** — ambos enlaces deben llevar a la sección de `view/main/index.php:136`.

- [x] **10 · Corregir cinco inclusiones obsoletas.** Código fuera del recorrido principal. `app/Controllers/Auth/AuthController.php:12–24` apunta cuatro veces al directorio inexistente controller. `app/Controllers/Client/DashboardController.php:46` carga Dashboard.php, pero la vista actual es ClientDashboard.php. Retirar los controladores si ya no se usan o actualizar sus rutas y los datos que entregan. **Prueba** — verificar los destinos de require_once y ejecutar los controladores que se conserven.

## Organización MVC · Revisión inicial

El proyecto tiene un punto de entrada y controladores por área. La separación falla sobre todo al preparar los datos. Se encontraron llamadas a `prepare()` o `query()` en 11 vistas y 8 controladores. El recuento incluye archivos fuera del flujo principal.

- [x] **11 · Alta · Unificar los ingresos de administración.** `app/Controllers/Admin/DashboardController.php:14–21,45` excluye los pedidos cancelados. `view/admin/AdminDashboard.php:17–35,59` vuelve a consultar los datos y muestra una suma que los incluye. Centralizar las consultas en el modelo, pasar las estadísticas y usuarios recientes desde el controlador y eliminar las consultas de la vista. **Prueba** — con 100 € en pedidos válidos y 20 € cancelados, la pantalla debe mostrar 100 € siguiendo el criterio del controlador.

- [x] **12 · Alta · Sacar las escrituras de las vistas de cliente.** Empezar por `view/client/ClientAddresses.php:18–84`, que lista, crea, modifica y borra direcciones. Separar el procesamiento de la petición en un controlador y el acceso a datos en un modelo. Repetir en ClientPayments, ClientSettings y ClientFavorites. **Prueba** — verificar cada operación y comprobar que renderizar la plantilla por sí sola no cambia datos.

- [x] **13 · Media · Preparar el catálogo antes de mostrarlo.** `view/shop/ShopView.php:14–20,697–701` consulta pedidos y llama a funciones del controlador que recuperan y pintan artículos y paginación. Preparar pedidos, artículos y total de páginas en ShopController mediante modelos. Dejar el HTML en las vistas. **Prueba** — conservar filtros y paginación y calcular el total una sola vez por petición.

- [x] **14 · Media · Consolidar el acceso a datos.** Los modelos actuales están en `model/`. Las carpetas app/Models, app/Repositories y app/Services están vacías. Mantener una única ubicación para los modelos y extraer gradualmente las consultas de Admin, Client y Api. Empezar por compartir los criterios de catálogo de la tarea 03 entre PHP y AJAX. **Prueba** — comparar identificadores y totales en ambas respuestas con los mismos filtros.

Referencia conceptual consultada mediante Context7 — [Separación de responsabilidades MVC](https://github.com/codeigniter4/userguide/blob/master/docs/concepts/mvc.md). Se aplica como orientación para PHP propio, sin requerir un framework.

## Alcance de la revisión inicial

Se comprobó la sintaxis de 62 PHP y 4 JavaScript propios, sin errores. Se revisaron las inclusiones literales relativas a __DIR__ y se contrastaron rutas, vistas, scripts y consultas. Se consultó [la referencia de PHP para el modo de comprobación de sintaxis](https://www.php.net/manual/en/features.commandline.options.php) mediante Context7.

En localhost se comprobaron nueve vistas públicas, las cuatro páginas del catálogo, el selector de 12 artículos, ocho recursos locales y respuestas AJAX de paginación y ordenación por precio. Cliente y administración llevaron al inicio de sesión como visitante.

Las pruebas HTTP no ejecutaron JavaScript en un navegador. No se verificaron visualmente los diseños, las sesiones autenticadas, los envíos reales ni las operaciones de escritura. No se auditaron dependencias de terceros. Las casillas marcadas indican correcciones implementadas.
