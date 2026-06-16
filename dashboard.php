<?php
session_start();

// Auth check
if (!isset($_COOKIE['tf_user'])) {
    header('Location: index.php');
    exit;
}

$username  = $_COOKIE['tf_user'] ?? 'Guest';
$role      = $_COOKIE['tf_role'] ?? 'User';
$sessionTime = $_COOKIE['tf_session'] ?? date('H:i');

// Theme definitions
$themes = [
    'midnight-navy'     => ['name' => 'Midnight Navy',    'font' => 'Archivo Black',    'colors' => ['#1a1a2e','#e2c27d']],
    'crimson-editorial' => ['name' => 'Crimson Editorial', 'font' => 'Times New Roman',  'colors' => ['#c0392b','#f5e6d3']],
    'forest-sage'       => ['name' => 'Forest Sage',      'font' => 'Playfair Display', 'colors' => ['#2d6a4f','#b7e4c7']],
    'golden-dusk'       => ['name' => 'Golden Dusk',      'font' => 'Raleway',          'colors' => ['#e8a020','#3d2b1f']],
    'violet-deco'       => ['name' => 'Violet Deco',      'font' => 'Josefin Sans',     'colors' => ['#6c3483','#e8d5f5']],
    'coral-warmth'      => ['name' => 'Coral Warmth',     'font' => 'Poppins',          'colors' => ['#e74c3c','#ffeaa7']],
];

// Handle theme switch via cookie
if (isset($_GET['theme']) && array_key_exists($_GET['theme'], $themes)) {
    $newTheme = $_GET['theme'];
    setcookie('tf_theme', $newTheme, time() + 3600, '/');
    $_COOKIE['tf_theme'] = $newTheme;
    header('Location: dashboard.php');
    exit;
}

// Handle dark/light mode toggle
if (isset($_GET['mode'])) {
    $mode = $_GET['mode'] === 'light' ? 'light' : 'dark';
    setcookie('tf_mode', $mode, time() + 3600, '/');
    $_COOKIE['tf_mode'] = $mode;
    header('Location: dashboard.php');
    exit;
}

$activeTheme = $_COOKIE['tf_theme'] ?? 'midnight-navy';
$displayMode = $_COOKIE['tf_mode'] ?? 'dark';

// Calculate session duration
$sessionStart = strtotime($sessionTime);
$now = time();
$elapsed = max(0, $now - $sessionStart);
$mins = floor($elapsed / 60);
$secs = $elapsed % 60;
$sessionDisplay = $mins . ':' . str_pad($secs, 2, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $activeTheme; ?>" data-mode="<?php echo $displayMode; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThemeForge – Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Raleway:wght@400;700&family=Josefin+Sans:wght@400;700&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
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
        <a href="dashboard.php" class="nav-item nav-item--active">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="themes.php" class="nav-item">
            <span class="nav-icon">🖼️</span> Theme Gallery
        </a>
    </nav>

    <div class="sidebar-themes">
        <div class="nav-section-label">CHOOSE THEME</div>
        <?php foreach ($themes as $key => $theme): ?>
        <a href="dashboard.php?theme=<?php echo $key; ?>"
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
        <a href="dashboard.php?mode=<?php echo ($displayMode === 'dark') ? 'light' : 'dark'; ?>" class="mode-toggle">
            <?php echo ($displayMode === 'dark') ? '☀️ Light Mode' : '🌙 Dark Mode'; ?>
        </a>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">👤</div>
        <div class="user-info">
            <div class="user-name"><?php echo htmlspecialchars(ucfirst($username)); ?> User</div>
            <div class="user-role"><?php echo htmlspecialchars($role); ?></div>
        </div>
        <a href="logout.php" class="logout-btn" title="Logout">⇥</a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">
    <header class="topbar">
        <div class="topbar-left">
            <span class="topbar-icon">🖌️</span>
            <div>
                <div class="topbar-title">Theme Studio</div>
                <div class="topbar-sub">Welcome back, <?php echo htmlspecialchars(ucfirst($username)); ?> User</div>
            </div>
        </div>
        <div class="topbar-right">
            <span class="session-badge">⏱ Session: <?php echo $sessionDisplay; ?></span>
            <span class="logged-badge">✓ Logged</span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </header>

    <!-- Theme Preview Banner -->
    <section class="preview-section">
        <?php
        $t = $themes[$activeTheme];
        $themeName = $t['name'];
        $themeFont = $t['font'];
        $color1 = $t['colors'][0];
        $color2 = $t['colors'][1];
        ?>
        <div class="preview-theme-label">
            <span class="preview-badge" style="background:<?php echo $color1; ?>">
                <?php echo $themeName; ?>
            </span>
            <span class="preview-hint">← Pick a theme from the sidebar to update the banner theme.</span>
        </div>

        <div class="preview-banner" style="background:<?php echo $color2; ?>">
            <div class="preview-banner-image">
                <img src="assets/images/themeImage.jpg"
                     onerror="this.style.background='#888';this.removeAttribute('src')"
                     alt="Banner preview" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
            </div>
            <div class="preview-banner-content" style="font-family:'<?php echo $themeFont; ?>',serif">
                <span class="preview-tag" style="background:<?php echo $color1; ?>"><?php echo $themeName; ?></span>
                <p class="preview-label" style="color:<?php echo $color1; ?>">THEME PREVIEW</p>
                <h2 class="preview-heading" style="color:<?php echo $color1; ?>">Design with purpose</h2>
                <p class="preview-desc">See how this palette and typeface pair look together. Switch themes from the sidebar to compare instantly.</p>
                <a href="themes.php" class="btn-save-gallery" style="background:<?php echo $color1; ?>">
                    💾 Save to Gallery
                </a>
            </div>
        </div>
    </section>

    <!-- Upload snapshot section -->
    <section class="upload-section">
        <h3 class="upload-title">📷 Save Theme Snapshot</h3>
        <p class="upload-desc">Take a screenshot of the banner above, then upload it to save this theme look to your gallery. It'll be tagged automatically with the active theme name.</p>

        <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
            <input type="hidden" name="theme" value="<?php echo $activeTheme; ?>">
            <div class="upload-controls">
                <input type="file" name="snapshot" id="snapshot" accept=".jpg,.jpeg,.png,.gif,.webp" class="file-input">
                <label for="snapshot" class="file-label">Choose file</label>
                <span class="file-name" id="file-name-display">No file chosen</span>
                <button type="submit" class="btn-upload">☁️ Upload</button>
                <a href="themes.php" class="btn-view-gallery">🖼️ View Gallery</a>
            </div>
            <p class="upload-hint">ℹ️ JPG, PNG, GIF or WebP · Max 5 MB · Saved as
                <code><?php echo $activeTheme; ?>_[timestamp].ext</code>
            </p>
        </form>
    </section>
</main>

<script>
document.getElementById('snapshot').addEventListener('change', function(){
    const n = this.files[0] ? this.files[0].name : 'No file chosen';
    document.getElementById('file-name-display').textContent = n;
});
</script>
</body>
</html>
