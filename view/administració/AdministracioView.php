<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administració - Ciro</title>
    <link href="./public/src/output.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body class="min-h-screen bg-fons flex flex-col">
    <!-- HEADER -->
    <header class="w-full px-6 py-4 md:px-12 flex justify-between items-center border-b border-colorBorderDark/50">
        <h1 class="text-xl font-serif font-normal text-colorTitol">Panell d'Administració</h1>
        <nav class="flex items-center gap-4">
            <span class="text-sm text-colorSubtitol">
                Benvingut, <?= htmlspecialchars($_SESSION['user_nom'] ?? 'Admin') ?>
            </span>
            <a href="index.php?action=logout"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md text-sm transition-colors">
                Tancar sessió
            </a>
        </nav>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow p-6 md:p-12 max-w-6xl mx-auto w-full">
        <section class="space-y-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
                    <h3 class="text-sm text-colorSubtitol mb-1">Total Articles</h3>
                    <p class="text-3xl font-bold text-colorTitol" id="stat-articles">—</p>
                </div>
                <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
                    <h3 class="text-sm text-colorSubtitol mb-1">Total Usuaris</h3>
                    <p class="text-3xl font-bold text-colorTitol" id="stat-usuaris">—</p>
                </div>
                <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
                    <h3 class="text-sm text-colorSubtitol mb-1">Comandes (avui)</h3>
                    <p class="text-3xl font-bold text-colorTitol" id="stat-comandes">—</p>
                </div>
                <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
                    <h3 class="text-sm text-colorSubtitol mb-1">Ingressos (mes)</h3>
                    <p class="text-3xl font-bold text-colorTitol" id="stat-ingressos">—</p>
                </div>
            </div>

            <!-- Accions Ràpides -->
            <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
                <h2 class="text-lg font-medium text-colorTitol mb-4">Accions Ràpides</h2>
                <div class="flex flex-wrap gap-4">
                    <a href="index.php?action=shop"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md text-sm transition-colors">
                        Veure Botiga
                    </a>
                    <button
                        class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors"
                        onclick="alert('Funcionalitat pendent: Gestió d\'articles')">
                        Gestió d'Articles
                    </button>
                    <button
                        class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors"
                        onclick="alert('Funcionalitat pendent: Gestió d\'usuaris')">
                        Gestió d'Usuaris
                    </button>
                    <button
                        class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors"
                        onclick="alert('Funcionalitat pendent: Comandes')">
                        Comandes
                    </button>
                </div>
            </div>

            <!-- Taula d'exemple: Últims usuaris registrats -->
            <div class="bg-white border border-colorBorderDark rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 border-b border-colorBorderDark flex justify-between items-center">
                    <h2 class="text-lg font-medium text-colorTitol">Últims usuaris registrats</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                                    ID</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                                    Nom</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                                    Email</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                                    Rol</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                                    Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-colorBorderDark" id="taula-usuaris">
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-colorSubtitol">Carregant...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="w-full border-t border-colorBorderDark/50 mt-12 pt-8 pb-8 px-6 md:px-12">
        <div class="max-w-6xl mx-auto text-center text-xs text-colorSubtitol">
            © 2024 Ciro - Panell d'Administració
        </div>
    </footer>

    <!-- JS per carregar dades d'exemple (AJAX) -->
    <script>
        // Simulació de càrrega de dades (en producció faries fetch a API)
        document.addEventListener('DOMContentLoaded', function () {
            // Estadístiques simulades
            document.getElementById('stat-articles').textContent = '24';
            document.getElementById('stat-usuaris').textContent = '156';
            document.getElementById('stat-comandes').textContent = '3';
            document.getElementById('stat-ingressos').textContent = '1.245 €';

            // Taula usuaris simulada
            const usuaris = [
                { id: 1, nom: 'Admin', email: 'admin@ciro.com', rol: 'admin', data: '2024-01-15' },
                { id: 2, nom: 'Maria Garcia', email: 'maria@email.com', rol: 'user', data: '2024-03-22' },
                { id: 3, nom: 'Joan Pérez', email: 'joan@email.com', rol: 'user', data: '2024-05-10' },
                { id: 4, nom: 'Anna López', email: 'anna@email.com', rol: 'user', data: '2024-07-01' },
                { id: 5, nom: 'Pere Martí', email: 'pere@email.com', rol: 'user', data: '2024-08-15' },
            ];

            const tbody = document.getElementById('taula-usuaris');
            tbody.innerHTML = usuaris.map(u => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-colorTitol">${u.id}</td>
                    <td class="px-4 py-3 text-colorTitol">${u.nom}</td>
                    <td class="px-4 py-3 text-colorSubtitol">${u.email}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs ${u.rol === 'admin'
                    ? 'bg-red-100 text-red-700'
                    : 'bg-green-100 text-green-700'
                }">${u.rol}</span>
                    </td>
                    <td class="px-4 py-3 text-colorSubtitol">${u.data}</td>
                </tr>
            `).join('');
        });
    </script>
</body>

</html>