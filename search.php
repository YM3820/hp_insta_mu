<?php
declare(strict_types=1);

$settings = require __DIR__ . '/function/settings.php';
require __DIR__ . '/function/helpers.php';
$artists = visible_artists($settings);
$posts = visible_posts($settings, $artists);
$rawQuery = $_GET['q'] ?? '';
$query = is_string($rawQuery) ? mb_substr(mb_scrub($rawQuery, 'UTF-8'), 0, 50, 'UTF-8') : '';
$terms = search_terms($query);
$siteName = is_string($settings['site_name'] ?? null) ? $settings['site_name'] : 'MOYEO';
$pageTitle = $query !== '' && $terms !== [] ? '「' . $query . '」の検索結果｜' . $siteName : '検索｜' . $siteName;
$description = 'アーティスト名やキーワードから、MOYEOに掲載された韓国ミュージシャンの投稿を検索できます。';
$noindex = true;
$matchingArtists = [];
$matchingPosts = [];
if ($terms !== []) {
    foreach ($artists as $id => $artist) {
        if (search_matches($terms, artist_search_fields($artist), $artist['name_ko'])) {
            $matchingArtists[$id] = $artist;
        }
    }
    foreach ($posts as $post) {
        $artist = $artists[$post['artist_id']];
        $fields = array_merge(artist_search_fields($artist), [$post['type'], $post['title']], $post['tags']);
        if (search_matches($terms, $fields, $artist['name_ko'])) {
            $matchingPosts[] = $post;
        }
    }
}
$totalPostMatches = count($matchingPosts);
$matchingPosts = array_slice($matchingPosts, 0, 24);
$tags = popular_tags($posts);
require __DIR__ . '/partials/head.php';
?>
<main id="main">
  <section class="search-hero tone-azalea">
    <div class="search-hero-inner">
      <h1>投稿とアーティストを探す</h1>
      <?php $searchValue = $query; $searchCompact = false; require __DIR__ . '/partials/search-form.php'; ?>
      <?php if ($tags !== []): ?>
        <nav class="tag-links" aria-label="人気のキーワード">
          <?php foreach ($tags as $tag): ?><a href="search.php?q=<?= rawurlencode($tag) ?>"><?= h($tag) ?></a><?php endforeach; ?>
        </nav>
      <?php endif; ?>
    </div>
  </section>
  <?php if ($terms !== []): ?>
    <?php if ($matchingArtists !== [] || $matchingPosts !== []): ?>
      <section class="search-summary section-inner" aria-labelledby="search-results-title">
        <h2 id="search-results-title">「<span class="query-wrap"><?= h($query) ?></span>」の検索結果</h2>
        <p class="result-count">アーティスト<?= count($matchingArtists) ?>組<br>投稿<?= $totalPostMatches ?>件</p>
        <?php if ($totalPostMatches > 24): ?><p class="result-limit">新しい24件を表示しています。言葉を追加すると絞り込めます。</p><?php endif; ?>
      </section>
      <?php if ($matchingArtists !== []): ?>
        <section class="search-artists" aria-labelledby="search-artists-title">
          <h3 class="visually-hidden" id="search-artists-title">該当するアーティスト</h3>
          <ul class="artist-list search-artist-list">
            <?php foreach ($matchingArtists as $artist): ?><li><?php $rowArtist = $artist; require __DIR__ . '/partials/artist-row.php'; ?></li><?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>
      <?php if ($matchingPosts !== []): ?>
        <section class="search-posts" aria-labelledby="search-posts-title">
          <h3 class="visually-hidden" id="search-posts-title">該当する投稿</h3>
          <?php $postList = $matchingPosts; $wallArtists = $artists; $showPostArtist = true; $postEmptyMessage = ''; require __DIR__ . '/partials/post-wall.php'; ?>
        </section>
      <?php endif; ?>
    <?php else: ?>
      <section class="search-no-results section-inner" aria-labelledby="no-results-title">
        <div class="lost-wrap"><?php require __DIR__ . '/partials/lost-mark.php'; ?></div>
        <h2 id="no-results-title">「<span class="query-wrap"><?= h($query) ?></span>」に合う投稿やアーティストはありませんでした。</h2>
        <p>別の表記や、短い言葉でお試しください。</p>
        <a class="text-link" href="index.php#artists">アーティスト一覧を見る</a>
      </section>
    <?php endif; ?>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
