<?php
session_start();
include 'koneksi.php';

// Jika admin sudah login, langsung lempar ke halaman dashboard admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';

// Proses penanganan Form Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Query untuk memeriksa user admin
        $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' LIMIT 1");
        
        if ($query && mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);
            
            // Verifikasi password (menggunakan password_verify)
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username']  = $user['username'];
                $_SESSION['admin_name']      = $user['name'] ?? 'Admin';
                
                header('Location: admin.php');
                exit;
            } else {
                $error = 'Password yang Anda masukkan salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
    } else {
        $error = 'Harap isi username dan password.';
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Wanter Solutions</title>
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
            /* Subtle Grid Background & Radial Gradient khas landing page */
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(2, 132, 199, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(2, 132, 199, 0.08) 0px, transparent 50%),
                linear-gradient(to right, rgba(226, 232, 240, 0.5) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(226, 232, 240, 0.5) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px;
            position: relative;
            overflow: hidden;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .shadow-glow {
            box-shadow: 0 20px 40px -15px rgba(2, 132, 199, 0.15);
        }

        /* Canvas untuk animasi watermark meteor */
        #wmCanvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4">

    <!-- Canvas Background Watermark Meteor -->
    <canvas id="wmCanvas"></canvas>

    <!-- Container Card Login (Clean & Fresh Light Theme) -->
    <div class="w-full max-w-md bg-white/90 backdrop-blur-md border border-slate-200/80 p-8 sm:p-10 rounded-3xl shadow-glow relative z-10 overflow-hidden">
        
        <!-- Ambient Blur Accents -->
        <div class="absolute -top-16 -right-16 w-36 h-36 bg-sky-200/50 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-36 h-36 bg-sky-100/60 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Header Brand dengan Logo -->
        <div class="text-center mb-8 relative">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/80 p-2 shadow-md border border-slate-100 mb-4">
                <!-- Ubah 'assets/img/logo.png' sesuai jalur file logo Anda -->
                <img src="img/logo3.png" alt="Wanter Solutions Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                Wanter<span class="text-wire">Solutions</span>
            </h1>
            <p class="text-xs font-mono font-medium text-slate-500 mt-1 uppercase tracking-wider">Admin Portal Access</p>
        </div>

        <!-- Alert Error jika Login Gagal -->
        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-medium flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="" method="POST" class="space-y-5 relative">
            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-2">Username</label>
                <div class="relative">
                    <input type="text" id="username" name="username" required autocomplete="off"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all font-medium"
                        placeholder="Masukkan username admin">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-2">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-wire focus:bg-white focus:ring-4 focus:ring-wire/10 transition-all"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                class="w-full py-3.5 px-4 bg-wire hover:bg-sky-600 text-white font-semibold rounded-2xl text-sm shadow-md shadow-wire/20 hover:shadow-lg hover:shadow-wire/30 active:scale-[0.99] transition-all duration-200 mt-2">
                Masuk ke Dashboard
            </button>
        </form>

        <!-- Link Kembali -->
        <div class="mt-8 pt-6 border-t border-slate-100 text-center relative">
            <a href="index.php" class="text-xs font-semibold text-slate-500 hover:text-wire transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Landing Page
            </a>
        </div>
    </div>

    <!-- Script Animasi Meteor Watermark (Smooth) -->
    <script>
        const canvas = document.getElementById('wmCanvas');
        const ctx = canvas.getContext('2d');

        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        // Konfigurasi Watermark Meteor
        const particleCount = 25; // Jumlah elemen watermark
        const particles = [];

        class WatermarkMeteor {
            constructor() {
                this.reset();
            }

            reset() {
                this.x = Math.random() * width + 200; // Posisi x acak
                this.y = Math.random() * -height;    // Posisi y acak di atas layar
                this.speed = 0.8 + Math.random() * 1.4; // Kecepatan gerak smooth
                this.size = 11 + Math.random() * 9;    // Ukuran font
                this.opacity = 0.06 + Math.random() * 0.12; // Transparansi lembut
                this.length = 35 + Math.random() * 50; // Panjang ekor meteor
            }

            update() {
                this.x -= this.speed * 1.5; // Meluncur miring ke kiri
                this.y += this.speed * 2;   // Meluncur ke bawah

                if (this.y > height + 50 || this.x < -100) {
                    this.reset();
                }
            }

            draw() {
                ctx.save();
                ctx.translate(this.x, this.y);
                ctx.rotate(-Math.PI / 4); // Rotasi miring 45 derajat

                // Gradient Ekor Meteor
                const gradient = ctx.createLinearGradient(0, 0, 0, -this.length);
                gradient.addColorStop(0, `rgba(2, 132, 199, ${this.opacity})`);
                gradient.addColorStop(1, 'rgba(2, 132, 199, 0)');

                ctx.fillStyle = gradient;
                ctx.fillRect(-1, -this.length, 2, this.length);

                // Teks Watermark "WANTER"
                ctx.font = `600 ${this.size}px "JetBrains Mono", monospace`;
                ctx.fillStyle = `rgba(2, 132, 199, ${this.opacity + 0.05})`; // Menggunakan warna biru wire
                ctx.fillText('WANTER', 0, 0);

                ctx.restore();
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new WatermarkMeteor());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);

            particles.forEach(p => {
                p.update();
                p.draw();
            });

            requestAnimationFrame(animate);
        }

        animate();
    </script>
</body>
</html>