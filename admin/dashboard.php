<?php
session_start();
// LOGIKA SESSION TIDAK BERUBAH
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Session variables tetap sama
$username = $_SESSION['username'] ?? 'Administrator';
$role = $_SESSION['role'] ?? 'admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DIY Store</title>
    
    <!-- Tailwind dengan config DIY Store -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        diy: {
                            primary: '#3b82f6',
                            secondary: '#8b5cf6',
                            accent: '#f59e0b',
                            dark: '#1e293b'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen p-4 md:p-8">
    
    <!-- MAIN CONTAINER -->
    <div class="max-w-7xl mx-auto">
        
        <!-- HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-diy-primary to-diy-secondary
                                flex items-center justify-center text-white">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">DIY Store</h1>
                        <p class="text-sm text-gray-600">Admin Dashboard</p>
                    </div>
                </div>
            </div>
            
            <!-- USER INFO -->
            <div class="flex items-center gap-4">
                <div class="hidden md:flex items-center gap-2 px-4 py-2 glass-card rounded-xl">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500
                                flex items-center justify-center text-white">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($username); ?></p>
                        <p class="text-xs text-gray-500"><?php echo htmlspecialchars($role); ?></p>
                    </div>
                </div>
                
                <a href="login.php?logout=true"
                   class="px-4 py-2 rounded-xl bg-gradient-to-r from-red-500 to-pink-600
                          text-white text-sm font-medium hover:shadow-lg transition-all
                          flex items-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 mb-8">
            <div class="flex items-start md:items-center gap-4">
                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-green-100 to-emerald-100
                    flex items-center justify-center">
            <img src="../images/logo.png" alt="Logo Web"
                class="w-20 h-20 object-contain">
        </div>

                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        Selamat datang, <span class="text-gradient"><?php echo htmlspecialchars($username); ?></span>!
                    </h2>
                    <p class="text-gray-600">
                        Anda login sebagai <span class="font-semibold text-diy-primary"><?php echo htmlspecialchars($role); ?></span> 
                        pada <?php echo date('d M Y H:i'); ?>
                    </p>
                </div>
                <a href="products.php"
                   class="px-6 py-3 rounded-xl bg-gradient-to-r from-diy-primary to-diy-secondary
                          text-white font-medium hover:shadow-lg transition-all
                          flex items-center gap-2 whitespace-nowrap">
                    <i class="fas fa-rocket"></i>
                    Mulai Kelola
                </a>
            </div>
        </div>
        
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-bolt text-diy-accent"></i>
            Quick Actions
        </h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <a href="products.php"
               class="glass-card rounded-2xl p-6 hover:shadow-xl transition-all 
                      group border-2 border-transparent hover:border-diy-primary">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400
                                flex items-center justify-center text-white text-xl
                                group-hover:scale-110 transition-transform">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Kelola Produk</h3>
                        <p class="text-sm text-gray-600">Tambah, edit, hapus produk</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">156 produk aktif</span>
                    <span class="text-diy-primary font-medium flex items-center gap-1">
                        Akses
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </div>
            </a>
            
            <a href="orders.php"
               class="glass-card rounded-2xl p-6 hover:shadow-xl transition-all 
                      group border-2 border-transparent hover:border-diy-primary">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-emerald-400
                                flex items-center justify-center text-white text-xl
                                group-hover:scale-110 transition-transform">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Kelola Pesanan</h3>
                        <p class="text-sm text-gray-600">Proses pesanan pelanggan</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">12 pesanan baru</span>
                    <span class="text-diy-primary font-medium flex items-center gap-1">
                        Lihat
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </div>
            </a>
            
            <a href="reports.php"
               class="glass-card rounded-2xl p-6 hover:shadow-xl transition-all 
                      group border-2 border-transparent hover:border-diy-primary">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500
                                flex items-center justify-center text-white text-xl
                                group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Laporan & Analitik</h3>
                        <p class="text-sm text-gray-600">Analisis penjualan toko</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Bulanan & harian</span>
                    <span class="text-diy-primary font-medium flex items-center gap-1">
                        Analisis
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </div>
            </a>
        </div>
        
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-bar text-diy-primary"></i>
            Statistik Cepat
        </h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="glass-card rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-gray-900 mb-1">156</div>
                <p class="text-sm text-gray-600">Total Produk</p>
            </div>
            <div class="glass-card rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-gray-900 mb-1">89</div>
                <p class="text-sm text-gray-600">Pesanan</p>
            </div>
            <div class="glass-card rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-gray-900 mb-1">Rp 42.5jt</div>
                <p class="text-sm text-gray-600">Revenue</p>
            </div>
            <div class="glass-card rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-gray-900 mb-1">324</div>
                <p class="text-sm text-gray-600">Pelanggan</p>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Navigasi Utama</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="products.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-box text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Kelola Produk</h3>
                            <p class="text-sm text-gray-600">Lihat semua produk</p>
                        </div>
                    </div>
                </a>
                
                <a href="orders.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Pesanan</h3>
                            <p class="text-sm text-gray-600">Kelola pesanan</p>
                        </div>
                    </div>
                </a>
                
                <a href="categories.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                            <i class="fas fa-tags text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Kategori</h3>
                            <p class="text-sm text-gray-600">Kelola kategori</p>
                        </div>
                    </div>
                </a>
                
                <a href="users.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-users text-amber-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Pengguna</h3>
                            <p class="text-sm text-gray-600">Kelola user admin</p>
                        </div>
                    </div>
                </a>
                
                <a href="settings.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-cog text-gray-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Pengaturan</h3>
                            <p class="text-sm text-gray-600">Konfigurasi sistem</p>
                        </div>
                    </div>
                </a>
                
                <a href="reports.php"
                   class="p-4 rounded-xl border-2 border-gray-200 hover:border-diy-primary
                          hover:bg-blue-50 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-pink-100 flex items-center justify-center">
                            <i class="fas fa-chart-pie text-pink-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">Laporan</h3>
                            <p class="text-sm text-gray-600">Analisis data</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="mt-8 text-center text-gray-600 text-sm">
            <p>
                &copy; <?php echo date('Y'); ?> DIY Store Admin Panel • 
                Login sebagai: <span class="font-medium text-diy-primary"><?php echo htmlspecialchars($username); ?></span>
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Terakhir diakses: <?php echo date('H:i:s'); ?>
            </p>
        </div>
    </div>

    <!-- JAVASCRIPT FOR INTERACTIONS -->
    <script>
        // Simple interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.glass-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Auto-refresh timestamp every minute
            function updateTime() {
                const timeElement = document.querySelector('.last-access');
                if (timeElement) {
                    const now = new Date();
                    const timeString = now.toLocaleTimeString('id-ID');
                    timeElement.textContent = timeString;
                }
            }
            
            setInterval(updateTime, 60000);
        });
    </script>
</body>
</html>