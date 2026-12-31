<?php
declare(strict_types=1);

$settings = require __DIR__ . '/function/settings.php';
require __DIR__ . '/function/helpers.php';
$artists = visible_artists($settings);
$posts = array_slice(visible_posts($settings, $artists), 0, 6);
$siteName = is_string($settings['site_name'] ?? null) ? $settings['site_name'] : 'MOYEO';
$pageTitle = $siteName . '｜韓国ミュージシャンのInstagram';
$description = '韓国のミュージシャンを中心に、Instagramの投稿をひとつの場所で紹介します。';
require __DIR__ . '/partials/head.php';
?>
<main id="main">
  <section class="hero tone-azalea" aria-labelledby="page-title">
    <?php require __DIR__ . '/partials/hero-art.php'; ?>
    <h1 id="page-title">韓国ミュージシャンのInstagramを、<br>ひとつの場所で。</h1>
  </section>

  <section id="posts" class="home-posts" aria-labelledby="latest-posts-title">
    <h2 class="visually-hidden" id="latest-posts-title">最新の投稿</h2>
    <?php
      $postList = $posts;
      $wallArtists = $artists;
      $showPostArtist = true;
      $postEmptyMessage = '投稿を準備しています。';
      require __DIR__ . '/partials/post-wall.php';
    ?>
  </section>

  <section id="artists" class="artist-directory" aria-labelledby="artists-title">
    <div class="section-inner">
      <h2 id="artists-title">アーティスト</h2>
      <?php $searchValue = ''; $searchCompact = true; require __DIR__ . '/partials/search-form.php'; ?>
      <?php
        $initials = [];
        foreach ($artists as $artist) {
            if ($artist['initial'] !== '') $initials[$artist['initial']] = $artist['initial'];
        }
      ?>
      <?php if (count($artists) >= 8 && $initials !== []): ?>
        <nav class="initial-index" aria-label="ハングル頭文字から探す">
          <?php foreach ($initials as $initial): ?><a href="#initial-<?= h($initial) ?>" aria-label="<?= h($initial) ?>から始まるアーティスト" lang="ko"><?= h($initial) ?></a><?php endforeach; ?>
        </nav>
      <?php endif; ?>
      <?php if ($artists === []): ?>
        <p class="directory-empty">アーティストを準備しています。</p>
      <?php else: ?>
        <ul class="artist-list">
          <?php $seenInitials = []; foreach ($artists as $artist): ?>
            <li<?= $artist['initial'] !== '' && !isset($seenInitials[$artist['initial']]) ? ' id="initial-' . h($artist['initial']) . '"' : '' ?>>
              <?php if ($artist['initial'] !== '') $seenInitials[$artist['initial']] = true; ?>
              <?php $rowArtist = $artist; require __DIR__ . '/partials/artist-row.php'; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
