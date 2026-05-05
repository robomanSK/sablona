<?php
session_start();

require_once __DIR__ . '/../functions.php';

$pageKey   = $pageKey   ?? pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);
$pageTitle = getPageTitle($pageKey, $pageTitle ?? 'Moja stránka');
$extraCss  = $extraCss  ?? [];
$activePage = $activePage ?? '';

// Detekcia temy z GET parametra alebo session
$theme = $_GET['theme'] ?? $_SESSION['theme'] ?? 'light';
if (in_array($theme, ['light', 'dark'])) {
    $_SESSION['theme'] = $theme;
} else {
    $theme = 'light';
    $_SESSION['theme'] = 'light';
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/theme.css">
    <?php foreach ($extraCss as $css): ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css); ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="theme-<?php echo htmlspecialchars($theme); ?>">
    <header class="container main-header">
        <div class="logo-holder">
          <a href="index.php">
            <img src="img/logo.png" height="40">
          </a>
        </div>
      <nav class="main-nav">
        <ul class="main-menu" id="main-menu">
            <li><a href="index.php" <?php echo $activePage === 'domov' ? 'class="active"' : ''; ?>>Domov</a></li>
            <li><a href="portfolio.php" <?php echo $activePage === 'portfolio' ? 'class="active"' : ''; ?>>Portfólio</a></li>
            <li><a href="qna.php" <?php echo $activePage === 'qna' ? 'class="active"' : ''; ?>>Q&A</a></li>
            <li><a href="kontakt.php" <?php echo $activePage === 'kontakt' ? 'class="active"' : ''; ?>>Kontakt</a></li>
        </ul>
        <div class="theme-toggle">
            <a href="?theme=<?php echo $theme === 'light' ? 'dark' : 'light'; ?>" title="Prepnúť tému" class="theme-btn">
                <i class="fa fa-<?php echo $theme === 'light' ? 'moon' : 'sun'; ?>-o"></i>
            </a>
        </div>
        <a class="hamburger" id="hamburger">
            <i class="fa fa-bars"></i>
        </a>
      </nav>
    </header>
