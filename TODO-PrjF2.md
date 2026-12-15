# ProjectCiro · Lista de comprobación de PrjF2

Revisión del 14 de diciembre de 2026 frente a las nueve páginas de `asd.pdf` («PrjF2 - Miscel·lània»). Se considera equivalente un cambio de nombre o idioma si conserva el comportamiento. En Ciro, la tienda es el listado de artículos y el inicio es una portada independiente.

**Leyenda** · [x] Encontrado · [ ] **Parcial** si hay una base aprovechable · [ ] **Falta** si no se encontró el comportamiento solicitado. «Código» indica inspección sin ejecutar el flujo completo. Las pruebas se identifican explícitamente.

| Bloque del PDF | Estado | Principal diferencia |
|---|---|---|
| 0. Organización, p. 1 | Parcial | MVC funcional con nombres propios. Parte de la sesión todavía se lee en las vistas. |
| 1. Ordenación, pp. 1–2 | Parcial | La tienda no conserva ambas preferencias ni ofrece orden alfabético desde la interfaz. |
| 2. Recordar sesión, pp. 2–4 | Parcial | Funcionan el registro y la revocación por cambio de contraseña. Queda la baja por bloqueo. |
| 3. reCAPTCHA, pp. 4–6 | Implementado en pruebas | Falta configurar las claves del dominio y comprobar un reto real. |
| 4. Búsqueda, pp. 6–8 | Parcial | Funciona por AJAX. La URL del catálogo no reproduce la búsqueda. |
| 5. Administración, pp. 8–9 | Parcial | El listado es HTML. La baja administrativa no está conectada a la interfaz. |

## Comprobación adicional · Alta de joyas

