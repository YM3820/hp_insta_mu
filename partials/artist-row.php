<?php
$rowArtist = $rowArtist ?? [];
$rowId = (string) ($rowArtist['id'] ?? '');
$rowName = artist_display_name($rowArtist);
?>
<a class="artist-row tone-<?= h(tone_name($rowArtist['tone'] ?? 'lemon')) ?>" id="artist-<?= h($rowId) ?>" href="artist.php?id=<?= rawurlencode($rowId) ?>">
  <span class="artist-row-name" style="view-transition-name:artist-<?= h($rowId) ?>" lang="<?= $rowArtist['name_ko'] !== '' ? 'ko' : 'en' ?>"><?= h($rowName) ?></span>
  <span class="artist-row-detail">
    <svg class="eq" viewBox="0 0 40 32" aria-hidden="true">
      <rect style="--i:0" x="0" width="5" height="32"/><rect style="--i:1" x="8" width="5" height="32"/><rect style="--i:2" x="16" width="5" height="32"/><rect style="--i:3" x="24" width="5" height="32"/><rect style="--i:4" x="32" width="5" height="32"/>
    </svg>
    <span class="artist-row-meta"><?= h($rowArtist['reading']) ?><?php if ($rowArtist['type'] !== ''): ?>／<?= h($rowArtist['type']) ?><?php endif; ?></span>
  </span>
</a>
