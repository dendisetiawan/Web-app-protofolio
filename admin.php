<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman Admin: Jika belum login, redirect ke login.php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
$msg_success = '';
$msg_error = '';

// Proses Tambah User Admin Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_user') {
    $new_name     = mysqli_real_escape_string($conn, trim($_POST['new_name']));
    $new_username = mysqli_real_escape_string($conn, trim($_POST['new_username']));
    $new_password = $_POST['new_password'];

    if (!empty($new_username) && !empty($new_password)) {
        // Cek apakah username sudah dipakai
        $check_query = mysqli_query($conn, "SELECT id FROM users WHERE username = '$new_username' LIMIT 1");
        if ($check_query && mysqli_num_rows($check_query) > 0) {
            $msg_error = "Username '$new_username' sudah digunakan!";
        } else {
            // Hash password untuk keamanan
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            
            $insert_query = "INSERT INTO users (name, username, password) VALUES ('$new_name', '$new_username', '$hashed_password')";
            if (mysqli_query($conn, $insert_query)) {
                $msg_success = "Admin baru '$new_username' berhasil ditambahkan!";
            } else {
                $msg_error = "Gagal menambah admin: " . mysqli_error($conn);
            }
        }
    } else {
        $msg_error = "Username dan Password wajib diisi!";
    }
}

