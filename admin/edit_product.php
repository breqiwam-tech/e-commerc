    <?php
    session_start();
    include "../config/database.php";

    if ($_SESSION['role'] !== 'admin') {
        die("Akses ditolak");
    }

    $id = $_GET['id'] ?? null;
    if (!$id) die("ID tidak ditemukan");

    // ambil data lama
    $product = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
    );

    // update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $desc = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $stock = $_POST['stock'];
        
        // 🔥 NEW: HANDLE IMAGE (UPLOAD OR URL)
        $image_url = $product['image_url']; // default keep existing
        
        // Option 1: Upload file
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/products/';
            
            // Create directory if not exists
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $filename = uniqid() . '_' . basename($_FILES['image']['name']);
            $uploadFile = $uploadDir . $filename;
            
            // Validate image
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);
            
            if (in_array($fileType, $allowedTypes)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $image_url = 'uploads/products/' . $filename;
                    
                    // Delete old image if exists (optional)
                    if ($product['image_url'] && file_exists('../' . $product['image_url'])) {
                        unlink('../' . $product['image_url']);
                    }
                }
            }
        }
        
        // Option 2: URL input
        elseif (!empty($_POST['image_url'])) {
            $input_url = trim($_POST['image_url']);
            
            // Validate URL format
            if (filter_var($input_url, FILTER_VALIDATE_URL)) {
                // Check if it's an image URL (optional)
                $image_url = $input_url;
            }
        }
        
        // Option 3: Keep existing if both empty
        // $image_url already set to existing value
        
        // 🔥 UPDATED QUERY WITH IMAGE_URL
        mysqli_query($conn, "UPDATE products SET
            name='$name',
            description='$desc',
            price='$price',
            category='$category',
            stock='$stock',
            image_url='$image_url'
            WHERE id=$id
        ");

        header("Location: products.php");
        exit;
    }
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Produk - Admin Panel</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            .file-upload {
                position: relative;
                overflow: hidden;
                cursor: pointer;
            }
            
            .file-upload input[type="file"] {
                position: absolute;
                top: 0;
                right: 0;
                min-width: 100%;
                min-height: 100%;
                font-size: 100px;
                text-align: right;
                filter: alpha(opacity=0);
                opacity: 0;
                outline: none;
                cursor: pointer;
                display: block;
            }
            
            .image-preview {
                transition: all 0.3s ease;
            }
            
            .image-preview:hover {
                transform: scale(1.05);
            }
            
            .tab-button {
                transition: all 0.3s ease;
            }
            
            .tab-button.active {
                background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                color: white;
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            }
            
            .url-input-container {
                position: relative;
            }
            
            .url-input-container .url-icon {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #6b7280;
            }
            
            .image-option-card {
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            
            .image-option-card:hover {
                border-color: #3b82f6;
                transform: translateY(-2px);
            }
            
            .image-option-card.selected {
                border-color: #3b82f6;
                background-color: #eff6ff;
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen p-4 md:p-6">

    <div class="max-w-4xl mx-auto">
        <!-- HEADER -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Produk</h1>
                <p class="text-gray-600">Ubah detail produk dengan mudah</p>
            </div>
            <a href="products.php" 
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg 
                    font-medium transition-colors duration-200 flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
        
        <!-- CURRENT PRODUCT INFO -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Informasi Produk Saat Ini</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <?php if ($product['image_url']): ?>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-2">Foto Saat Ini:</p>
                        <div class="relative group">
                            <img src="<?= strpos($product['image_url'], 'http') === 0 ? $product['image_url'] : '../' . $product['image_url'] ?>" 
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="w-full h-48 object-cover rounded-lg image-preview border"
                                onerror="this.src='https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 
                                        transition-opacity duration-300 rounded-lg flex items-center 
                                        justify-center">
                                <span class="text-white font-medium">Preview</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            <?= strpos($product['image_url'], 'http') === 0 ? 'URL eksternal' : 'File lokal' ?>
                        </p>
                    </div>
                    <?php else: ?>
                    <div class="mb-4 p-4 bg-gray-100 rounded-lg text-center">
                        <i class="fas fa-image text-gray-400 text-4xl mb-2"></i>
                        <p class="text-gray-500 text-sm">Tidak ada foto produk</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Nama Produk</p>
                        <p class="font-medium"><?= htmlspecialchars($product['name']) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kategori</p>
                        <p class="font-medium"><?= htmlspecialchars($product['category']) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Harga</p>
                        <p class="font-medium text-green-600">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Stok</p>
                        <p class="font-medium <?= $product['stock'] > 10 ? 'text-green-600' : ($product['stock'] > 0 ? 'text-amber-600' : 'text-red-600') ?>">
                            <?= $product['stock'] ?> unit
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT FORM -->
        <form method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-700 mb-6">Ubah Detail Produk</h2>
            
            <!-- IMAGE SELECTION TABS -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    <i class="fas fa-image mr-2"></i>Foto Produk
                </label>
                
                <!-- TAB SELECTOR -->
                <div class="flex gap-2 mb-6">
                    <button type="button" 
                            class="tab-button px-4 py-2 rounded-lg flex items-center gap-2"
                            onclick="showTab('upload')">
                        <i class="fas fa-upload"></i>
                        Upload File
                    </button>
                    <button type="button" 
                            class="tab-button px-4 py-2 rounded-lg flex items-center gap-2"
                            onclick="showTab('url')">
                        <i class="fas fa-link"></i>
                        Masukkan URL
                    </button>
                    <button type="button" 
                            class="tab-button px-4 py-2 rounded-lg flex items-center gap-2"
                            onclick="showTab('keep')">
                        <i class="fas fa-history"></i>
                        Pertahankan
                    </button>
                </div>
                
                <!-- UPLOAD TAB -->
                <div id="uploadTab" class="tab-content hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- UPLOAD BOX -->
                        <div class="file-upload">
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center 
                                        hover:border-blue-400 hover:bg-blue-50 transition-all duration-300">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-blue-400 mb-3"></i>
                                    <p class="text-gray-600 font-medium mb-1">Unggah Foto Baru</p>
                                    <p class="text-gray-500 text-sm mb-4">PNG, JPG, GIF maks. 5MB</p>
                                    <div class="px-4 py-2 bg-blue-100 text-blue-600 rounded-lg 
                                                font-medium inline-flex items-center gap-2">
                                        <i class="fas fa-folder-open"></i>
                                        Pilih File
                                    </div>
                                </div>
                                <input type="file" name="image" id="imageInput" 
                                    accept="image/*" 
                                    class="hidden">
                            </div>
                        </div>
                        
                        <!-- PREVIEW AREA -->
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Pratinjau:</p>
                            <div id="uploadPreview" class="border border-gray-200 rounded-xl p-4 
                                                        min-h-[200px] flex items-center justify-center">
                                <div class="text-center text-gray-400">
                                    <i class="fas fa-image text-3xl mb-2"></i>
                                    <p class="text-sm">Gambar akan muncul di sini</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- URL TAB -->
                <div id="urlTab" class="tab-content hidden">
                    <div class="space-y-4">
                        <div class="url-input-container">
                            <div class="url-icon">
                                <i class="fas fa-link"></i>
                            </div>
                            <input type="url" 
                                name="image_url" 
                                id="urlInput"
                                placeholder="https://example.com/image.jpg"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg
                                        focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                        transition-all duration-200 outline-none
                                        placeholder-gray-400">
                        </div>
                        
                        <!-- URL PREVIEW -->
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Pratinjau URL:</p>
                            <div id="urlPreview" class="border border-gray-200 rounded-xl p-4 
                                                        min-h-[200px] flex items-center justify-center">
                                <div class="text-center text-gray-400">
                                    <i class="fas fa-globe text-3xl mb-2"></i>
                                    <p class="text-sm">Masukkan URL gambar untuk melihat pratinjau</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- URL EXAMPLES -->
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-700 mb-2">
                                <i class="fas fa-lightbulb mr-2"></i>
                                Contoh URL gambar:
                            </p>
                            <div class="text-xs text-blue-600 space-y-1">
                                <p>• https://images.unsplash.com/photo-1556228453-efd6c1ff04f6</p>
                                <p>• https://example.com/products/toolkit.jpg</p>
                                <p>• https://cdn.statically.io/gh/...</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- KEEP EXISTING TAB -->
                <div id="keepTab" class="tab-content hidden">
                    <div class="p-6 bg-gray-50 rounded-xl text-center">
                        <i class="fas fa-check-circle text-4xl text-green-500 mb-4"></i>
                        <p class="text-gray-700 font-medium mb-2">Pertahankan foto saat ini</p>
                        <p class="text-gray-500 text-sm">
                            Foto produk tidak akan diubah. Kosongkan pilihan upload/URL.
                        </p>
                        
                        <?php if ($product['image_url']): ?>
                        <div class="mt-4">
                            <img src="<?= strpos($product['image_url'], 'http') === 0 ? $product['image_url'] : '../' . $product['image_url'] ?>" 
                                class="max-h-48 mx-auto rounded-lg"
                                alt="Current image"
                                onerror="this.src='https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- PRODUCT DETAILS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- NAMA PRODUK -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2"></i>Nama Produk
                    </label>
                    <input type="text" 
                        name="name" 
                        value="<?= htmlspecialchars($product['name']) ?>" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                transition-all duration-200 outline-none
                                placeholder-gray-400"
                        placeholder="Nama produk...">
                </div>
                
                <!-- KATEGORI -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-layer-group mr-2"></i>Kategori
                    </label>
                    <input type="text" 
                        name="category" 
                        value="<?= htmlspecialchars($product['category']) ?>" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                transition-all duration-200 outline-none
                                placeholder-gray-400"
                        placeholder="Kategori...">
                </div>
                
                <!-- HARGA -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave mr-2"></i>Harga (Rp)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">Rp</span>
                        </div>
                        <input type="number" 
                            name="price" 
                            value="<?= $product['price'] ?>" 
                            required
                            min="0"
                            step="1000"
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                    transition-all duration-200 outline-none"
                            placeholder="0">
                    </div>
                </div>
                
                <!-- STOK -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-boxes mr-2"></i>Stok
                    </label>
                    <input type="number" 
                        name="stock" 
                        value="<?= $product['stock'] ?>" 
                        required
                        min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                transition-all duration-200 outline-none"
                        placeholder="Jumlah stok...">
                </div>
            </div>
            
            <!-- DESKRIPSI -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-2"></i>Deskripsi
                </label>
                <textarea name="description" 
                        rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                transition-all duration-200 outline-none resize-none
                                placeholder-gray-400"
                        placeholder="Deskripsi lengkap produk..."><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                <button type="submit" 
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 
                            text-white font-semibold rounded-lg hover:shadow-lg
                            hover:from-blue-700 hover:to-blue-800 transition-all duration-300
                            flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    Update Produk
                </button>
                
                <a href="products.php" 
                class="px-6 py-3 border-2 border-gray-300 text-gray-700 
                        font-semibold rounded-lg hover:bg-gray-50 transition-all duration-300
                        flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- JAVASCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize with first tab active
        showTab('upload');
        
        // Get current image URL for preview
        const currentImageUrl = '<?= $product['image_url'] ? strpos($product['image_url'], 'http') === 0 ? $product['image_url'] : '../' . $product['image_url'] : '' ?>';
        
        // UPLOAD HANDLING
        const imageInput = document.getElementById('imageInput');
        const uploadPreview = document.getElementById('uploadPreview');
        const uploadBox = document.querySelector('.file-upload');
        
        // Click upload box to trigger file input
        uploadBox.addEventListener('click', function() {
            imageInput.click();
        });
        
        // Preview image when selected
        imageInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const file = e.target.files[0];
                
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB');
                    imageInput.value = '';
                    return;
                }
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Hanya file gambar (JPEG, PNG, GIF, WebP) yang diizinkan');
                    imageInput.value = '';
                    return;
                }
                
                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadPreview.innerHTML = `
                        <div class="text-center">
                            <img src="${e.target.result}" 
                                class="max-h-48 mx-auto rounded-lg shadow"
                                alt="Preview">
                            <p class="text-sm text-gray-500 mt-2">${file.name}</p>
                            <p class="text-xs text-gray-400">${(file.size / 1024).toFixed(2)} KB</p>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
        
        // URL INPUT HANDLING
        const urlInput = document.getElementById('urlInput');
        const urlPreview = document.getElementById('urlPreview');
        
        // Show preview when URL is entered
        urlInput.addEventListener('input', function() {
            const url = this.value.trim();
            
            if (url) {
                // Simple URL validation
                if (isValidUrl(url)) {
                    urlPreview.innerHTML = `
                        <div class="text-center">
                            <img src="${url}" 
                                class="max-h-48 mx-auto rounded-lg shadow"
                                alt="URL Preview"
                                onerror="handleImageError(this)">
                            <p class="text-sm text-gray-500 mt-2">URL gambar</p>
                            <p class="text-xs text-gray-400 truncate">${url}</p>
                        </div>
                    `;
                } else {
                    urlPreview.innerHTML = `
                        <div class="text-center text-amber-600">
                            <i class="fas fa-exclamation-triangle text-3xl mb-2"></i>
                            <p class="text-sm">URL tidak valid</p>
                        </div>
                    `;
                }
            } else {
                urlPreview.innerHTML = `
                    <div class="text-center text-gray-400">
                        <i class="fas fa-globe text-3xl mb-2"></i>
                        <p class="text-sm">Masukkan URL gambar untuk melihat pratinjau</p>
                    </div>
                `;
            }
        });
        
        // Load current image in appropriate preview
        if (currentImageUrl) {
            uploadPreview.innerHTML = `
                <div class="text-center">
                    <img src="${currentImageUrl}" 
                        class="max-h-48 mx-auto rounded-lg shadow"
                        alt="Current Image"
                        onerror="handleImageError(this)">
                    <p class="text-sm text-gray-500 mt-2">Foto saat ini</p>
                    <p class="text-xs text-gray-400">Pilih file baru untuk mengganti</p>
                </div>
            `;
            
            urlInput.value = '<?= strpos($product['image_url'], 'http') === 0 ? $product['image_url'] : '' ?>';
        }
    });

    // TAB SWITCHING FUNCTION
    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
            btn.classList.add('bg-gray-100', 'text-gray-700');
            btn.classList.remove('text-white');
        });
        
        // Show selected tab
        document.getElementById(tabName + 'Tab').classList.remove('hidden');
        
        // Add active class to clicked button
        event.target.classList.add('active');
        event.target.classList.remove('bg-gray-100', 'text-gray-700');
        
        // Clear other inputs when switching tabs
        if (tabName === 'upload') {
            document.getElementById('urlInput').value = '';
        } else if (tabName === 'url') {
            document.getElementById('imageInput').value = '';
        } else if (tabName === 'keep') {
            document.getElementById('imageInput').value = '';
            document.getElementById('urlInput').value = '';
        }
    }

    // URL VALIDATION FUNCTION
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }

    // IMAGE ERROR HANDLER
    function handleImageError(img) {
        img.onerror = null; // Prevent infinite loop
        img.src = 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
        img.style.opacity = '0.7';
        
        const container = img.parentElement;
        const errorMsg = document.createElement('p');
        errorMsg.className = 'text-xs text-red-500 mt-2';
        errorMsg.textContent = 'Gagal memuat gambar';
        
        if (container.querySelector('.error-msg')) {
            container.querySelector('.error-msg').remove();
        }
        container.appendChild(errorMsg);
        errorMsg.classList.add('error-msg');
    }
    </script>

    </body>
    </html>