<?php
declare(strict_types=1);

$settings = require __DIR__ . '/function/settings.php';
require __DIR__ . '/function/helpers.php';
$siteName = is_string($settings['site_name'] ?? null) ? $settings['site_name'] : 'MOYEO';
$pageTitle = '掲載について｜' . $siteName;
$description = 'MOYEOの掲載方針、掲載の取り下げ、Instagramの埋め込みについて。';
$email = is_string($settings['contact_email'] ?? null) && filter_var($settings['contact_email'], FILTER_VALIDATE_EMAIL) ? $settings['contact_email'] : '';
require __DIR__ . '/partials/head.php';
?>
<main id="main" class="about-page section-inner">
  <h1>掲載について</h1>
  <?php if (!empty($settings['preview'])): ?>
    <p>このサイトは、韓国のミュージシャンを中心にInstagramの投稿を紹介するための確認用サイトです。現在表示しているアーティスト名や投稿は、レイアウト確認用のサンプルです。</p>
  <?php else: ?>
    <p>このサイトは、韓国のミュージシャンを中心に、Instagramの投稿を紹介しています。投稿は、アーティスト本人または所属事務所の許可を確認したうえで掲載しています。</p>
  <?php endif; ?>

  <section aria-labelledby="removal-title">
    <h2 id="removal-title">掲載の取り下げ</h2>
    <p>掲載をやめたい場合は、対象の投稿のURLを添えてご連絡ください。</p>
    <p><?php if ($email !== ''): ?><a href="mailto:<?= h($email) ?>"><?= h($email) ?></a><?php else: ?>連絡先は準備中です。<?php endif; ?></p>
  </section>

  <section aria-labelledby="embed-title">
    <h2 id="embed-title">Instagramの埋め込みについて</h2>
    <p>投稿の表示にはInstagramの埋め込み機能を使っています。投稿を表示すると、お使いの端末からInstagramへ通信が行われます。文字の表示にはGoogle Fontsを使っています。</p>
  </section>

  <p class="independent-note">このサイトはInstagramおよびMetaが運営するものではありません。</p>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
