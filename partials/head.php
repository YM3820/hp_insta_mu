<?php
$siteName = is_string($settings['site_name'] ?? null) ? $settings['site_name'] : 'MOYEO';
$pageTitle = $pageTitle ?? $siteName;
$description = $description ?? '韓国のミュージシャンを中心に、Instagramの投稿を紹介するMOYEO。';
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= h($description) ?>">
  <?php if (!empty($noindex) || !empty($settings['preview'])): ?><meta name="robots" content="noindex, nofollow">
  <?php endif; ?>
  <meta name="theme-color" content="#FF5AA5">
  <title><?= h($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=IBM+Plex+Sans+JP:wght@400;700&family=IBM+Plex+Sans+KR:wght@400;700&display=swap">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/motion.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#main">本文へ移動</a>
  <?php if (!empty($settings['preview'])): ?>
    <div class="preview-notice" role="note">確認用の表示です。掲載許可を確認していない内容を含みます。</div>
  <?php endif; ?>
  <header class="site-header">
    <a class="brand" href="index.php" aria-label="<?= h($siteName) ?> トップ"><span lang="en"><?= h($siteName) ?></span></a>
    <nav class="site-nav" aria-label="メインナビゲーション">
      <a href="index.php#posts">投稿</a>
      <a href="index.php#artists">アーティスト</a>
      <a href="search.php">検索</a>
      <a href="about.php">掲載について</a>
    </nav>
  </header>
