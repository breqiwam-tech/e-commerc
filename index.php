<?php
session_start();
ob_start();

include "config/database.php";

// ⚡ PRESERVED LOGIC - TIDAK ADA YANG DIUBAH ⚡
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params = array_fill(0, 3, $searchTerm);
}

if (!empty($category) && $category !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY created_at DESC";

if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

$categories_result = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
$categories = [];
while ($cat = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $cat['category'];
}
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIY Store | Build • Create • Inspire</title>

    <link rel="icon" type="image/png" href="assets/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        diy: {
                            primary: '#3b82f6',
                            secondary: '#8b5cf6',
                            accent: '#f59e0b',
                            dark: '#1e293b',
                            success: '#10b981',
                            danger: '#ef4444'
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                        'slide-up': 'slide-up 0.5s ease-out',
                        'bounce-subtle': 'bounce-subtle 0.5s ease-out',
                        'shimmer': 'shimmer 2s infinite',
                        'gradient-x': 'gradient-x 3s ease infinite'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-15px)' }
                        },
                        'slide-up': {
                            '0%': { transform: 'translateY(20px)', opacity: 0 },
                            '100%': { transform: 'translateY(0)', opacity: 1 }
                        },
                        'bounce-subtle': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-8px)' }
                        },
                        'shimmer': {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' }
                        },
                        'gradient-x': {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' }
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        h1, h2, h3, h4, .logo-text {
            font-family: 'Poppins', sans-serif;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        }
        
        .glass-dark {
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradient-x 3s ease infinite;
        }
        
        .shimmer-btn {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        
        .product-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .product-image-container {
            position: relative;
            overflow: hidden;
        }
        
        .product-image-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.7s;
        }
        
        .product-card:hover .product-image-container::after {
            left: 100%;
        }
        
        /* NOTIFICATION TOAST ENHANCED */
        .notification-toast {
            position: fixed;
            top: 100px;
            right: 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.4);
            z-index: 9999;
            max-width: 350px;
            transform: translateX(400px);
            opacity: 0;
            border-left: 5px solid #ffffff;
            display: flex;
            align-items: center;
            gap: 15px;
            backdrop-filter: blur(10px);
        }
        
        .notification-toast.show {
            animation: slide-up 0.5s ease-out forwards;
        }
        
        .notification-icon {
            font-size: 28px;
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: linear-gradient(180deg, #f1f5f9 0%, #e2e8f0 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #3b82f6 0%, #8b5cf6 100%);
            border-radius: 10px;
            border: 2px solid #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #2563eb 0%, #7c3aed 100%);
        }
        
        .gradient-border {
            position: relative;
            border-radius: 16px;
        }
        
        .gradient-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6, #f59e0b);
            border-radius: 18px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gradient-border:hover::before {
            opacity: 1;
        }
        
        .animated-bg {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient-x 15s ease infinite;
        }
        
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 min-h-screen font-inter">

<div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
    <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
    <div class="absolute top-1/3 right-1/4 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 2s"></div>
    <div class="absolute bottom-1/4 left-1/3 w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 4s"></div>
</div>

<div id="notificationToast" class="notification-toast">
    <div class="notification-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <div class="flex-1">
        <h4 class="font-bold text-lg">Success! 🎉</h4>
        <p class="text-sm opacity-90">Produk berhasil ditambahkan ke keranjang!</p>
        <p class="text-xs opacity-80 mt-1">Thank you for shopping!</p>
    </div>
    <button onclick="hideNotification()" 
            class="text-white/70 hover:text-white text-xl transition-colors">
        <i class="fas fa-times"></i>
    </button>
</div>

<header class="sticky top-0 z-40 glass-effect border-b border-gray-200/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <a href="/" class="flex items-center gap-3 group">
            <div class="relative">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-diy-primary to-diy-secondary 
                            flex items-center justify-center text-white font-bold text-xl
                            group-hover:rotate-12 transition-transform duration-500 shadow-lg
                            relative overflow-hidden">
                    <div class="absolute inset-0 shimmer-btn"></div>
                    <span class="relative z-10">DIY</span>
                </div>
                <div class="absolute -top-1 -right-1 w-5 h-5 bg-diy-accent rounded-full 
                            animate-bounce-subtle border-2 border-white shadow"></div>
            </div>
            <div class="text-left">
                <h1 class="text-2xl font-extrabold logo-text gradient-text">
                    DIY Store
                </h1>
                <p class="text-xs text-gray-600 -mt-1 font-medium flex items-center gap-1">
                    <span class="animate-pulse">⚡</span>
                    <span>Build • Create • Inspire</span>
                    <span class="animate-pulse">⚡</span>
                </p>
            </div>
        </a>
        
        <div class="w-full sm:w-auto flex-1 max-w-2xl">
            <form method="GET" action="" class="relative" id="searchForm">
                <div class="relative flex items-center gap-2">

                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-diy-primary"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="<?= htmlspecialchars($search) ?>"
                               placeholder="Cari produk DIY..." 
                               class="w-full pl-10 pr-4 py-3 rounded-2xl border-2 border-gray-300 
                                      focus:border-diy-primary focus:ring-4 focus:ring-blue-100
                                      transition-all duration-300 outline-none bg-white
                                      placeholder-gray-400 text-gray-800 shadow-sm
                                      hover:shadow-md focus:shadow-lg"
                               id="searchInput"
                               autocomplete="off">
                    </div>
                    
                    <div class="relative">
                        <select name="category" 
                                class="pl-4 pr-10 py-3 rounded-2xl border-2 border-gray-300 
                                       bg-white text-gray-800 focus:border-diy-primary 
                                       focus:ring-4 focus:ring-blue-100 appearance-none outline-none
                                       cursor-pointer transition-all duration-300 shadow-sm
                                       hover:shadow-md">
                            <option value="all" <?= $category === 'all' || $category === '' ? 'selected' : '' ?>>Semua Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" 
                                        <?= $category === $cat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-chevron-down text-diy-primary"></i>
                        </div>
                    </div>
                    

                    <button type="submit" 
                            class="px-6 py-3 rounded-2xl bg-gradient-to-r from-diy-primary to-diy-secondary
                                   text-white font-semibold hover:shadow-lg hover:shadow-blue-500/30
                                   hover:scale-105 active:scale-95 transition-all duration-300
                                   flex items-center gap-2 shadow-md relative overflow-hidden group">
                        <div class="absolute inset-0 shimmer-btn"></div>
                        <i class="fas fa-bolt group-hover:animate-bounce-subtle"></i>
                        <span class="relative z-10">Cari</span>
                    </button>
                </div>
            </form>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="relative">
                <a href="cart.php" class="relative group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-100 to-white
                                border border-gray-300 flex items-center justify-center
                                text-gray-700 hover:text-diy-primary hover:border-diy-primary
                                transition-all duration-300 shadow-sm hover:shadow-md">
                        <i class="fas fa-shopping-cart text-lg"></i>
                    </div>
                    <span id="cartCounter" class="absolute -top-2 -right-2 
                           bg-gradient-to-br from-diy-danger to-pink-500 text-white text-xs 
                           w-5 h-5 rounded-full flex items-center justify-center font-semibold
                           shadow animate-bounce-subtle">
                    </span>
                </a>
            </div>
            
            <a href="admin/login.php"
               class="px-5 py-2.5 rounded-xl border-2 border-diy-primary text-diy-primary 
                      font-semibold hover:bg-diy-primary hover:text-white
                      transition-all duration-300 flex items-center gap-2 whitespace-nowrap
                      shadow-sm hover:shadow-md gradient-border">
                <i class="fas fa-user-cog"></i>
                Admin
            </a>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 relative z-10">
    
    <div class="mb-10 text-center animate-slide-up">
        <?php if ($search !== ''): ?>
            <h1 class="text-4xl font-bold text-gray-900 mb-3 font-poppins">
                Hasil pencarian untuk 
                <span class="gradient-text">"<?= htmlspecialchars($search) ?>"</span>
            </h1>
            <p class="text-gray-600 font-inter">
                <span class="font-semibold text-diy-primary">
                    <?= mysqli_num_rows($result) ?>
                </span> produk ditemukan
                <?php if (!empty($category) && $category !== 'all'): ?>
                    dalam kategori <span class="font-semibold gradient-text"><?= htmlspecialchars($category) ?></span>
                <?php endif; ?>
            </p>
        <?php else: ?>
            <div class="mb-8">
                <h1 class="text-5xl font-bold text-gray-900 mb-4 font-poppins">
                    Jelajahi Dunia 
                    <span class="gradient-text relative">
                        DIY
                        <span class="absolute -bottom-2 left-0 w-full h-1 bg-gradient-to-r from-diy-primary to-diy-secondary rounded-full"></span>
                    </span>
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    Temukan inspirasi dan material untuk proyek kreatif Anda.
                </p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                <a href="?category=<?= urlencode($cat) ?>" 
                   class="px-4 py-2 rounded-full bg-white border border-gray-200
                          text-gray-700 hover:border-diy-primary hover:text-diy-primary
                          hover:shadow-md transition-all duration-300 text-sm font-medium
                          hover:scale-105">
                    <?= htmlspecialchars($cat) ?>
                </a>
                <?php endforeach; ?>
                <a href="?" 
                   class="px-4 py-2 rounded-full bg-gradient-to-r from-diy-primary to-diy-secondary
                          text-white hover:shadow-lg transition-all duration-300 text-sm font-medium
                          hover:scale-105">
                    Lihat Semua
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card bg-white rounded-3xl overflow-hidden
                        shadow-lg hover:shadow-2xl border border-gray-100
                        group relative animate-slide-up">
                
                <!-- CATEGORY BADGE -->
                <div class="product-badge">
                    <?= htmlspecialchars($row['category']) ?>
                </div>
                
                <!-- STOCK BADGE -->
                <?php if ($row['stock'] < 5 && $row['stock'] > 0): ?>
                <div class="absolute top-12 left-3 bg-amber-500 text-white px-3 py-1 
                            rounded-full text-xs font-semibold shadow">
                    Hampir Habis
                </div>
                <?php endif; ?>
                
                <!-- FAVORITE BUTTON -->
                <button class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full
                              bg-white/90 backdrop-blur flex items-center justify-center
                              shadow hover:shadow-md text-gray-500 hover:text-red-500
                              transition-all duration-300 hover:scale-110">
                    <i class="far fa-heart"></i>
                </button>
                
                <!-- PRODUCT IMAGE CONTAINER -->
                <div class="product-image-container h-64 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                    <img src="<?= htmlspecialchars($row['image_url'] ?: 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') ?>"
                         alt="<?= htmlspecialchars($row['name']) ?>"
                         class="w-full h-full object-cover group-hover:scale-110 
                                transition-transform duration-700">
                    
                    <!-- QUICK VIEW OVERLAY -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent
                                opacity-0 group-hover:opacity-100 transition-opacity duration-300
                                flex items-end justify-center p-6">
                        <a href="detail.php?id=<?= $row['id'] ?>"
                           class="px-6 py-3 rounded-xl bg-white text-gray-900
                                  font-semibold hover:scale-105 transition-transform
                                  hover:shadow-lg">
                            <i class="fas fa-eye mr-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
                
                <!-- PRODUCT INFO -->
                <div class="p-6">
                    <div class="mb-3">
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-diy-primary
                                  transition-colors duration-300 line-clamp-1 mb-2">
                            <?= htmlspecialchars($row['name']) ?>
                        </h3>
                        <p class="text-sm text-gray-500 line-clamp-2">
                            <?= htmlspecialchars($row['description']) ?>
                        </p>
                    </div>
                    
                    <!-- PRICE & RATING -->
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-2xl font-extrabold text-green-600">
                                Rp <?= number_format($row['price'], 0, ',', '.') ?>
                            </p>
                            <p class="text-xs text-gray-400">Termasuk PPN</p>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="flex text-amber-400">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= 4): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="fas fa-star-half-alt"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            <span class="text-sm text-gray-500 ml-2">4.5</span>
                        </div>
                    </div>
                    
                    <!-- STOCK INFO -->
                    <div class="mb-4">
                        <div class="flex justify-between text-sm text-gray-500 mb-1">
                            <span>Stok tersedia:</span>
                            <span class="font-semibold <?= $row['stock'] > 10 ? 'text-green-600' : ($row['stock'] > 0 ? 'text-amber-600' : 'text-red-600') ?>">
                                <?= $row['stock'] ?> unit
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" 
                                 style="width: <?= min(100, ($row['stock'] / 50) * 100) ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <a href="detail.php?id=<?= $row['id'] ?>"
                           class="flex-1 px-4 py-3 rounded-xl border-2 border-gray-300
                                  text-gray-700 font-medium hover:border-diy-primary
                                  hover:text-diy-primary hover:bg-blue-50
                                  transition-all duration-300 text-center
                                  flex items-center justify-center gap-2
                                  hover:shadow-sm">
                            <i class="fas fa-info-circle"></i>
                            Detail
                        </a>
                        
                        <button onclick="addToCart(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['name'])) ?>')"
                                class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600
                                       text-white font-semibold hover:shadow-lg hover:shadow-green-500/30
                                       hover:scale-105 active:scale-[0.98] transition-all duration-300
                                       flex items-center justify-center gap-2 relative overflow-hidden group">
                            <div class="absolute inset-0 shimmer-btn"></div>
                            <i class="fas fa-shopping-cart group-hover:animate-bounce-subtle"></i>
                            <span class="relative z-10">Keranjang</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <!-- NO RESULTS STATE - ENHANCED -->
        <div class="text-center py-20 animate-float">
            <div class="w-40 h-40 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-100 to-purple-100 
                        flex items-center justify-center shadow-lg">
                <i class="fas fa-search text-6xl gradient-text"></i>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-3 font-poppins">
                Produk tidak ditemukan
            </h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8 text-lg">
                Coba gunakan kata kunci lain atau jelajahi semua kategori produk kami.
            </p>
            <a href="?"
               class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl
                      bg-gradient-to-r from-diy-primary to-diy-secondary text-white
                      font-semibold hover:shadow-lg transition-all duration-300
                      hover:scale-105 shadow-md">
                <i class="fas fa-redo"></i>
                Lihat Semua Produk
            </a>
        </div>
    <?php endif; ?>
    
    <!-- FEATURES SHOWCASE - ENHANCED -->
    <div class="mt-20 p-8 rounded-3xl glass-effect border border-gray-200
                text-center gradient-border">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 font-poppins flex items-center justify-center gap-3">
            <i class="fas fa-star text-diy-accent"></i>
            Mengapa Berbelanja di DIY Store?
        </h2>
        
        <div class="grid md:grid-cols-3 gap-8 mt-8">
            <div class="p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition-shadow
                       hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400
                            flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Gratis Ongkir</h3>
                <p class="text-gray-600">
                    Gratis pengiriman untuk semua order di atas Rp 500.000 ke seluruh Indonesia.
                </p>
            </div>
            
            <div class="p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition-shadow
                       hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500
                            flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Garansi 100%</h3>
                <p class="text-gray-600">
                    Garansi uang kembali 30 hari jika produk tidak sesuai dengan deskripsi.
                </p>
            </div>
            
            <div class="p-6 rounded-2xl bg-white shadow-lg hover:shadow-xl transition-shadow
                       hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-green-500 to-emerald-400
                            flex items-center justify-center text-white text-2xl mb-4 mx-auto">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Support 24/7</h3>
                <p class="text-gray-600">
                    Tim support kami siap membantu Anda 24 jam melalui chat, telepon, atau email.
                </p>
            </div>
        </div>
    </div>
</main>

<!-- FOOTER - ENHANCED -->
<footer class="glass-dark text-gray-400 mt-20 border-t border-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-diy-primary to-diy-secondary 
                                flex items-center justify-center text-white font-bold shadow-lg">
                        DIY
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white font-poppins">DIY Store</h3>
                        <p class="text-xs text-gray-400">by Luthfan Ahmad Qiwam</p>
                    </div>
                </div>
                <p class="text-sm text-gray-400">
                    Platform terlengkap untuk kebutuhan proyek kreatif dan pembangunan rumah Anda.
                </p>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4 font-poppins">Kategori Populer</h4>
                <ul class="space-y-2 text-sm">
                    <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                    <li>
                        <a href="?category=<?= urlencode($cat) ?>" 
                           class="hover:text-white transition-colors flex items-center gap-2">
                            <i class="fas fa-chevron-right text-diy-primary text-xs"></i>
                            <?= htmlspecialchars($cat) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4 font-poppins">Layanan</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-diy-success"></i>
                        <span>Pengiriman Cepat</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-diy-success"></i>
                        <span>Garansi Produk</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-diy-success"></i>
                        <span>Instalasi Gratis</span>
                    </li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4 font-poppins">Hubungi Developer</h4>
                <p class="text-sm text-gray-400 mb-4">
                    Dikembangkan dengan ❤️ oleh <span class="text-diy-primary font-semibold">Luthfan Ahmad Qiwam</span>
                </p>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/luth.pann" 
                       target="_blank" 
                       class="w-10 h-10 rounded-full bg-gray-800 hover:bg-gradient-to-r hover:from-pink-500 hover:to-purple-600
                              flex items-center justify-center hover:scale-110 transition-all
                              shadow hover:shadow-lg"
                       title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/6285168796464" 
                       target="_blank" 
                       class="w-10 h-10 rounded-full bg-gray-800 hover:bg-gradient-to-r hover:from-green-500 hover:to-emerald-600
                              flex items-center justify-center hover:scale-110 transition-all
                              shadow hover:shadow-lg"
                       title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://www.tiktok.com/@wamqie" 
                       target="_blank" 
                       class="w-10 h-10 rounded-full bg-gray-800 hover:bg-gradient-to-r hover:from-gray-800 hover:to-gray-900
                              flex items-center justify-center hover:scale-110 transition-all
                              shadow hover:shadow-lg"
                       title="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
            <p class="text-gray-500">&copy; <?= date('Y') ?> DIY Store. All rights reserved.</p>
            <p class="mt-2 text-gray-600">Dibuat dengan semangat oleh <span class="font-semibold gradient-text">Luthfan Ahmad Qiwam</span></p>
        </div>
    </div>
</footer>

<script>

function showNotification() {
    const toast = document.getElementById('notificationToast');
    
    toast.classList.remove('show', 'hide');
    void toast.offsetWidth; 
    
    toast.classList.add('show');
    
    setTimeout(() => {
        hideNotification();
    }, 4000);
}

function hideNotification() {
    const toast = document.getElementById('notificationToast');
    toast.classList.remove('show');
    toast.classList.add('hide');
}

function addToCart(productId, productName) {
    
    showNotification();
    
    const counter = document.getElementById('cartCounter');
    if (counter) {
        let current = parseInt(counter.textContent) || 0;
        counter.textContent = current + 1;
        
       
        counter.classList.add('animate-bounce-subtle');
        setTimeout(() => {
            counter.classList.remove('animate-bounce-subtle');
        }, 500);
    }
    
    const formData = new FormData();
    formData.append('product_id', productId);
    
    fetch('order_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        console.log('Product added:', productName);
    })
    .catch(error => {
        console.error('Error:', error);
        
        const toast = document.getElementById('notificationToast');
        toast.querySelector('.font-bold').textContent = 'Oops!';
        toast.querySelector('p').textContent = 'Gagal menambahkan produk';
        toast.querySelector('.notification-icon').innerHTML = '<i class="fas fa-exclamation-circle"></i>';
        toast.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
        showNotification();
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('searchForm').submit();
        }
    });
    
    
    document.addEventListener('keydown', function(e) {
        if (e.key === '/' && !e.target.matches('input, textarea')) {
            e.preventDefault();
            searchInput.focus();
        }
    });
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideNotification();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const counter = document.getElementById('cartCounter');
    if (counter) {
        counter.textContent = '0';
    }
});
</script>

</body>
</html>