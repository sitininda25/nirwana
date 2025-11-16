<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

$photos = Photo::all();
$total = $photos->count();
$missing = 0;
$missingIds = [];

$reportDir = storage_path('app/public/reports');
if (!is_dir($reportDir)) {
    mkdir($reportDir, 0755, true);
}
$reportFile = $reportDir . '/photo_audit.csv';
$fp = fopen($reportFile, 'w');
if (!$fp) {
    echo "Failed to open report file: $reportFile\n";
    exit(1);
}

fputcsv($fp, ['id', 'title', 'path_used', 'exists_on_disk', 'storage_url', 'asset_url']);

foreach ($photos as $photo) {
    $path = $photo->image_path ?? $photo->image ?? '';
    $exists = false;
    $storageUrl = '';
    $assetUrl = '';

    if ($path) {
        $exists = Storage::disk('public')->exists($path);
        $storageUrl = Storage::disk('public')->url($path);
        $assetUrl = asset('storage/' . $path);
    }

    fputcsv($fp, [$photo->id, $photo->title, $path, $exists ? 'yes' : 'no', $storageUrl, $assetUrl]);

    if (!$exists) {
        $missing++;
        $missingIds[] = $photo->id;
    }
}

fclose($fp);

echo "Photo audit finished. Total records: $total\n";
echo "Missing files: $missing\n";
if ($missing > 0) {
    echo "Missing IDs: " . implode(', ', $missingIds) . "\n";
}

echo "Report written to: " . $reportFile . "\n";
echo "Publicly accessible (if storage:link exists): " . asset('storage/reports/photo_audit.csv') . "\n";

exit(0);