- [x] Abrir «Nueva joya» desde la cuadrícula o la tabla. Ambas enlazan a [la pantalla de alta](http://localhost/ProjectCiro/index.php?action=admin&admin_page=products&admin_action=create).
- [x] Comprobar el formulario generado, su destino POST `admin_action=store`, el campo de sesión y los campos de título, descripción, precio e imagen.
- [x] Probar título vacío, descripción vacía y precio negativo. Los tres casos mostraron error sin insertar filas.
- [x] Insertar «Anell MVC» a 129,95 € con descripción e imagen de prueba. Se recuperó por ID desde administración y por búsqueda y listado desde el modelo de tienda.
- [ ] **Decisión de producto, fuera del PDF.** El alta deja `stock=0` y `disponible=1`. Si las joyas agotadas deben ocultarse, definir esa regla y añadir el stock al formulario. La imagen se indica con URL o ruta, sin subida de archivo.
- [ ] **Verificación pendiente.** Probar en navegador con una cuenta administradora de pruebas el recorrido hasta la redirección y la ficha pública. Añadir el caso al conjunto de pruebas para futuras regresiones.

**Método.** Se ejecutó una copia temporal del código PHP desde CLI con sesión simulada y una conexión de prueba compartida. MariaDB usó una tabla temporal creada con la definición real de `articles`. Se comprobó que era temporal y estaba vacía antes de insertar. El catálogo real conservó sus 24 filas. No se realizó una compra ni se modificaron cuentas.

## 0. Estructura MVC · p. 1

- [x] **Comprobado.** `index.php` inicia la aplicación y `app/Controllers/MainController.php` distribuye las rutas. En el alta, `app/Controllers/Admin/ProductsController.php` valida, `model/ArticleClass.php` inserta y `view/admin/AdminProductsNew.php` presenta el formulario.
- [x] **Comprobado.** `tests/mvc.php` terminó con «MVC OK». No encontró llamadas directas a conexión, preparación o consulta en vistas y controladores, ni lectura de GET o POST o redirecciones en vistas. Pasaron las comprobaciones de sintaxis de 92 PHP y los JavaScript propios de `public/js/`.
- [ ] **Mejora MVC.** Preparar la identidad, el rol y los datos de cabecera antes de renderizar. `view/shared/AccountMenu.php`, `Header.php`, `Start.php` y `view/public/contacto.php` consultan la sesión directamente.
- [ ] **Mejora MVC.** Consolidar la lógica de sesión de `index.php` y `app/Controllers/Auth/`. Documentar qué rutas usan las vistas dinámicas y revisar las plantillas antiguas de `view/public/` antes de retirarlas. El PDF usa otros nombres de archivo. No hace falta duplicar la estructura para conseguir el mismo flujo.

## 1. Ordenación y paginación · pp. 1–2

- [x] **Código y HTTP.** Hay selector de cantidad, página actual, cálculo de totales y consulta paginada. La tienda ofrece 6, 12 y 24. Ver `ShopController.php`, `view/shop/ArticlesPage.php` y `model/CatalogModel.php`.
- [x] **HTTP.** La consulta AJAX admite `sort=titol&order=ASC`. Devolvió seis títulos ordenados y un total de 24 artículos.
- [ ] **Parcial.** Exponer A–Z y Z–A en `view/shop/ShopView.php`. «Novetats» ordena por ID descendente y «Valoració» repite el mismo criterio. Incorporar fecha real si se exige el orden cronológico del PDF. La tabla actual de artículos carece de fecha de creación.
- [ ] **Parcial.** Aplicar la prioridad elección enviada → cookie → valor inicial a cantidad y orden. El controlador lee `qt_pagines` por GET y la cookie `paginacio`. El selector AJAX de `public/js/shop.js` intercepta el envío y no guarda ambas preferencias.
- [ ] **Falta para coincidencia literal.** El ejemplo usa dos formularios POST con cambio automático, cinco artículos iniciales, fecha descendente y cookies hasta 2038. Ciro usa seis, ID descendente y 30 días para la cantidad. Acordar si se pide reproducir esos valores o solo el comportamiento.

**Cierre** · Seleccionar 12 y Z–A, ir a la página 2, recargar y volver a la tienda. Deben mantenerse los dos controles y el orden de las filas.

## 2. Recordar sesión · pp. 2–4

- [x] **Código.** El acceso por POST ofrece «Recordar-me». `LoginController.php` genera selector y validador aleatorios, guarda el hash SHA-256 del validador y crea una cookie de 30 días con HttpOnly, SameSite Lax y Secure bajo HTTPS.
- [x] **Código y esquema local.** `model/UserModel.php` y `remember_tokens` admiten distintos selectores por usuario. El esquema real contiene caducidad y borrado en cascada al eliminar la cuenta.
- [x] **Código.** `index.php` prioriza la sesión, busca un token vigente y comprueba su validador. `LogoutController.php` elimina el token del dispositivo, caduca la cookie, destruye la sesión y vuelve al inicio.
- [x] La casilla aparece marcada por defecto y respeta la selección al corregir errores. El registro y el acceso usan `app/Services/RememberMe.php` para recordar el dispositivo durante 30 días.
- [ ] **Diferencia de diseño.** Al recuperar la identidad desde la cookie, Ciro vuelve a llenar la sesión. El ejemplo consulta la cookie en cada petición y usa 18 segundos de sesión para demostrarlo. Reproducir esa duración solo en una prueba si se exige.
- [x] Cambiar o restablecer la contraseña elimina todos los recordatorios y enlaces de recuperación de esa cuenta en la misma transacción. Las sesiones PHP que ya están abiertas siguen su ciclo normal.
- [ ] **Falta.** Implementar la baja por bloqueo descrita en el documento, con anulación de recordatorios y recuperaciones en la misma transacción. La eliminación física de cuenta que existe hoy tiene un efecto distinto.

**Pruebas** · Se comprobó el formulario por HTTP. Con tablas temporales de MariaDB y emisión de cookie simulada se verificaron el registro, la duración de 30 días y la revocación de dos recordatorios al restablecer la contraseña. En SQLite se comprobó la reversión si falla un borrado. Queda la prueba de extremo a extremo con dos navegadores.

## 3. reCAPTCHA v2 · pp. 4–6

- [x] Contador por sesión y reinicio tras entrar en la cuenta. El tercer fallo activa la casilla de reCAPTCHA v2.
- [x] Carga condicional de la casilla en `view/login/LoginView.php` y mensajes para respuestas ausentes, rechazadas y servicio no disponible.
- [x] Verificación en servidor antes de consultar credenciales mediante `app/Services/LoginAttempts.php` y `app/Services/Recaptcha.php`. Pruebas independientes en `tests/login_attempts.php`.
- [ ] **Producción.** Registrar el dominio para reCAPTCHA v2 de casilla. Usar `config/recaptcha.example.ini` como plantilla de `config/.recaptcha.ini`, excluido de Git. Definir `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY` y `RECAPTCHA_LOCAL_TEST = "0"`. También se admiten variables de entorno. Verificar el acceso con claves reales antes de publicar.

**Pruebas** · Las claves de prueba de Google siempre aceptan la verificación y no protegen el acceso. El modo local requiere activación explícita desde localhost. Los casos de rechazo, servicio caído y acceso correcto se prueban con respuestas simuladas.

## 4. Barra de búsqueda · pp. 6–8

- [x] **Código y HTTP.** El catálogo busca en título y descripción con LIKE y parámetros enlazados. `AjaxController.php` pasa el término a las consultas de listado y recuento. Ambas usan `catalogConditions()`.
- [ ] **Parcial.** El buscador está en los filtros de la tienda. El PDF lo coloca en la barra de navegación solo en el listado principal. Definir la tienda como equivalente de ese listado o añadir la búsqueda en Inicio si se exige literalmente.
- [ ] **Parcial.** Añadir formulario GET y procesar `search` en la carga inicial, recortando espacios y conservando el valor escapado. Actualizar la URL al buscar y paginar. Al probar `shop&search=zzzciro000` aparecieron seis tarjetas y el mismo término por AJAX devolvió cero.
- [ ] **Falta.** Mostrar un encabezado con el término y el total de coincidencias, incluyendo el estado sin resultados. Conservar término, orden y cantidad al copiar el enlace o volver atrás.
- [ ] **Adaptación.** El PDF busca también por apodo de jugador. Para joyería, decidir si el equivalente será una referencia, material o categoría. El filtro por categoría existente utiliza palabras del título y descripción.

**Cierre** · Abrir una búsqueda en otra pestaña y comparar resultados y total con AJAX. Repetir con acentos, espacios y cero coincidencias.

## 5. Administración y usuarios · pp. 8–9

- [x] **Código.** El registro almacena un hash de la contraseña. El modelo usa `usuaris.rol` y el valor `admin`. El panel se comprueba en el servidor y desde el menú administrativo se llega a Clientes.
- [ ] **Parcial.** Documentar en `README.md` el proceso autorizado para promover una cuenta ya registrada y renovar su sesión. No se modificaron roles durante esta comprobación.
- [ ] **Falta.** Completar los enlaces administrativos que pide el PDF para tareas, QR Manager y README. Revisar también la ocultación de la baja en cuentas administradoras.
- [ ] **Parcial.** `AdminClients.php` muestra HTML paginado desde `AdminClientsModel.php` y excluye administradores. El PDF pide cargar la lista por AJAX, mostrar los administradores sin papelera y actualizar la tabla después de cada baja. Si se exige la tecnología del ejemplo, incorporar jQuery y `users.js`.
- [ ] **Parcial.** Hay `ClientsController::delete()` y una consulta que excluye administradores, pero la ruta de clientes llama a `index()` y la tabla no presenta la acción. Conectar el POST de baja, validar ID y tipo, devolver JSON y refrescar la lista.
- [ ] **Falta.** Comprobar sesión y rol vigente en los dos endpoints JSON de usuarios. Devolver 401 sin sesión, 403 sin permiso y una respuesta estructurada en éxito o error. La protección HTML del panel y la API de artículos no cubren estos dos recorridos.
- [ ] **Falta.** Aplicar también la exclusión de administradores en la baja propia del área de cliente. Ver `app/Controllers/Client/SettingsController.php` y `model/AccountModel.php`.

**Cierre** · En una base aislada, probar los tres perfiles de acceso, la baja de un usuario de prueba y la conservación de las cuentas administradoras.

## Orden sugerido

1. Completar la baja por bloqueo, las restricciones de baja y la configuración de reCAPTCHA para producción.
2. Conectar el listado y la baja administrativa con sus controles de acceso.
3. Unificar búsqueda, ordenación, paginación y preferencias.
4. Documentar las adaptaciones a joyería y añadir pruebas repetibles del alta.
