<?php
declare(strict_types=1);

$settings = require __DIR__ . '/function/settings.php';
require __DIR__ . '/function/helpers.php';
$artists = visible_artists($settings);
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$artist = $artists[$id] ?? null;
$siteName = is_string($settings['site_name'] ?? null) ? $settings['site_name'] : 'MOYEO';
if (!is_array($artist)) {
    http_response_code(404);
    $pageTitle = 'アーティストが見つかりません｜' . $siteName;
    $description = 'お探しのアーティストページは見つかりませんでした。';
    require __DIR__ . '/partials/head.php';
    ?>
    <main id="main" class="not-found section-inner">
      <h1>このアーティストのページは見つかりませんでした。</h1>
      <a class="text-link" href="index.php#artists">アーティスト一覧へ戻る</a>
    </main>
    <?php require __DIR__ . '/partials/footer.php';
    exit;
}

$allPosts = visible_posts($settings, $artists);
$artistPosts = array_values(array_filter($allPosts, static fn (array $post): bool => $post['artist_id'] === $id));
$artistName = artist_display_name($artist);
$pageTitle = ($artist['name_ko'] !== '' ? $artist['name_ko'] . '（' . $artist['reading'] . '）' : $artist['name_en']) . '｜' . $siteName;
$description = $artist['reading'] . 'の投稿とプロフィール。' . $siteName . 'でInstagramの投稿をご覧いただけます。';
$artistKeys = array_keys($artists);
$artistIndex = array_search($id, $artistKeys, true);
$nextArtist = count($artistKeys) > 1 ? $artists[$artistKeys[((int) $artistIndex + 1) % count($artistKeys)]] : null;
$profileUrl = instagram_profile_url($artist['instagram_url']);
require __DIR__ . '/partials/head.php';
?>
<main id="main">
  <section class="artist-hero tone-<?= h($artist['tone']) ?>">
    <div class="artist-hero-inner">
      <h1 class="artist-name<?= artist_name_length($artist) > 12 ? ' artist-name-long' : '' ?>" lang="<?= $artist['name_ko'] !== '' ? 'ko' : 'en' ?>" style="--len:<?= h(number_format(artist_name_length($artist), 1, '.', '')) ?>;view-transition-name:artist-<?= h($id) ?>"><?= h($artistName) ?></h1>
      <svg class="wave" viewBox="0 0 480 100" preserveAspectRatio="none" aria-hidden="true">
        <?php foreach (waveform_bars($id) as $i => $height): ?>
          <rect style="--i:<?= $i ?>" x="<?= $i * 10 + 2 ?>" y="<?= (100 - $height) / 2 ?>" width="6" height="<?= $height ?>"/>
        <?php endforeach; ?>
      </svg>
      <div class="artist-info">
        <div class="artist-bio">
          <?php if ($artist['reading'] !== ''): ?><p class="artist-reading"><?= h($artist['reading']) ?><?php if ($artist['name_en'] !== ''): ?> <span lang="en">/ <?= h($artist['name_en']) ?></span><?php endif; ?></p><?php endif; ?>
          <?php if ($artist['type'] !== '' || $artist['label'] !== ''): ?><p class="artist-affiliation"><?php if ($artist['type'] !== ''): ?><?= h($artist['type']) ?><?php endif; ?><?php if ($artist['label'] !== ''): ?><?php if ($artist['type'] !== ''): ?>　<?php endif; ?><?= h($artist['label']) ?><?php endif; ?></p><?php endif; ?>
          <?php if ($artist['bio'] !== ''): ?><p class="artist-description"><?= nl2br(h($artist['bio'])) ?></p><?php endif; ?>
        </div>
        <?php if ($profileUrl !== null): ?><a class="instagram-button" href="<?= h($profileUrl) ?>" target="_blank" rel="noopener noreferrer">Instagramを開く<span aria-hidden="true"> ↗</span><span class="visually-hidden">（新しいタブで開きます）</span></a><?php endif; ?>
      </div>
    </div>
  </section>
  <section class="artist-posts" aria-labelledby="artist-posts-title">
    <div class="visually-hidden"><h2 id="artist-posts-title"><?= h($artistName) ?>の投稿</h2></div>
    <?php
      $postList = $artistPosts;
      $wallArtists = $artists;
      $showPostArtist = false;
      $postEmptyMessage = '投稿を準備しています。Instagramでは最新の投稿をご覧いただけます。';
      require __DIR__ . '/partials/post-wall.php';
    ?>
  </section>
  <?php if (is_array($nextArtist)): ?>
    <a class="next-artist tone-<?= h($nextArtist['tone']) ?>" href="artist.php?id=<?= rawurlencode($nextArtist['id']) ?>">
      <span class="next-artist-label">次のアーティスト</span>
      <span class="next-artist-name" lang="<?= $nextArtist['name_ko'] !== '' ? 'ko' : 'en' ?>" style="view-transition-name:artist-<?= h($nextArtist['id']) ?>"><?= h(artist_display_name($nextArtist)) ?></span>
      <span class="next-artist-arrow" aria-hidden="true">↗</span>
    </a>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
