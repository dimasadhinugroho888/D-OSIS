<?php
/**
 * Layout Utama Aplikasi.
 * Variabel yang tersedia: $view, $title, $breadcrumb, $__content
 */
$user = auth();
global $currentUrl;
$currentUrl = trim($_GET['url'] ?? '', '/');
$flashMessages = flash();
$isCollapsed = false;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard') ?> | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2', 100: '#fee2e2', 200: '#fecaca', 300: '#fca5a5',
                            400: '#f87171', 500: '#ef4444', 600: '#dc2626', 700: '#b91c1c',
                            800: '#991b1b', 900: '#7f1d1d'
                        }
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F9FAFB] font-poppins text-gray-900 antialiased">

<?php
// ====== Helper menu ======
function menu_item($label, $url, $icon, $activePrefix = null, $isActive = false)
{
    global $currentUrl;
    $active = $isActive || ($activePrefix && (str_starts_with($currentUrl, $activePrefix) || $currentUrl === $activePrefix));
    $href = base_url($url);
    return [
        'label'  => $label,
        'url'    => $href,
        'icon'   => $icon,
        'active' => $active,
    ];
}

$isAdmin = is_role('administrator');
$isPembina = is_role('pembina');

$menus = [
    'UTAMA' => [
        menu_item('Dashboard', 'dashboard', 'layout-dashboard', 'dashboard'),
    ],
    'ORGANISASI' => [
        menu_item('Data Anggota', 'anggota', 'users', 'anggota'),
        menu_item('Struktur Organisasi', 'struktur', 'network', 'struktur'),
    ],
    'KEGIATAN' => [
        menu_item('Program Kerja', 'program', 'clipboard-list', 'program'),
        menu_item('Agenda', 'agenda', 'calendar-days', 'agenda'),
        menu_item('Dokumentasi', 'dokumentasi', 'camera', 'dokumentasi'),
        menu_item('Pengumuman', 'pengumuman', 'megaphone', 'pengumuman'),
    ],
    'ADMINISTRASI' => [
        menu_item('Keuangan', 'keuangan', 'wallet', 'keuangan'),
        menu_item('Inventaris', 'inventaris', 'box', 'inventaris'),
        menu_item('Surat Menyurat', 'surat', 'mail', 'surat'),
        menu_item('Proposal & LPJ', 'proposal', 'file-text', 'proposal'),
        menu_item('Arsip', 'arsip', 'archive', 'arsip'),
    ],
    'LAPORAN' => [
        menu_item('Laporan', 'laporan', 'bar-chart-3', 'laporan'),
    ],
    'PENGATURAN' => [
        menu_item('Pengaturan', 'pengaturan', 'settings', 'pengaturan'),
    ],
];
?>

