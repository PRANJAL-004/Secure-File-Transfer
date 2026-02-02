<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';
include 'encryption.php'; // Include encryption functions

$uploadMessage = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $userId = $_SESSION['user_id'];
    $fileName = $_FILES['file']['name'];
    $tempPath = $_FILES['file']['tmp_name'];
    $uniqueFileName = uniqid() . '_' . $fileName;
    $filePath = 'uploads/' . $uniqueFileName;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if (is_writable('uploads')) {
        $encryptedData = encryptFile($tempPath);
        if ($encryptedData !== false && file_put_contents($filePath, $encryptedData)) {
            $sql = "INSERT INTO uploads (user_id, file_name, file_path) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $userId, $fileName, $filePath);

            if ($stmt->execute()) {
                $uploadMessage = "File uploaded and encrypted successfully!";
                $_SESSION['success_message'] = $uploadMessage;
            } else {
                $uploadMessage = "Database error: " . $stmt->error;
                $_SESSION['error_message'] = $uploadMessage;
            }
            $stmt->close();
        } else {
            $uploadMessage = "Failed to encrypt and upload file.";
            $_SESSION['error_message'] = $uploadMessage;
        }
    } else {
        $uploadMessage = "The 'uploads' directory is not writable.";
        $_SESSION['error_message'] = $uploadMessage;
    }
}

$sql = "SELECT * FROM uploads WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-danger:hover {
            background-color: #e60000;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Secure File Transfer</h1>

        <!-- Display success/error message -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success_message']; ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php elseif (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error_message']; ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <!-- File upload form -->
        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="text-center mb-4">
            <input type="file" name="file" required class="form-control mb-2">
            <button type="submit" class="btn btn-dark">Upload & Encrypt</button>
        </form>
        
        <h2>Uploaded Files</h2>
        <table class="table table-bordered">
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
                        <td colspan="2">No files uploaded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
