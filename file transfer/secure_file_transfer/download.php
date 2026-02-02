<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Get the file path from the URL
if (isset($_GET['file'])) {
    $filePath = urldecode($_GET['file']);
    $filePath = 'uploads/' . basename($filePath);

    // Check if the file exists
    if (file_exists($filePath)) {
        $encryptedData = file_get_contents($filePath);
        
        // Decrypt the file content
        $encryptionKey = 'your-secret-key-1234567890123456'; // Must be the same key used for encryption
        $decodedData = base64_decode($encryptedData);
        $iv = substr($decodedData, 0, 16); // Extract the IV from the beginning
        $encryptedContent = substr($decodedData, 16); // Extract the encrypted data

        // Decrypt the content
        $decryptedData = openssl_decrypt($encryptedContent, 'AES-256-CBC', $encryptionKey, 0, $iv);

        if ($decryptedData !== false) {
            // Send the decrypted file to the browser
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            echo $decryptedData;
            exit;
        } else {
            echo "Error: Decryption failed!";
        }
    } else {
        echo "Error: File not found!";
    }
}
?>
