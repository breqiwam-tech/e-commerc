<?php
session_start();
include "../config/database.php";

/* =====================
   PROTEKSI ADMIN - LOGIKA SAMA
===================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get admin info
$username = $_SESSION['username'] ?? 'Administrator';
$role = $_SESSION['role'] ?? 'admin';

/* =====================
   DELETE PRODUK - LOGIKA SAMA
===================== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    
    // Set success message
    $_SESSION['message'] = [
        'type' => 'success',
        'text' => '✅ Produk berhasil dihapus!'
    ];
    
    header("Location: products.php");
    exit;
}

/* =====================
   SEARCH & FILTER FUNCTIONALITY
===================== */
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? 'all';
$sort_by = $_GET['sort'] ?? 'newest';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";

// Search filter
if (!empty($search)) {
    $search_term = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (name LIKE '%$search_term%' OR description LIKE '%$search_term%')";
}

// Category filter
if ($category_filter !== 'all') {
    $category_filter = mysqli_real_escape_string($conn, $category_filter);
    $sql .= " AND category = '$category_filter'";
}

// Sorting
switch ($sort_by) {
    case 'price_low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'stock_low':
        $sql .= " ORDER BY stock ASC";
        break;
    case 'stock_high':
        $sql .= " ORDER BY stock DESC";
        break;
    case 'oldest':
        $sql .= " ORDER BY created_at ASC";
        break;
    default: // newest
        $sql .= " ORDER BY created_at DESC";
        break;
}

$result = mysqli_query($conn, $sql);
$total_products = mysqli_num_rows($result);

// Get categories for filter dropdown
$categories_result = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
$categories = [];
while ($cat = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $cat['category'];
}

