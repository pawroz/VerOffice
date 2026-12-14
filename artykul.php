<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$article = is_string($slug) ? get_article($slug) : null;

$isHome = false;
$activeStaticNav = 'blog';

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Nie znaleziono artykułu | ' . FIRM_LAWYER_NAME . ' ' . FIRM_LABEL;
    $pageDescription = SITE_DESCRIPTION;
    $canonicalUrl = SITE_URL . '/blog';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="article-notfound">
      <div class="article-notfound-wrap">
        <h1 class="section-title">Nie znaleziono artykułu</h1>
        <div class="divider-gold"></div>
        <p class="about-bio">Szukany artykuł nie istnieje albo został przeniesiony.</p>
        <a href="/blog" class="btn-outline">← Wróć do bloga</a>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $article['title'] . ' | Blog — ' . FIRM_LAWYER_NAME . ' ' . FIRM_LABEL;
$pageDescription = $article['excerpt'];
$canonicalUrl = SITE_URL . '/blog/' . rawurlencode($article['slug']);
$ogType = 'article';

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $article['title'],
    'description' => $article['excerpt'],
    'datePublished' => $article['date'],
    'author' => ['@type' => 'Person', 'name' => FIRM_LAWYER_NAME],
    'publisher' => ['@type' => 'Organization', 'name' => FIRM_LAWYER_NAME . ' ' . FIRM_LABEL],
    'mainEntityOfPage' => $canonicalUrl,
];
$ogImage = !empty($article['image']) ? SITE_URL . '/assets/img/' . $article['image'] . '.jpg' : null;
if ($ogImage) {
    $jsonLd['image'] = $ogImage;
}
$jsonLdEncoded = str_replace('</', '<\/', json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
$extraHead = '<script type="application/ld+json">' . $jsonLdEncoded . '</script>';
if ($ogImage) {
    $extraHead .= "\n" . '<meta property="og:image" content="' . h($ogImage) . '">'
        . "\n" . '<meta property="og:image:width" content="1200">'
        . "\n" . '<meta property="og:image:height" content="675">';
}

require __DIR__ . '/includes/header.php';
?>

<section class="article">
  <div class="article-wrap">
    <a href="/blog" class="link-underline">← Wróć do bloga</a>

    <div class="article-meta article-meta--lg" data-reveal>
      <span class="article-meta-category"><?= h($article['category']) ?></span>
      <span class="article-meta-dot">·</span>
      <span class="article-meta-date"><?= h(format_date_pl($article['date'])) ?></span>
    </div>
    <h1 class="article-title" data-reveal><?= h($article['title']) ?></h1>
    <p class="article-author" data-reveal>Autor: <?= h(FIRM_LAWYER_NAME) ?></p>

    <div class="article-thumb" data-reveal data-reveal-delay="80">
      <?= render_article_image($article, false) ?>
    </div>

    <div class="article-body" data-reveal data-reveal-delay="120">
      <?php foreach ($article['body'] as $block): ?>
        <?php if (is_string($block)): ?>
          <p><?= h($block) ?></p>
        <?php elseif (isset($block['h2'])): ?>
          <h2><?= h($block['h2']) ?></h2>
        <?php elseif (isset($block['table'])): ?>
          <div class="article-table-wrap">
            <table class="article-table">
              <thead>
                <tr>
                  <?php foreach ($block['table']['head'] as $cell): ?>
                    <th scope="col"><?= h($cell) ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($block['table']['rows'] as $row): ?>
                  <tr>
                    <?php foreach ($row as $i => $cell): ?>
                      <?php if ($i === 0): ?><th scope="row"><?= h($cell) ?></th><?php else: ?><td><?= h($cell) ?></td><?php endif; ?>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php elseif (isset($block['note'])): ?>
          <p class="article-note"><?= h($block['note']) ?></p>
        <?php elseif (isset($block['h3'])): ?>
          <h3><?= h($block['h3']) ?></h3>
        <?php elseif (isset($block['list'])): ?>
          <?php $__tag = empty($block['ordered']) ? 'ul' : 'ol'; ?>
          <<?= $__tag ?>>
            <?php foreach ($block['list'] as $item): ?>
              <li><?= h($item) ?></li>
            <?php endforeach; ?>
          </<?= $__tag ?>>
        <?php elseif (isset($block['box'])): ?>
          <div class="article-box">
            <?php foreach ($block['box'] as $paragraph): ?>
              <p><?= h($paragraph) ?></p>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <a href="/blog" class="btn-outline">← Wróć do bloga</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
