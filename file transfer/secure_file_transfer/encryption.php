<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$uploadMessage = '';

// Encrypt File Function
function encryptFile($filePath) {
    $encryptionKey = 'your-secret-key-1234567890123456'; // Must be 16, 24, or 32 bytes for AES-256
    $iv = openssl_random_pseudo_bytes(16); // Generate a secure IV

    // Read file content
    $data = file_get_contents($filePath);
    if ($data === false) {
        return false;
    }

    // Encrypt data using AES-256-CBC
    $encryptedData = openssl_encrypt($data, 'AES-256-CBC', $encryptionKey, 0, $iv);

    // Ensure encryption was successful
    if ($encryptedData === false) {
        return false;
    }

    // Store IV with the encrypted data (needed for decryption)
    return base64_encode($iv . $encryptedData);
}

// Handle File Upload & Encryption
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $fileName = $_FILES['file']['name'];
    $tempPath = $_FILES['file']['tmp_name'];
    $uniqueFileName = uniqid() . '_' . $fileName;
    $filePath = 'uploads/' . $uniqueFileName;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if (is_writable('uploads')) {
        // Encrypt the file content before saving
        $encryptedData = encryptFile($tempPath);
        if ($encryptedData !== false && file_put_contents($filePath, $encryptedData)) {
            $stmt = $conn->prepare("INSERT INTO uploads (user_id, file_name, file_path) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $userId, $fileName, $filePath);
            
            if ($stmt->execute()) {
                $uploadMessage = "File uploaded and encrypted successfully!";
            } else {
                $uploadMessage = "Database error: " . $conn->error;
            }
            $stmt->close();
        } else {
            $uploadMessage = "Failed to encrypt and upload file.";
        }
    } else {
        $uploadMessage = "The 'uploads' directory is not writable.";
    }
}

// Fetch uploaded files securely
$stmt = $conn->prepare("SELECT id, file_name, file_path FROM uploads WHERE user_id = ?");
$stmt->bind_param("s", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Transfer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Secure File Transfer</h1>
        
        <!-- File Upload Form -->
        <form action="dashboard.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="file" class="form-label">Select a file to upload</label>
                <input type="file" name="file" id="file" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark">Upload & Encrypt</button>
        </form>

        <!-- Display Upload Message -->
        <?php if (!empty($uploadMessage)): ?>
            <div class="alert alert-info mt-3">
                <strong>Notice:</strong> <?php echo addslashes($uploadMessage); ?>
            </div>
        <?php endif; ?>

        <!-- File List -->
        <h2 class="mt-4">Uploaded Files</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                            <td>
                                <a href="download.php?file=<?php echo urlencode($row['file_path']); ?>" class="btn btn-primary">Download & Decrypt</a>
                                <form action="delete.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="file_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="text-center">No files uploaded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