// Ambil Data Semua Admin dari Database
$users_result = mysqli_query($conn, "SELECT id, name, username, created_at FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WanterSolutions</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        wire: '#0284c7',
                        ink: '#0f172a',
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            600: '#475569',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(2, 132, 199, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(2, 132, 199, 0.03) 0px, transparent 50%),
                linear-gradient(to right, rgba(226, 232, 240, 0.5) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(226, 232, 240, 0.5) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="h-full flex text-slate-800 antialiased">

    <!-- Sidebar (Light Theme & Fresh) -->
    <aside class="w-64 bg-white/80 backdrop-blur-md flex flex-col justify-between p-6 border-r border-slate-200/80 shrink-0">
        <div>
            <!-- Logo Brand -->
            <div class="flex items-center gap-3 mb-10">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-600 to-wire flex items-center justify-center font-extrabold text-white shadow-md shadow-wire/25">
                    W
                </div>
                <span class="font-extrabold text-lg tracking-tight text-slate-900">Wanter<span class="text-wire">Solutions</span></span>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-1.5">
                <a href="#hero" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Hero Section
                </a>
                <a href="#fitur" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    Kelola Layanan
                </a>
                <a href="#users" class="flex items-center gap-3 px-4 py-3 bg-sky-50 text-wire rounded-2xl font-semibold text-sm transition-all border border-sky-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Akses Admin / User
                </a>
                
                <!-- MENU INVOICE 1 -->
                <a href="invoice.php" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Kelola Invoice
                </a>
<a href="admin-mou.php" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    MOU 
            </a>
                <!-- MENU INVOICE 2 (DITAMBAHKAN) -->
                <a href="invoice2.php" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Kelola Invoice 2
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer & Actions -->
        <div class="pt-6 border-t border-slate-100 space-y-3">
            <a href="index.php" target="_blank" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-slate-600 hover:text-wire transition-colors rounded-xl hover:bg-slate-100/50">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Website
                </span>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded-md font-mono">Live</span>
            </a>

            <!-- Tombol Logout -->
            <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');" 
               class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar (Logout)
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto">
        <!-- Top Navigation Header -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-8 py-4 sticky top-0 z-10 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Manajemen Konten</h1>
                <p class="text-xs text-slate-500 mt-0.5">Ubah teks, kelola layanan, dan atur akses pengguna</p>
            </div>

            <!-- Profile Info & Main Action Button -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-slate-100/80 rounded-2xl border border-slate-200/50">
                    <div class="w-7 h-7 rounded-xl bg-wire text-white flex items-center justify-center font-bold text-xs">
                        <?php echo strtoupper(substr($admin_name, 0, 1)); ?>
                    </div>
                    <div class="text-left pr-1">
                        <p class="text-xs font-bold text-slate-800 leading-tight"><?php echo htmlspecialchars($admin_name); ?></p>
                        <p class="text-[10px] font-mono text-slate-500 leading-none">Administrator</p>
                    </div>
                </div>

                <button class="bg-wire hover:bg-sky-600 text-white px-5 py-2.5 rounded-2xl text-xs font-semibold shadow-md shadow-wire/20 hover:shadow-lg hover:shadow-wire/30 active:scale-95 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </header>

        <!-- Notification Alert -->
        <div class="p-8 max-w-5xl pb-0 space-y-4">
            <?php if (!empty($msg_success)): ?>
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><?php echo htmlspecialchars($msg_success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($msg_error)): ?>
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-3">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><?php echo htmlspecialchars($msg_error); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Main Body Content -->
        <div class="p-8 max-w-5xl space-y-8">

            <!-- 1. Edit Hero Section -->
            <section id="hero" class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200/80 p-7 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-wire"></span>
                        Teks Hero Banner
                    </h2>
                    <span class="text-xs font-mono font-medium text-slate-400 bg-slate-100 px-3 py-1 rounded-full">Section 01</span>
                </div>

                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Badge Sub-Title</label>
                        <input type="text" value="IT CONSULTING & ENGINEERING PARTNER" 
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-mono text-slate-700 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">Judul Utama (Baris 1)</label>
                            <input type="text" value="Kami membangun sistem yang" 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium text-slate-900 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">Judul Sorotan (Warna Cyan/Blue)</label>
                            <input type="text" value="tidak pernah tidur." 
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold text-wire focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Deskripsi Paragraf</label>
                        <textarea rows="3" 
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm text-slate-700 leading-relaxed focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all">Wanter Solutions merancang, menguji, dan mengamankan fondasi digital perusahaan Anda — dari baris kode pertama hingga infrastruktur cloud yang berjalan 24/7.</textarea>
                    </div>
                </div>
            </section>

            <!-- 2. Kelola Daftar Fitur / Layanan -->
            <section id="fitur" class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200/80 p-7 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Fitur & Layanan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tambah, ubah, atau hapus item layanan utama</p>
                    </div>
                    <button class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-2xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Fitur
                    </button>
                </div>

                <!-- Table Fitur -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-mono text-slate-400 border-b border-slate-100 uppercase tracking-wider">
                                <th class="pb-3 font-semibold">Layanan</th>
                                <th class="pb-3 font-semibold">Kategori / Tech</th>
                                <th class="pb-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4">
                                    <div class="font-bold text-slate-900">IT Consulting & Engineering</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Perancangan arsitektur sistem skala besar</div>
                                </td>
                                <td class="py-4 font-mono text-xs">
                                    <span class="bg-sky-50 text-wire border border-sky-100 px-3 py-1 rounded-xl font-medium">Architecture</span>
                                </td>
                                <td class="py-4 text-right space-x-1">
                                    <button class="px-3 py-1.5 text-xs font-semibold text-wire bg-sky-50 hover:bg-sky-100 rounded-xl transition-colors">Edit</button>
                                    <button class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition-colors">Hapus</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4">
                                    <div class="font-bold text-slate-900">Cloud Infrastructure 24/7</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Deploy dan pemeliharaan server cloud otomatis</div>
                                </td>
                                <td class="py-4 font-mono text-xs">
                                    <span class="bg-sky-50 text-wire border border-sky-100 px-3 py-1 rounded-xl font-medium">DevOps</span>
                                </td>
                                <td class="py-4 text-right space-x-1">
                                    <button class="px-3 py-1.5 text-xs font-semibold text-wire bg-sky-50 hover:bg-sky-100 rounded-xl transition-colors">Edit</button>
                                    <button class="px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition-colors">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 3. KELOLA USER & AKSES ADMIN -->
            <section id="users" class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200/80 p-7 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between pb-4 border-b border-slate-100 gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-wire" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Manajemen User & Hak Akses
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tambah akun baru yang diperbolehkan mengelola website ini</p>
                    </div>

                    <button onclick="document.getElementById('modalAddUser').classList.remove('hidden')" 
                        class="bg-wire hover:bg-sky-600 text-white px-4 py-2.5 rounded-2xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm shadow-wire/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Tambah Admin Baru
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-mono text-slate-400 border-b border-slate-100 uppercase tracking-wider">
                                <th class="pb-3 font-semibold">Pengguna</th>
                                <th class="pb-3 font-semibold">Username</th>
                                <th class="pb-3 font-semibold">Akses</th>
                                <th class="pb-3 font-semibold text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if ($users_result && mysqli_num_rows($users_result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($users_result)): ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="py-3.5 flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-xl bg-sky-100 text-wire flex items-center justify-center font-bold text-xs shrink-0 border border-sky-200">
                                                <?php echo strtoupper(substr($row['name'] ?: $row['username'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900"><?php echo htmlspecialchars($row['name'] ?: 'Admin User'); ?></div>
                                                <div class="text-[10px] text-slate-400 font-mono">Dibuat: <?php echo date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 font-mono text-xs text-slate-600">
                                            @<?php echo htmlspecialchars($row['username']); ?>
                                        </td>
                                        <td class="py-3.5 text-xs">
                                            <span class="bg-slate-100 text-slate-700 border border-slate-200/80 px-2.5 py-1 rounded-lg font-medium">Administrator</span>
                                        </td>
                                        <td class="py-3.5 text-right">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-600 text-[11px] font-semibold rounded-full border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-xs text-slate-400">Belum ada user tersimpan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>

    <!-- Modal Form Tambah Admin Baru -->
    <div id="modalAddUser" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl border border-slate-100 relative">
            <button onclick="document.getElementById('modalAddUser').classList.add('hidden')" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="mb-6">
                <h3 class="text-lg font-extrabold text-slate-900">Tambah Admin Baru</h3>
                <p class="text-xs text-slate-500 mt-1">Buat kredensial login baru untuk anggota tim Anda</p>
            </div>

            <form action="" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="add_user">
                
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="new_name" placeholder="Contoh: Alex Pratama" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-900 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all font-medium">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Username Admin</label>
                    <input type="text" name="new_username" placeholder="alex_admin" required autocomplete="off"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-900 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all font-medium">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password Access</label>
                    <input type="password" name="new_password" placeholder="••••••••" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-900 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all">
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalAddUser').classList.add('hidden')" 
                        class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold rounded-2xl text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                        class="px-5 py-2.5 bg-wire hover:bg-sky-600 text-white font-semibold rounded-2xl text-xs shadow-md shadow-wire/20 transition-all">
                        Simpan & Beri Akses
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>