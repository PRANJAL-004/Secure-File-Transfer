<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'db.php';

// Check if file_id is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['file_id'])) {
    $file_id = intval($_POST['file_id']);

    // Fetch file information from the database
    $sql = "SELECT * FROM uploads WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $file_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $file = $result->fetch_assoc();
        $file_path = __DIR__ . '/uploads/' . $file['file_name'];

        // Delete the file from the server
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Delete the file record from the database
        $delete_sql = "DELETE FROM uploads WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $file_id);
        $delete_stmt->execute();

        $_SESSION['success_message'] = "File deleted successfully.";
    } else {
        $_SESSION['error_message'] = "File not found.";
    }
} else {
    $_SESSION['error_message'] = "Invalid request.";
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit;
?>
