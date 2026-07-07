<?php
echo "<h1>Upload Configuration Check</h1>";

echo "<h3>PHP Upload Settings:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";

echo "<h3>Directory Permissions:</h3>";
$paths = [
    'public/templates',
    'storage',
    'storage/app',
    'storage/app/public',
    'bootstrap/cache'
];

foreach ($paths as $path) {
    $fullPath = __DIR__ . '/../' . $path;
    $exists = file_exists($fullPath);
    $writable = is_writable($fullPath);
    
    echo $path . ": " . 
         ($exists ? "✓ Exists" : "✗ Not Found") . " | " . 
         ($writable ? "✓ Writable" : "✗ Not Writable") . "<br>";
}

echo "<h3>Test File Upload:</h3>";
echo '<form action="test-upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="testfile">
        <input type="submit" value="Test Upload">
      </form>';