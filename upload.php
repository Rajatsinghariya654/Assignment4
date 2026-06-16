<?php
session_start();

if (!isset($_COOKIE['tf_user'])) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['snapshot'])) {
    $file      = $_FILES['snapshot'];
    $theme     = preg_replace('/[^a-z0-9\-]/', '', $_POST['theme'] ?? 'unknown');
    $uploadDir = __DIR__ . '/uploads/';

    // Validate
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload failed. Please try again.';
    } elseif (!in_array($file['type'], $allowed)) {
        $error = 'Invalid file type. Only JPG, PNG, GIF, WebP allowed.';
    } elseif ($file['size'] > $maxSize) {
        $error = 'File too large. Max size is 5MB.';
    } else {
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $theme . '_' . time() . '.' . strtolower($ext);
        $dest     = $uploadDir . $filename;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $success = $filename;
        } else {
            $error = 'Could not save file. Check server permissions.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-mode="<?php echo $_COOKIE['tf_mode'] ?? 'dark'; ?>">
<head>
    <meta charset="UTF-8">
    <title>ThemeForge – Upload</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="dashboard-body" style="display:flex;align-items:center;justify-content:center;min-height:100vh;">
<div style="background:var(--card-bg);border-radius:16px;padding:2rem;max-width:480px;width:100%;text-align:center;box-shadow:0 8px 32px rgba(0,0,0,0.4);">
    <?php if ($error): ?>
        <div style="color:#e74c3c;font-size:2rem;margin-bottom:1rem;">❌</div>
        <h2 style="color:#e74c3c;">Upload Failed</h2>
        <p><?php echo htmlspecialchars($error); ?></p>
        <a href="dashboard.php" class="btn-upload" style="display:inline-block;margin-top:1rem;">← Back to Studio</a>
    <?php elseif ($success): ?>
        <div style="font-size:2rem;margin-bottom:1rem;">✅</div>
        <h2 style="color:#2d6a4f;">Snapshot Saved!</h2>
        <p>File saved as: <code><?php echo htmlspecialchars($success); ?></code></p>
        <div style="display:flex;gap:1rem;justify-content:center;margin-top:1.5rem;">
            <a href="dashboard.php" class="btn-upload">← Back to Studio</a>
            <a href="themes.php" class="btn-view-gallery">🖼️ View Gallery</a>
        </div>
    <?php else: ?>
        <p>Invalid request.</p>
        <a href="dashboard.php" class="btn-upload">← Back</a>
    <?php endif; ?>
</div>
</body>
</html>
