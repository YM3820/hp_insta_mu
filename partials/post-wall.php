<?php
$postList = is_array($postList ?? null) ? $postList : [];
$wallArtists = is_array($wallArtists ?? null) ? $wallArtists : [];
$showPostArtist = !array_key_exists('showPostArtist', get_defined_vars()) || $showPostArtist;
$postEmptyMessage = is_string($postEmptyMessage ?? null) ? $postEmptyMessage : '投稿を準備しています。';
$postCountClass = min(6, count($postList));
?>
<div class="post-wall post-count-<?= $postCountClass ?>">
  <?php if ($postList === []): ?>
    <div class="post-empty tone-lemon"><?= h($postEmptyMessage) ?></div>
  <?php else: ?>
    <?php foreach ($postList as $post): ?>
      <?php
        $postArtist = $wallArtists[$post['artist_id']] ?? null;
        if (!is_array($postArtist)) continue;
        $isCheck = $post['artist_id'] === 'check';
      ?>
      <article class="post-cell tone-<?= h(tone_name($postArtist['tone'] ?? 'lemon')) ?><?= $isCheck ? ' post-cell-check' : '' ?>">
        <div class="post-heading">
          <?php if ($showPostArtist): ?>
            <div class="post-artist-line">
              <a class="post-artist-name" href="artist.php?id=<?= rawurlencode($post['artist_id']) ?>" lang="<?= $postArtist['name_ko'] !== '' ? 'ko' : 'en' ?>"><?= h(artist_display_name($postArtist)) ?></a>
              <?= jamo_line((string) $postArtist['initial']) ?>
            </div>
            <p class="post-meta"><span><?= h($postArtist['reading']) ?></span><span><?= h($post['type']) ?></span></p>
            <?php if ($isCheck): ?><p class="preview-data-label">アーティスト未設定｜確認用データ</p><?php endif; ?>
          <?php else: ?>
            <p class="post-meta"><span><?= h($post['type']) ?></span><?php if ($post['posted_at'] !== ''): ?><time datetime="<?= h($post['posted_at']) ?>"><?= h(str_replace('-', '.', $post['posted_at'])) ?></time><?php endif; ?></p>
          <?php endif; ?>
          <?php if ($post['title'] !== ''): ?><p class="post-title"><?= h($post['title']) ?></p><?php endif; ?>
        </div>
        <div class="embed-wrap">
          <blockquote class="js-embed" data-instgrm-permalink="<?= h($post['url']) ?>" data-instgrm-version="14">
            <a class="embed-link" href="<?= h($post['url']) ?>" target="_blank" rel="noopener noreferrer">Instagramで投稿を見る<span class="visually-hidden">（新しいタブで開きます）</span></a>
          </blockquote>
        </div>
        <a class="instagram-link" href="<?= h($post['url']) ?>" target="_blank" rel="noopener noreferrer">Instagramで見る<span aria-hidden="true"> ↗</span><span class="visually-hidden">（新しいタブで開きます）</span></a>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
