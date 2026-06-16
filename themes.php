<?php
session_start();

if (!isset($_COOKIE['tf_user'])) {
    header('Location: index.php');
    exit;
}

$username    = $_COOKIE['tf_user'] ?? 'Guest';
$activeTheme = $_COOKIE['tf_theme'] ?? 'midnight-navy';
$displayMode = $_COOKIE['tf_mode'] ?? 'dark';

$themes = [
    'midnight-navy'     => ['name' => 'Midnight Navy',    'font' => 'Archivo Black',    'colors' => ['#1a1a2e','#e2c27d']],
    'crimson-editorial' => ['name' => 'Crimson Editorial', 'font' => 'Times New Roman',  'colors' => ['#c0392b','#f5e6d3']],
    'forest-sage'       => ['name' => 'Forest Sage',      'font' => 'Playfair Display', 'colors' => ['#2d6a4f','#b7e4c7']],
    'golden-dusk'       => ['name' => 'Golden Dusk',      'font' => 'Raleway',          'colors' => ['#e8a020','#3d2b1f']],
    'violet-deco'       => ['name' => 'Violet Deco',      'font' => 'Josefin Sans',     'colors' => ['#6c3483','#e8d5f5']],
    'coral-warmth'      => ['name' => 'Coral Warmth',     'font' => 'Poppins',          'colors' => ['#e74c3c','#ffeaa7']],
];

// Handle theme switch
if (isset($_GET['theme']) && array_key_exists($_GET['theme'], $themes)) {
    setcookie('tf_theme', $_GET['theme'], time() + 3600, '/');
    $_COOKIE['tf_theme'] = $_GET['theme'];
    $activeTheme = $_GET['theme'];
    header('Location: themes.php');
    exit;
}

// Read uploaded files from uploads directory
$uploadDir = __DIR__ . '/uploads/';
$images = [];

if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            // Extract theme name from filename (format: theme-name_timestamp.ext)
            $parts = explode('_', $file);
            $themeKey = $parts[0] ?? 'unknown';
            $themeName = $themes[$themeKey]['name'] ?? ucwords(str_replace('-', ' ', $themeKey));
            $themeColor = $themes[$themeKey]['colors'][0] ?? '#7c3aed';

            $modTime = filemtime($uploadDir . $file);
            $images[] = [
                'file'       => $file,
                'path'       => 'uploads/' . $file,
                'theme_key'  => $themeKey,
                'theme_name' => $themeName,
                'color'      => $themeColor,
                'date'       => date('M j, Y · g:i a', $modTime),
                'timestamp'  => $modTime,
            ];
        }
    }
    // Sort newest first
    usort($images, fn($a, $b) => $b['timestamp'] - $a['timestamp']);
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $activeTheme; ?>" data-mode="<?php echo $displayMode; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemeForge – Theme Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="dashboard-body">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-avatar">🎨</div>
        <div>
            <div class="brand-name">ThemeForge</div>
            <div class="brand-sub">Design Lab</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">NAVIGATION</div>
        <a href="dashboard.php" class="nav-item">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="themes.php" class="nav-item nav-item--active">
            <span class="nav-icon">🖼️</span> Theme Gallery
        </a>
    </nav>

    <div class="sidebar-themes">
        <div class="nav-section-label">CHOOSE THEME</div>
        <?php foreach ($themes as $key => $theme): ?>
        <a href="themes.php?theme=<?php echo $key; ?>"
           class="theme-item <?php echo ($activeTheme === $key) ? 'theme-item--active' : ''; ?>">
            <div class="theme-swatch">
                <span style="background:<?php echo $theme['colors'][0]; ?>"></span>
                <span style="background:<?php echo $theme['colors'][1]; ?>"></span>
            </div>
            <div class="theme-info">
                <div class="theme-name"><?php echo $theme['name']; ?></div>
                <div class="theme-font"><?php echo $theme['font']; ?></div>
            </div>
            <?php if ($activeTheme === $key): ?>
            <span class="theme-check">✓</span>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>

    <div class="sidebar-mode">
        <a href="themes.php?mode=<?php echo ($displayMode==='dark')?'light':'dark'; ?>" class="mode-toggle">
            <?php echo ($displayMode==='dark') ? '☀️ Light Mode' : '🌙 Dark Mode'; ?>
        </a>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">👤</div>
        <div class="user-info">
            <div class="user-name"><?php echo htmlspecialchars(ucfirst($username)); ?> User</div>
            <div class="user-role"><?php echo htmlspecialchars($_COOKIE['tf_role'] ?? 'User'); ?></div>
        </div>
        <a href="logout.php" class="logout-btn" title="Logout">⇥</a>
    </div>
</aside>

<!-- MAIN -->
<main class="main-content">
    <header class="topbar">
        <div class="topbar-left">
            <span class="topbar-icon">🖼️</span>
            <div>
                <div class="topbar-title">Theme Gallery</div>
                <div class="topbar-sub"><?php echo count($images); ?> saved theme snapshot<?php echo count($images) !== 1 ? 's' : ''; ?></div>
            </div>
        </div>
        <div class="topbar-right">
            <span class="session-badge">⏱ Session: <?php echo $_COOKIE['tf_session'] ?? '--:--'; ?></span>
            <a href="dashboard.php" class="btn-back-studio">← Back to Studio</a>
        </div>
    </header>

    <!-- Gallery Grid -->
    <section class="gallery-section">
        <?php if (empty($images)): ?>
        <div class="gallery-empty">
            <div class="empty-icon">🖼️</div>
            <h3>No snapshots yet</h3>
            <p>Go to the <a href="dashboard.php">Theme Studio</a>, pick a theme, take a screenshot and upload it here.</p>
        </div>
        <?php else: ?>
        <div class="gallery-grid">
            <?php foreach ($images as $img): ?>
            <div class="gallery-card">
                <div class="card-image-wrap">
                    <img src="<?php echo htmlspecialchars($img['path']); ?>"
                         alt="<?php echo htmlspecialchars($img['theme_name']); ?> snapshot"
                         class="card-image">
                    <span class="card-badge" style="background:<?php echo $img['color']; ?>">
                        <?php echo htmlspecialchars($img['theme_name']); ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="card-swatches">
                        <?php if (isset($themes[$img['theme_key']])): ?>
                        <span class="swatch-dot" style="background:<?php echo $themes[$img['theme_key']]['colors'][0]; ?>"></span>
                        <span class="swatch-dot" style="background:<?php echo $themes[$img['theme_key']]['colors'][1]; ?>"></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-theme-name"><?php echo htmlspecialchars($img['theme_name']); ?></div>
                    <div class="card-date">🕒 <?php echo $img['date']; ?></div>
                    <div class="card-filename"><?php echo htmlspecialchars($img['file']); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>