<div class="flex min-h-screen">
    <!-- ==================== SIDEBAR ==================== -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 flex flex-col transition-all duration-300 lg:translate-x-0 -translate-x-full"
           aria-label="Sidebar">

        <!-- Logo -->
        <div class="flex items-center justify-between px-5 h-16 border-b border-gray-100 shrink-0">
            <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
                    </svg>
                </div>
                <div id="logoText" class="leading-tight">
                    <p class="font-bold text-gray-900"><?= e(APP_NAME) ?></p>
                    <p class="text-[10px] text-gray-500 tracking-wide">SISTEM INFORMASI OSIS</p>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-gray-600 p-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 dosis-scrollbar" id="sidebarMenu">
            <?php foreach ($menus as $group => $items): ?>
                <?php if ($group === 'LAPORAN' && !($isAdmin || $isPembina)) continue; ?>
                <?php if ($group === 'PENGATURAN' && !$isAdmin) continue; ?>

                <p class="px-3 mb-1.5 mt-4 text-[10px] font-semibold tracking-widest text-gray-400 uppercase first:mt-0"><?= e($group) ?></p>
                <ul class="space-y-1">
                    <?php foreach ($items as $item): ?>
                        <?php if ($group === 'PENGATURAN' && !$isAdmin) continue; ?>
                        <li>
                            <a href="<?= e($item['url']) ?>"
                               class="sidebar-link <?= $item['active'] ? 'active' : '' ?> flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition group">
                                <span class="w-5 h-5 shrink-0"><i data-lucide="<?= e($item['icon']) ?>" class="w-5 h-5"></i></span>
                                <span class="sidebar-label"><?= e($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </nav>

        <!-- Footer Sidebar -->
        <div class="border-t border-gray-100 p-3">
            <div class="rounded-xl bg-gray-50 p-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-red-600 text-white flex items-center justify-center text-sm font-semibold shrink-0">
                        <?= e(strtoupper(substr($user['nama'], 0, 1))) ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate"><?= e($user['nama']) ?></p>
                        <p class="text-[11px] text-gray-500 capitalize"><?= e($user['role']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Overlay mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 z-30 bg-black/40 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- ==================== KONTEN ==================== -->
    <div id="mainContent" class="flex-1 lg:pl-64 min-w-0 flex flex-col transition-all duration-300">

        <!-- Navbar -->
        <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-gray-200">
            <div class="flex items-center gap-3 px-4 sm:px-6 h-16">
                <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-800 p-2 -ml-2 rounded-lg hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <div class="hidden sm:block text-sm text-gray-500">
                    <?php
                    $schoolName = settings('nama_sekolah', 'Sekolah');
                    ?>
                    <span class="font-medium text-gray-700"><?= e($schoolName) ?></span>
                    <span class="mx-1.5 text-gray-300">|</span>
                    <span><?= e(settings('tahun_ajaran', '')) ?></span>
                </div>

                <div class="flex-1"></div>

                <!-- Global Search -->
                <form action="<?= base_url('search') ?>" method="GET" class="hidden md:flex items-center">
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" name="q" value="<?= e(query('q')) ?>" placeholder="Cari..." 
                               class="w-52 lg:w-64 rounded-xl border border-gray-200 bg-gray-50 py-2 pl-9 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    </div>
                </form>

                <a href="<?= base_url('dashboard') ?>" class="p-2 text-gray-500 hover:text-gray-800 rounded-lg hover:bg-gray-100 relative" title="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </a>

                <!-- Dropdown User -->
                <div class="relative">
                    <button onclick="toggleDropdown('userDropdown')"
                            class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-gray-100 transition group">
                        <div class="w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center text-xs font-bold">
                            <?= e(strtoupper(substr($user['nama'], 0, 1))) ?>
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-sm font-semibold text-gray-800"><?= e(truncate($user['nama'], 16)) ?></p>
                            <p class="text-[11px] text-gray-500 capitalize"><?= e($user['role']) ?></p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 group-hover:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>

                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-gray-100 shadow-xl py-2 z-50">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-800"><?= e($user['nama']) ?></p>
                            <p class="text-xs text-gray-500">@<?= e($user['username']) ?></p>
                        </div>
                        <a href="<?= base_url('profil') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                            <i data-lucide="user" class="w-4 h-4 text-gray-400"></i> Profil Saya
                        </a>
                        <?php if ($isAdmin): ?>
                            <a href="<?= base_url('pengaturan') ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                <i data-lucide="settings" class="w-4 h-4 text-gray-400"></i> Pengaturan
                            </a>
                        <?php endif; ?>
                        <div class="border-t border-gray-100 my-1"></div>
                        <form method="POST" action="<?= base_url('logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- ==================== KONTEN UTAMA ==================== -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
            <!-- Breadcrumb -->
            <?php if (!empty($breadcrumb)): ?>
                <nav class="flex items-center gap-1.5 text-sm text-gray-500 mb-5 flex-wrap" aria-label="Breadcrumb">
                    <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-1 hover:text-red-600 transition">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <?php foreach ($breadcrumb as $i => $crumb): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                        <?php if (is_array($crumb)): ?>
                            <a href="<?= e(base_url($crumb['url'])) ?>" class="hover:text-red-600 transition"><?= e($crumb['label']) ?></a>
                        <?php else: ?>
                            <span class="font-medium text-gray-800"><?= e($crumb) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?= $__content ?>
        </main>

        <!-- Footer -->
        <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-gray-200 bg-white">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-400">
                <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> v<?= e(APP_VERSION) ?> - <?= e(APP_FULL_NAME) ?></p>
                <p>Dibuat dengan <span class="text-red-500">&hearts;</span> untuk pengurus OSIS</p>
            </div>
        </footer>
    </div>
</div>

<!-- Toast Notifications -->
<?php if (!empty($flashMessages['success'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            <?php foreach ($flashMessages['success'] as $msg): ?>
                window.dosisToast('success', '<?= e($msg, ENT_QUOTES) ?>');
            <?php endforeach; ?>
        });
    </script>
<?php endif; ?>
<?php if (!empty($flashMessages['error'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            <?php foreach ($flashMessages['error'] as $msg): ?>
                window.dosisToast('error', '<?= e($msg, ENT_QUOTES) ?>');
            <?php endforeach; ?>
        });
    </script>
<?php endif; ?>
<?php if (!empty($flashMessages['info'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            <?php foreach ($flashMessages['info'] as $msg): ?>
                window.dosisToast('info', '<?= e($msg, ENT_QUOTES) ?>');
            <?php endforeach; ?>
        });
    </script>
<?php endif; ?>

<script src="<?= asset('js/app.js') ?>"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>
