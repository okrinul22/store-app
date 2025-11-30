<?php
// Create placeholder images for KrinGo
$products = [
    'apple.jpg' => ['Apel Merah', '#ff6b6b'],
    'banana.jpg' => ['Pisang Kepok', '#4ecdc4'],
    'orange.jpg' => ['Jeruk Segar', '#45b7d1'],
    'grapes.jpg' => ['Anggur', '#9b59b6'],
    'sate.jpg' => ['Sate Ayam', '#e67e22'],
    'nasi_goreng.jpg' => ['Nasi Goreng', '#3498db'],
    'mie_ayam.jpg' => ['Mie Ayam', '#2ecc71'],
    'daging_sapi.jpg' => ['Daging Sapi', '#e74c3c'],
    'salmon.jpg' => ['Salmon', '#3498db'],
    'ayam_kampung.jpg' => ['Ayam Kampung', '#f39c12'],
    'es_teh.jpg' => ['Es Teh', '#1abc9c'],
    'jus_jeruk.jpg' => ['Jus Jeruk', '#f1c40f'],
    'kopi_susu.jpg' => ['Kopi Susu', '#8b4513'],
    'sate_kambing_10.jpg' => ['Sate Kambing 10', '#d35400'],
    'sate_ayam_5.jpg' => ['Sate Ayam 5', '#27ae60'],
    'sate_sapi_8.jpg' => ['Sate Sapi 8', '#c0392b']
];

// Create uploads directory structure
$directories = [
    'uploads',
    'uploads/products',
    'uploads/users',
    'uploads/categories'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        echo "Created directory: $dir\n";
    }
}

// Create placeholder images
foreach ($products as $filename => $data) {
    $text = $data[0];
    $color = $data[1];
    $path = 'uploads/products/' . $filename;

    // Create image using GD library
    $width = 400;
    $height = 300;
    $image = imagecreate($width, $height);

    // Convert hex color to RGB
    $r = hexdec(substr($color, 1, 2));
    $g = hexdec(substr($color, 3, 2));
    $b = hexdec(substr($color, 5, 2));

    // Create gradient background
    for ($y = 0; $y < $height; $y++) {
        $gradient_r = $r - ($y * 20 / $height);
        $gradient_g = $g - ($y * 20 / $height);
        $gradient_b = $b - ($y * 20 / $height);
        $color_line = imagecolorallocate($image, max(0, $gradient_r), max(0, $gradient_g), max(0, $gradient_b));
        imageline($image, 0, $y, $width, $y, $color_line);
    }

    // Add text
    $text_color = imagecolorallocate($image, 255, 255, 255);
    $font_size = 20;
    $x = $width / 2;
    $y = $height / 2;

    // Center text
    $text_width = imagefontwidth(5) * strlen($text);
    $text_height = imagefontheight(5);
    $x = ($width - $text_width) / 2;
    $y = ($height - $text_height) / 2;

    imagestring($image, 5, $x, $y, $text, $text_color);

    // Save image
    imagepng($image, $path);
    imagedestroy($image);

    echo "Created placeholder: $filename\n";
}

// Create a default icon.png
$icon_path = '../assets/images/image_icon.png';
$image = imagecreate(200, 200);
$background = imagecolorallocate($image, 46, 204, 113); // Green color
$text_color = imagecolorallocate($image, 255, 255, 255);

// Draw a simple shopping cart icon
imagefilledellipse($image, 100, 100, 180, 180, $background);
imagestring($image, 5, 60, 90, '🛒', $text_color);
imagestring($image, 2, 50, 120, 'KrinGo', $text_color);

imagepng($image, $icon_path);
imagedestroy($image);

echo "Created placeholder: icon.png\n";
echo "All placeholder images created successfully!";
?>