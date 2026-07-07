<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['testfile'])) {
    $file = $_FILES['testfile'];
    $target = __DIR__ . '/test_upload_' . time() . '.tmp';
    
    if (move_uploaded_file($file['tmp_name'], $target)) {
        echo "✅ Upload berhasil!<br>";
        echo "File: " . $file['name'] . "<br>";
        echo "Size: " . $file['size'] . " bytes<br>";
        echo "Type: " . $file['type'] . "<br>";
        echo "Saved to: " . $target . "<br>";
        
        // Delete test file
        unlink($target);
    } else {
        echo "❌ Upload gagal!<br>";
        echo "Error: " . $file['error'] . "<br>";
    }
}
echo '<a href="check-upload.php">Back</a>';