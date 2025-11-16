<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

$photo = Photo::first();
if (!$photo) {
    echo "NO_PHOTO\n";
    exit(0);
}

echo "storage::url => " . Storage::url($photo->image_path) . PHP_EOL;
echo "asset storage path => " . asset('storage/' . $photo->image_path) . PHP_EOL;