// Get statistics
$stats_result = mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(price * stock) as total_value,
    AVG(price) as avg_price,
    SUM(stock) as total_stock
    FROM products");
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk | DIY Store Admin</title>
    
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
                            dark: '#1e293b',
                            success: '#10b981',
                            warning: '#f59e0b',
                            danger: '#ef4444'
                        }
                    },
                    animation: {
                        'slide-up': 'slide-up 0.3s ease-out',
                        'fade-in': 'fade-in 0.5s ease-out',
                        'pulse-slow': 'pulse 2s ease-in-out infinite'
                    },
                    keyframes: {
                        'slide-up': {
                            '0%': { transform: 'translateY(10px)', opacity: 0 },
                            '100%': { transform: 'translateY(0)', opacity: 1 }
                        },
                        'fade-in': {
                            '0%': { opacity: 0 },
                            '100%': { opacity: 1 }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .product-row:hover {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.05) 0%, rgba(59, 130, 246, 0.02) 100%);
        }
        
        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex animate-fade-in">
    
    <!-- SIDEBAR NAVIGATION -->
    <aside class="sidebar w-64 text-white flex-shrink-0 hidden lg:flex lg:flex-col">
        
        <!-- BRAND HEADER -->
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-diy-primary to-diy-secondary
                            flex items-center justify-center text-white text-xl font-bold shadow-lg">
                    <i class="fas fa-tools"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold">DIY Store</h1>
                    <p class="text-xs text-gray-400">Admin Panel</p>
                </div>
            </div>
        </div>
        
        <!-- USER PROFILE -->
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500
                                flex items-center justify-center text-white">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div class="absolute bottom-0 right-0 w-3 h-3 rounded-full 
                                bg-green-500 border-2 border-diy-dark"></div>
                </div>
                <div>
                    <h3 class="font-bold text-sm"><?php echo htmlspecialchars($username); ?></h3>
                    <p class="text-xs text-gray-400 capitalize"><?php echo htmlspecialchars($role); ?></p>
                </div>
            </div>
        </div>
        
        <!-- NAVIGATION MENU -->
        <nav class="flex-1 p-4">
            <ul class="space-y-1">
                <li>
                    <a href="dashboard.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-chart-line w-5 text-center text-gray-400"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="products.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg bg-white/10">
                        <i class="fas fa-boxes w-5 text-center text-white"></i>
                        <span class="font-medium">Manajemen Produk</span>
                        <span class="ml-auto bg-diy-primary text-xs px-2 py-1 rounded-full">
                            <?php echo $total_products; ?>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="orders.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-shopping-cart w-5 text-center text-gray-400"></i>
                        <span>Pesanan</span>
                        <span class="ml-auto bg-yellow-500 text-xs px-2 py-1 rounded-full">12</span>
                    </a>
                </li>
                <li>
                    <a href="categories.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-tags w-5 text-center text-gray-400"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="customers.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-users w-5 text-center text-gray-400"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="reports.php" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-chart-bar w-5 text-center text-gray-400"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
            
            <!-- SETTINGS -->
            <div class="mt-8 pt-6 border-t border-white/10">
                <ul class="space-y-1">
                    <li>
                        <a href="settings.php" 
                           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/5 transition-colors">
                            <i class="fas fa-cog w-5 text-center text-gray-400"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        
        <!-- LOGOUT BUTTON -->
        <div class="p-6 border-t border-white/10">
            <a href="login.php?logout=true"
               class="flex items-center justify-center gap-3 px-4 py-3 rounded-xl
                      bg-gradient-to-r from-red-500 to-pink-600 text-white text-sm
                      hover:shadow-lg hover:shadow-red-500/30 transition-all">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- MOBILE SIDEBAR TOGGLE -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="sidebarToggle"
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-diy-primary to-diy-secondary
                       text-white flex items-center justify-center shadow-lg">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-0">
        <div class="p-4 lg:p-8 max-w-[1600px] mx-auto">
            
            <!-- HEADER -->
            <div class="mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            <span class="text-gradient">Manajemen Produk</span>
                        </h1>
                        <p class="text-gray-600 mt-1">
                            Kelola semua produk DIY Store Anda
                        </p>
                    </div>
                    
                    <!-- ADD PRODUCT BUTTON -->
                    <a href="add_product.php"
                       class="inline-flex items-center gap-3 px-6 py-3 rounded-xl
                              bg-gradient-to-r from-diy-success to-emerald-600 text-white
                              font-semibold hover:shadow-lg hover:shadow-green-500/30
                              hover:scale-[1.02] transition-all hover-lift">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Produk Baru</span>
                    </a>
                </div>
                
                <!-- SUCCESS/ERROR MESSAGE -->
                <?php if (isset($_SESSION['message'])): ?>
                <div class="mb-6 p-4 rounded-xl border border-<?php echo $_SESSION['message']['type'] === 'success' ? 'green' : 'red'; ?>-200 
                            bg-<?php echo $_SESSION['message']['type'] === 'success' ? 'green' : 'red'; ?>-50 
                            animate-slide-up flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-<?php echo $_SESSION['message']['type'] === 'success' ? 'check-circle text-green-600' : 'exclamation-triangle text-red-600'; ?> text-lg"></i>
                        <p class="font-medium text-<?php echo $_SESSION['message']['type'] === 'success' ? 'green' : 'red'; ?>-800">
                            <?php echo $_SESSION['message']['text']; ?>
                        </p>
                    </div>
                    <button onclick="this.parentElement.remove()" 
                            class="text-<?php echo $_SESSION['message']['type'] === 'success' ? 'green' : 'red'; ?>-500 hover:text-<?php echo $_SESSION['message']['type'] === 'success' ? 'green' : 'red'; ?>-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php 
                    unset($_SESSION['message']);
                endif; ?>
                
                <!-- STATISTICS CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="glass-card p-5 rounded-2xl hover-lift">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-boxes text-2xl text-blue-600"></i>
                            </div>
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                                <?php echo $total_products; ?> items
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">
                            <?php echo $stats['total'] ?? 0; ?>
                        </h3>
                        <p class="text-gray-600 text-sm">Total Produk</p>
                    </div>
                    
                    <div class="glass-card p-5 rounded-2xl hover-lift">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                                <i class="fas fa-box text-2xl text-green-600"></i>
                            </div>
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-green-100 text-green-700">
                                <?php echo $stats['total_stock'] ?? 0; ?> units
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">
                            <?php echo number_format($stats['total_stock'] ?? 0); ?>
                        </h3>
                        <p class="text-gray-600 text-sm">Total Stok</p>
                    </div>
                    
                    <div class="glass-card p-5 rounded-2xl hover-lift">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-2xl text-purple-600"></i>
                            </div>
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-purple-100 text-purple-700">
                                Average
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">
                            Rp <?php echo number_format($stats['avg_price'] ?? 0); ?>
                        </h3>
                        <p class="text-gray-600 text-sm">Rata-rata Harga</p>
                    </div>
                    
                    <div class="glass-card p-5 rounded-2xl hover-lift">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                                <i class="fas fa-database text-2xl text-amber-600"></i>
                            </div>
                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-amber-100 text-amber-700">
                                Value
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">
                            Rp <?php echo number_format($stats['total_value'] ?? 0); ?>
                        </h3>
                        <p class="text-gray-600 text-sm">Total Nilai Inventori</p>
                    </div>
                </div>
            </div>
            
            <!-- SEARCH & FILTER BAR -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <form method="GET" class="flex flex-col lg:flex-row gap-4">
                    <!-- SEARCH INPUT -->
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="<?php echo htmlspecialchars($search); ?>"
                                   placeholder="Cari produk berdasarkan nama atau deskripsi..."
                                   class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 
                                          focus:border-diy-primary focus:ring-2 focus:ring-blue-100
                                          transition-all outline-none">
                        </div>
                    </div>
                    
                    <!-- FILTERS -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <!-- CATEGORY FILTER -->
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400"></i>
                            </div>
                            <select name="category" 
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 
                                           focus:border-diy-primary focus:ring-2 focus:ring-blue-100
                                           appearance-none outline-none cursor-pointer bg-white">
                                <option value="all" <?php echo $category_filter === 'all' ? 'selected' : ''; ?>>Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>"
                                            <?php echo $category_filter === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- SORT FILTER -->
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-sort-amount-down text-gray-400"></i>
                            </div>
                            <select name="sort" 
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 
                                           focus:border-diy-primary focus:ring-2 focus:ring-blue-100
                                           appearance-none outline-none cursor-pointer bg-white">
                                <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>Terbaru</option>
                                <option value="oldest" <?php echo $sort_by === 'oldest' ? 'selected' : ''; ?>>Terlama</option>
                                <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>Harga: Rendah ke Tinggi</option>
                                <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>Harga: Tinggi ke Rendah</option>
                                <option value="stock_low" <?php echo $sort_by === 'stock_low' ? 'selected' : ''; ?>>Stok: Sedikit ke Banyak</option>
                                <option value="stock_high" <?php echo $sort_by === 'stock_high' ? 'selected' : ''; ?>>Stok: Banyak ke Sedikit</option>
                            </select>
                        </div>
                        
                        <!-- ACTION BUTTONS -->
                        <div class="flex gap-2">
                            <button type="submit"
                                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-diy-primary to-diy-secondary
                                           text-white font-medium hover:shadow-lg transition-all
                                           flex items-center gap-2 whitespace-nowrap">
                                <i class="fas fa-filter"></i>
                                Terapkan
                            </button>
                            
                            <a href="products.php"
                               class="px-6 py-3 rounded-xl border-2 border-gray-300 text-gray-700
                                      font-medium hover:border-diy-primary hover:text-diy-primary
                                      transition-all flex items-center gap-2 whitespace-nowrap">
                                <i class="fas fa-redo"></i>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- PRODUCTS TABLE -->
            <div class="glass-card rounded-2xl overflow-hidden">
                <!-- TABLE HEADER -->
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Daftar Produk <span class="text-gray-500">(<?php echo $total_products; ?>)</span>
                        </h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500">Items per page:</span>
                        <select class="text-sm border rounded-lg px-2 py-1">
                            <option>10</option>
                            <option selected>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                    </div>
                </div>
                
                <!-- TABLE -->
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-image text-gray-400"></i>
                                        <span>Produk</span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-tag text-gray-400"></i>
                                        <span>Kategori</span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-money-bill text-gray-400"></i>
                                        <span>Harga</span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-box text-gray-400"></i>
                                        <span>Stok</span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-calendar text-gray-400"></i>
                                        <span>Dibuat</span>
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-cog text-gray-400"></i>
                                        <span>Aksi</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if ($total_products > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): 
                                    $stock_status = $row['stock'] > 10 ? 'success' : ($row['stock'] > 0 ? 'warning' : 'danger');
                                    $stock_color = [
                                        'success' => 'bg-green-100 text-green-800',
                                        'warning' => 'bg-yellow-100 text-yellow-800',
                                        'danger' => 'bg-red-100 text-red-800'
                                    ][$stock_status];
                                ?>
                                <tr class="product-row hover-lift">
                                    <!-- PRODUCT INFO -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                                <img src="<?php echo htmlspecialchars($row['image_url'] ?: 'https://via.placeholder.com/100'); ?>" 
                                                     alt="<?php echo htmlspecialchars($row['name']); ?>"
                                                     class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($row['name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500 line-clamp-1 max-w-xs">
                                                    <?php echo htmlspecialchars($row['description']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- CATEGORY -->
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <?php echo htmlspecialchars($row['category']); ?>
                                        </span>
                                    </td>
                                    
                                    <!-- PRICE -->
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">
                                            Rp <?php echo number_format($row['price']); ?>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            per unit
                                        </div>
                                    </td>
                                    
                                    <!-- STOCK -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $stock_color; ?>">
                                                <?php echo $row['stock']; ?> unit
                                            </span>
                                            <div class="w-24 bg-gray-200 rounded-full h-1.5">
                                                <div class="bg-<?php echo $stock_status === 'success' ? 'green' : ($stock_status === 'warning' ? 'yellow' : 'red'); ?>-500 h-1.5 rounded-full" 
                                                     style="width: <?php echo min(100, ($row['stock'] / 100) * 100); ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- CREATED DATE -->
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                    </td>
                                    
                                    <!-- ACTIONS -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <!-- VIEW BUTTON -->
                                            <a href="../detail.php?id=<?php echo $row['id']; ?>" 
                                               target="_blank"
                                               class="w-8 h-8 rounded-lg border border-gray-300 
                                                      flex items-center justify-center text-gray-600
                                                      hover:bg-gray-100 hover:text-blue-600 transition-colors"
                                               title="Lihat di toko">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>
                                            
                                            <!-- EDIT BUTTON -->
                                            <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                                               class="w-8 h-8 rounded-lg bg-blue-100 
                                                      flex items-center justify-center text-blue-600
                                                      hover:bg-blue-200 transition-colors"
                                               title="Edit produk">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            
                                            <!-- DELETE BUTTON -->
                                            <a href="products.php?delete=<?php echo $row['id']; ?>"
                                               onclick="return confirmDelete('<?php echo htmlspecialchars(addslashes($row['name'])); ?>')"
                                               class="w-8 h-8 rounded-lg bg-red-100 
                                                      flex items-center justify-center text-red-600
                                                      hover:bg-red-200 transition-colors"
                                               title="Hapus produk">
                                                <i class="fas fa-trash text-xs"></i>
                                            </a>
                                            
                                            <!-- QUICK ACTIONS DROPDOWN -->
                                            <div class="relative">
                                                <button class="w-8 h-8 rounded-lg border border-gray-300 
                                                               flex items-center justify-center text-gray-600
                                                               hover:bg-gray-100 transition-colors"
                                                        onclick="toggleDropdown(this)">
                                                    <i class="fas fa-ellipsis-h text-xs"></i>
                                                </button>
                                                <div class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border 
                                                           hidden z-10 overflow-hidden">
                                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-copy mr-2"></i> Duplicate
                                                    </a>
                                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-archive mr-2"></i> Archive
                                                    </a>
                                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="fas fa-chart-line mr-2"></i> View Stats
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <!-- NO RESULTS -->
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                                <i class="fas fa-box-open text-3xl text-gray-400"></i>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                                Tidak ada produk ditemukan
                                            </h3>
                                            <p class="text-gray-600 mb-6 max-w-md">
                                                <?php if (!empty($search) || $category_filter !== 'all'): ?>
                                                    Coba ubah filter pencarian atau <a href="products.php" class="text-diy-primary font-medium">reset filter</a>
                                                <?php else: ?>
                                                    Belum ada produk. <a href="add_product.php" class="text-diy-primary font-medium">Tambah produk pertama</a>
                                                <?php endif; ?>
                                            </p>
                                            <a href="add_product.php"
                                               class="px-6 py-3 rounded-xl bg-gradient-to-r from-diy-primary to-diy-secondary
                                                      text-white font-medium hover:shadow-lg transition-all">
                                                <i class="fas fa-plus mr-2"></i>
                                                Tambah Produk Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- PAGINATION -->
                <?php if ($total_products > 0): ?>
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">1</span> sampai 
                        <span class="font-medium"><?php echo min(25, $total_products); ?></span> dari 
                        <span class="font-medium"><?php echo $total_products; ?></span> produk
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center
                                      hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="w-10 h-10 rounded-lg bg-diy-primary text-white flex items-center justify-center">
                            1
                        </button>
                        <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center
                                      hover:bg-gray-100">
                            2
                        </button>
                        <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center
                                      hover:bg-gray-100">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center
                                      hover:bg-gray-100">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- FOOTER -->
            <div class="mt-8 text-center text-gray-600 text-sm">
                <p>
                    &copy; <?php echo date('Y'); ?> DIY Store Admin • 
                    Total produk: <span class="font-medium text-diy-primary"><?php echo $total_products; ?></span> • 
                    Update terakhir: <?php echo date('H:i:s'); ?>
                </p>
            </div>
        </div>
    </main>
</body>

<!-- JAVASCRIPT -->
<script>
    // Confirm delete with product name
    function confirmDelete(productName) {
        return confirm(`Apakah Anda yakin ingin menghapus produk:\n"${productName}"?\n\nTindakan ini tidak dapat dibatalkan!`);
    }
    
    //