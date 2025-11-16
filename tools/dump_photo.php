<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Photo;

$photo = Photo::first();
if (!$photo) {
    echo "NO_PHOTO\n";
    exit(0);
}

echo "ID: " . $photo->id . PHP_EOL;
echo "title: " . $photo->title . PHP_EOL;
echo "image_path: " . ($photo->image_path ?? 'NULL') . PHP_EOL;
echo "image (legacy): " . ($photo->image ?? 'NULL') . PHP_EOL;
echo "full array:\n";
print_r($photo->toArray());
