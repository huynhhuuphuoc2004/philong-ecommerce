<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

$baseDir = public_path('ảnh mẫu');
if (!File::exists($baseDir)) {
    echo "Folder không tồn tại.\n";
    exit;
}

$storageDir = storage_path('app/public/products');
if (!File::exists($storageDir)) {
    File::makeDirectory($storageDir, 0755, true);
}

// 1. Màn hình
$monitorName = 'Màn hình ASUS ROG Swift PG32UQX 32 inch UHD IPS 144Hz 4ms';
$monitorCat = Category::firstOrCreate(['name' => 'Màn hình', 'slug' => 'man-hinh']);
$monitor = Product::updateOrCreate(
    ['name' => $monitorName],
    [
        'category_id' => $monitorCat->id,
        'slug' => Str::slug($monitorName),
        'sku' => 'ASUS-PG32UQX',
        'price' => 79990000,
        'sale_price' => 75990000,
        'stock' => 10,
        'featured' => true,
        'is_active' => true,
        'description' => 'Màn hình ASUS ROG Swift PG32UQX 32 inch UHD IPS 144Hz 4ms cao cấp dành cho game thủ.'
    ]
);

$monitorImagesDir = $baseDir . '/Màn hình ASUS ROG Swift PG32UQX 32 inch UHD IPS 144Hz 4ms';
$monitorFiles = File::files($monitorImagesDir);

foreach ($monitorFiles as $index => $file) {
    $filename = $file->getFilename();
    $destPath = $storageDir . '/' . $filename;
    File::copy($file->getPathname(), $destPath);
    
    // Ảnh đầu tiên làm ảnh đại diện
    if ($index === 0) {
        $monitor->update(['image' => 'products/' . $filename]);
    }
    
    ProductImage::updateOrCreate(
        ['product_id' => $monitor->id, 'image_path' => 'products/' . $filename],
        ['sort_order' => $index]
    );
}

// 2. Bàn phím
$kbName = 'Bàn phím Corsair GALLEON 100 SD Stream Deck SDBLK-MLX PULSE (CH-912A31I-NA)';
$kbCat = Category::firstOrCreate(['name' => 'Bàn phím', 'slug' => 'ban-phim']);
$kb = Product::updateOrCreate(
    ['name' => $kbName],
    [
        'category_id' => $kbCat->id,
        'slug' => Str::slug($kbName),
        'sku' => 'CH-912A31I-NA',
        'price' => 5490000,
        'sale_price' => null,
        'stock' => 50,
        'featured' => true,
        'is_active' => true,
        'description' => 'Bàn phím cơ cao cấp từ Corsair.'
    ]
);

$kbImagesDir = $baseDir . '/Bàn phím Corsair GALLEON 100 SD Stream Deck SDBLK-MLX PULSE (CH-912A31I-NA)';
$kbFiles = File::files($kbImagesDir);

foreach ($kbFiles as $index => $file) {
    $filename = $file->getFilename();
    $destPath = $storageDir . '/' . $filename;
    File::copy($file->getPathname(), $destPath);
    
    if ($index === 0) {
        $kb->update(['image' => 'products/' . $filename]);
    }
    
    ProductImage::updateOrCreate(
        ['product_id' => $kb->id, 'image_path' => 'products/' . $filename],
        ['sort_order' => $index]
    );
}

echo "Thêm sản phẩm mẫu thành công!\n";
