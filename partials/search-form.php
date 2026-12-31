<?php
$searchValue = is_string($searchValue ?? null) ? $searchValue : '';
$searchCompact = !empty($searchCompact);
?>
<form class="search-frame<?= $searchCompact ? ' search-frame-compact' : '' ?>" action="search.php" method="get" role="search">
  <label class="visually-hidden" for="q">アーティスト名やキーワード</label>
  <input id="q" type="search" name="q" maxlength="50" autocomplete="off" enterkeyhint="search" value="<?= h($searchValue) ?>">
  <button type="submit">検索</button>
</form>
