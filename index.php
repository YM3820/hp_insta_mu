<?php
declare(strict_types=1);

$settings = require __DIR__ . '/function/settings.php';
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Instagramの投稿をまとめて表示します。">
  <title><?= $escape($settings['site_name']) ?></title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php" aria-label="<?= $escape($settings['site_name']) ?> トップ">
      <span class="brand-mark" aria-hidden="true">◎</span>
      <span><?= $escape($settings['site_name']) ?></span>
    </a>
    <span class="header-note">日々の投稿をお届けします</span>
  </header>

  <main class="page-content">
    <section class="intro" aria-labelledby="page-title">
      <p class="eyebrow">INSTAGRAM FEED</p>
      <h1 id="page-title">Instagramの投稿</h1>
      <p class="intro-copy">気になる投稿をここからご覧いただけます。</p>
    </section>

    <section class="post-grid" aria-label="Instagram投稿一覧">
      <?php foreach ($settings['posts'] as $post): ?>
        <article class="post-card">
          <div class="post-card-heading">
            <span class="post-type"><?= $escape($post['type']) ?></span>
            <span class="post-account"><?= $escape($post['account']) ?></span>
          </div>
          <blockquote
            class="instagram-media"
            data-instgrm-captioned
            data-instgrm-permalink="<?= $escape($post['url']) ?>"
            data-instgrm-version="14">
            <a class="embed-link" href="<?= $escape($post['url']) ?>" target="_blank" rel="noopener noreferrer">
              Instagramで投稿を見る
            </a>
          </blockquote>
          <p class="embed-status" role="status">Instagramの投稿を読み込んでいます…</p>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <footer class="site-footer">
    <span>投稿の表示にはInstagramの埋め込み機能を使用しています。</span>
  </footer>
</body>
</html>
