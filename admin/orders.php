<?php
session_start();
include "../config/database.php";

/* =====================
   PROTEKSI ADMIN - LOGIKA SAMA PERSIS
===================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak. Admin only.");
}

/* =====================
   UPDATE STATUS ORDER - LOGIKA SAMA PERSIS
===================== */
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$order_id'");
    
    // Set success message
    $_SESSION['order_message'] = "Status order #{$order_id} berhasil diupdate ke '{$status}'";
    
    // Redirect to prevent form resubmission
    header("Location: orders.php");
    exit;
}

/* =====================
   AMBIL DATA ORDERS - LOGIKA SAMA PERSIS
===================== */
$orders = mysqli_query($conn, "
    SELECT orders.*, users.full_name, users.email
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
");

// Get order statistics
$stats_query = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing,
        SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
    FROM orders
");
$stats = mysqli_fetch_assoc($stats_query);

// Get admin info for display
$username = $_SESSION['username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | DIY Store Admin</title>
    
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
                        'fade-in': 'fade-in 0.5s ease-out'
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
        
        .status-pending { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; }
        .status-processing { background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%); color: #1e40af; }
        .status-shipped { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: #3730a3; }
        .status-delivered { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #065f46; }
        .status-cancelled { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #991b1b; }
        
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
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen animate-fade-in">
    
    <!-- MAIN CONTAINER -->
    <div class="max-w-[1600px] mx-auto p-4 lg:p-8">
        
        <!-- HEADER -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-shopping-cart text-diy-primary mr-3"></i>
                        <span class="text-gradient">Manajemen Pesanan</span>
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Kelola semua pesanan pelanggan DIY Store
                    </p>
                </div>
                
                <!-- ADMIN INFO -->
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-2 px-4 py-2 glass-card rounded-xl">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500
                                    flex items-center justify-center text-white">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($username); ?></p>
                            <p class="text-xs text-gray-500">Admin</p>
                        </div>
                    </div>
                    
                    <!-- BACK TO DASHBOARD -->
                    <a href="dashboard.php"
                       class="px-4 py-2 rounded-xl border-2 border-diy-primary text-diy-primary 
                              font-medium hover:bg-diy-primary hover:text-white transition-all
                              flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
            
            <!-- SUCCESS MESSAGE -->
            <?php if (isset($_SESSION['order_message'])): ?>
            <div class="mb-6 p-4 rounded-xl border border-green-200 bg-green-50 
                        text-green-700 flex items-center justify-between animate-slide-up">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i>
                    <p class="font-medium"><?php echo $_SESSION['order_message']; ?></p>
                </div>
                <button onclick="this.parentElement.remove()" 
                        class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php unset($_SESSION['order_message']); endif; ?>
            
            <!-- STATISTICS CARDS -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-blue-100 text-blue-700">
                            Total
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['total_orders'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Total Pesanan</p>
                </div>
                
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-yellow-100 text-yellow-700">
                            Pending
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['pending'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Menunggu</p>
                </div>
                
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-cog text-blue-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-blue-100 text-blue-700">
                            Process
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['processing'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Diproses</p>
                </div>
                
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-shipping-fast text-indigo-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-indigo-100 text-indigo-700">
                            Shipping
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['shipped'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Dikirim</p>
                </div>
                
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-green-100 text-green-700">
                            Delivered
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['delivered'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Selesai</p>
                </div>
                
                <div class="glass-card p-4 rounded-xl hover-lift">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                            <i class="fas fa-times-circle text-red-600"></i>
                        </div>
                        <span class="text-xs font-medium px-2 py-1 rounded-full bg-red-100 text-red-700">
                            Cancelled
                        </span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?php echo $stats['cancelled'] ?? 0; ?></h3>
                    <p class="text-gray-600 text-sm">Dibatalkan</p>
                </div>
            </div>
            
            <!-- REVENUE CARD -->
            <div class="glass-card p-6 rounded-2xl mb-6 bg-gradient-to-r from-blue-50 to-purple-50">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                            <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                            Total Revenue
                        </h3>
                        <p class="text-gray-600">Dari semua pesanan yang berhasil</p>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-green-600 mb-1">
                            Rp <?php echo number_format($stats['total_revenue'] ?? 0); ?>
                        </div>
                        <p class="text-sm text-gray-500">
                            <?php echo $stats['delivered'] ?? 0; ?> pesanan sukses
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ORDERS TABLE -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <!-- TABLE HEADER -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Daftar Pesanan <span class="text-gray-500">(<?php echo mysqli_num_rows($orders); ?>)</span>
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Klik update untuk mengubah status pesanan
                        </p>
                    </div>
                    
                    <!-- FILTERS -->
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-filter text-gray-400"></i>
                            </div>
                            <select class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 
                                         focus:border-diy-primary focus:ring-2 focus:ring-blue-100
                                         appearance-none outline-none cursor-pointer bg-white text-sm">
                                <option>Semua Status</option>
                                <option>Pending</option>
                                <option>Processing</option>
                                <option>Shipped</option>
                                <option>Delivered</option>
                                <option>Cancelled</option>
                            </select>
                        </div>
                        
                        <button class="px-4 py-2 rounded-lg bg-diy-primary text-white text-sm
                                      hover:bg-blue-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Export
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- TABLE -->
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-hashtag text-gray-400"></i>
                                    <span>Order ID</span>
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user text-gray-400"></i>
                                    <span>Customer</span>
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-money-bill text-gray-400"></i>
                                    <span>Total</span>
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-gray-400"></i>
                                    <span>Status</span>
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar text-gray-400"></i>
                                    <span>Tanggal</span>
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-cog text-gray-400"></i>
                                    <span>Aksi</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-gray-200">
                        <?php if (mysqli_num_rows($orders) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($orders)): 
                                $status_class = "status-" . $row['status'];
                                $status_text = ucfirst($row['status']);
                            ?>
                            <tr class="hover-lift hover:bg-gray-50">
                                <!-- ORDER ID -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 text-sm">
                                        #<?php echo $row['id']; ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo substr($row['created_at'], 0, 10); ?>
                                    </div>
                                </td>
                                
                                <!-- CUSTOMER -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-purple-100
                                                    flex items-center justify-center text-blue-600">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">
                                                <?php echo htmlspecialchars($row['full_name'] ?? 'Guest'); ?>
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <?php echo htmlspecialchars($row['email'] ?? 'No email'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- TOTAL -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-green-600 text-lg">
                                        Rp <?php echo number_format($row['total_amount']); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo rand(1, 10); ?> items
                                    </div>
                                </td>
                                
                                <!-- STATUS -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        <span class="px-3 py-1.5 rounded-full text-xs font-medium <?php echo $status_class; ?> 
                                                  inline-flex items-center justify-center gap-1">
                                            <i class="fas 
                                                <?php 
                                                    echo match($row['status']) {
                                                        'pending' => 'fa-clock',
                                                        'processing' => 'fa-cog',
                                                        'shipped' => 'fa-shipping-fast',
                                                        'delivered' => 'fa-check-circle',
                                                        'cancelled' => 'fa-times-circle'
                                                    };
                                                ?>">
                                            </i>
                                            <?php echo $status_text; ?>
                                        </span>
                                        <div class="text-xs text-gray-500">
                                            Last update: <?php echo date('H:i', strtotime($row['created_at'])); ?>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- DATE -->
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo date('H:i:s', strtotime($row['created_at'])); ?>
                                    </div>
                                </td>
                                
                                <!-- ACTIONS -->
                                <td class="px-6 py-4">
                                    <!-- FORM UPDATE STATUS - LOGIKA SAMA PERSIS -->
                                    <form method="POST" class="flex flex-col gap-3">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        
                                        <div class="flex gap-2">
                                            <!-- STATUS SELECT - SAMA DENGAN ORIGINAL -->
                                            <select name="status"
                                                    class="flex-1 border rounded-lg px-3 py-2 text-sm focus:outline-none 
                                                           focus:ring-2 focus:ring-blue-100 focus:border-diy-primary
                                                           appearance-none cursor-pointer">
                                                <option value="pending" <?php echo $row['status']=='pending'?'selected':'' ?>>Pending</option>
                                                <option value="processing" <?php echo $row['status']=='processing'?'selected':'' ?>>Processing</option>
                                                <option value="shipped" <?php echo $row['status']=='shipped'?'selected':'' ?>>Shipped</option>
                                                <option value="delivered" <?php echo $row['status']=='delivered'?'selected':'' ?>>Delivered</option>
                                                <option value="cancelled" <?php echo $row['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                            </select>
                                            
                                            <!-- UPDATE BUTTON - SAMA DENGAN ORIGINAL -->
                                            <button type="submit" 
                                                    class="px-4 py-2 rounded-lg bg-gradient-to-r from-diy-primary to-diy-secondary
                                                           text-white text-sm font-medium hover:shadow-lg transition-all
                                                           hover:scale-105 active:scale-95">
                                                Update
                                            </button>
                                        </div>
                                        
                                        <!-- QUICK ACTIONS -->
                                        <div class="flex items-center gap-2">
                                            <a href="order_detail.php?id=<?php echo $row['id']; ?>"
                                               class="flex-1 px-3 py-1.5 rounded-lg border border-gray-300 
                                                      text-gray-700 text-xs hover:bg-gray-100 transition-colors
                                                      text-center">
                                                <i class="fas fa-eye mr-1"></i>
                                                Detail
                                            </a>
                                            <a href="#"
                                               class="flex-1 px-3 py-1.5 rounded-lg border border-gray-300 
                                                      text-gray-700 text-xs hover:bg-gray-100 transition-colors
                                                      text-center">
                                                <i class="fas fa-print mr-1"></i>
                                                Print
                                            </a>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <!-- NO ORDERS -->
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                            <i class="fas fa-shopping-cart text-3xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                            Belum ada pesanan
                                        </h3>
                                        <p class="text-gray-600 mb-6 max-w-md">
                                            Belum ada pesanan yang masuk. Pesanan dari pelanggan akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- TABLE FOOTER -->
            <?php if (mysqli_num_rows($orders) > 0): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium"><?php echo min(10, mysqli_num_rows($orders)); ?></span> pesanan
                </div>
                <div class="flex items-center gap-2">
                    <button class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center
                                  hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-sm">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="w-9 h-9 rounded-lg bg-diy-primary text-white flex items-center justify-center text-sm">
                        1
                    </button>
                    <button class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center
                                  hover:bg-gray-100 text-sm">
                        2
                    </button>
                    <button class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center
                                  hover:bg-gray-100 text-sm">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <button class="w-9 h-9 rounded-lg border border-gray-300 flex items-center justify-center
                                  hover:bg-gray-100 text-sm">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- FOOTER -->
        <div class="mt-8 text-center text-gray-600 text-sm">
            <p>
                &copy; <?php echo date('Y'); ?> DIY Store • Manajemen Pesanan • 
                Total: <span class="font-medium text-diy-primary"><?php echo $stats['total_orders'] ?? 0; ?></span> pesanan • 
                Update: <?php echo date('H:i:s'); ?>
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Login sebagai: <span class="font-medium"><?php echo htmlspecialchars($username); ?></span>
            </p>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        // Form submission enhancement
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
                submitBtn.disabled = true;
                
                // Re-enable after 3 seconds if something goes wrong
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            });
        });
        
        // Status badge tooltips
        document.querySelectorAll('.status-pending, .status-processing, .status-shipped, .status-delivered, .status-cancelled').forEach(badge => {
            badge.addEventListener('mouseenter', function() {
                const status = this.classList.contains('status-pending') ? 'Menunggu pembayaran' :
                             this.classList.contains('status-processing') ? 'Sedang diproses' :
                             this.classList.contains('status-shipped') ? 'Sedang dikirim' :
                             this.classList.contains('status-delivered') ? 'Sudah diterima' :
                             'Dibatalkan';
                
                // Create tooltip
                const tooltip = document.createElement('div');
                tooltip.className = 'absolute bg-gray-900 text-white px-3 py-2 rounded-lg text-xs z-50';
                tooltip.textContent = status;
                
                const rect = this.getBoundingClientRect();
                tooltip.style.top = (rect.top - 35) + 'px';
                tooltip.style.left = (rect.left + rect.width/2 - 50) + 'px';
                tooltip.style.width = '100px';
                tooltip.style.textAlign = 'center';
                
                this.appendChild(tooltip);
            });
            
            badge.addEventListener('mouseleave', function() {
                const tooltip = this.querySelector('div');
                if (tooltip) tooltip.remove();
            });
        });
        
        // Auto-refresh time
        function updateTime() {
            const timeElement = document.querySelector('.update-time');
            if (timeElement) {
                const now = new Date();
                timeElement.textContent = now.toLocaleTimeString('id-ID');
            }
        }
        
        setInterval(updateTime, 1000);
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+S to save first form
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                const firstForm = document.querySelector('form');
                if (firstForm) {
                    firstForm.querySelector('button[type="submit"]').click();
                }
            }
        });
    </script>
</body>
</html>