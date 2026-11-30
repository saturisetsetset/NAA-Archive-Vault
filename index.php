<?php
require_once __DIR__ . '/service/functions.php';
require_once __DIR__ . '/layout/archive-card.php';

$pageTitle = 'NAA ArchiveVault by Faa — Explore History Through Archives';
$activeNav = 'home';

$stats    = fetchArchiveStats();
$themes   = getThemeList();
$latest   = fetchArchives([], 'recent');
$collage  = array_slice(fetchArchives([], 'newest'), 0, 3);
$feed     = array_slice($latest, 0, 5);
$popular  = ['Immigration', 'War & Military', 'Government', 'Social Life'];

include __DIR__ . '/layout/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="chip chip-outline anim" style="--d: 0">Student prototype &middot; NAA study case</span>
            <h1 class="hero-title anim" style="--d: 80">Explore history<br>through archives.</h1>
            <p class="hero-subtitle anim" style="--d: 160">
                Discover historical documents, photographs, posters, audiovisual materials and digital
                records through a simple, accessible archive exploration experience.
            </p>

            <form class="search-pill anim" style="--d: 240" action="search.php" method="get" role="search">
                <label for="heroSearchInput" class="sr-only">Search archives</label>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" id="heroSearchInput" name="q" placeholder="Search archives, creators, themes…" autocomplete="off">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>

            <div class="hero-tags anim" style="--d: 320">
                <span class="hero-tags-label">Popular</span>
                <?php foreach ($popular as $p): ?>
                <a class="chip" href="collections.php?theme=<?= urlencode($p) ?>"><?= e($p) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($collage)): ?>
        <div class="hero-collage anim" style="--d: 200">
            <?php foreach ($collage as $i => $c): ?>
            <a class="collage-card collage-<?= (int) $i + 1 ?>" href="archive-detail.php?id=<?= urlencode($c['archive_id']) ?>">
                <img src="<?= e(archiveImagePath($c['image'])) ?>" alt="">
                <span class="collage-caption">
                    <span class="collage-meta"><?= e($c['category']) ?> &middot; <?= e($c['year']) ?></span>
                    <span class="collage-title"><?= e($c['title']) ?></span>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="stats-panel surface-dark" data-reveal>
            <div class="stat">
                <p class="stat-value" data-count="<?= (int) $stats['total'] ?>"><?= (int) $stats['total'] ?></p>
                <p class="stat-label">Archive records</p>
            </div>
            <div class="stat">
                <p class="stat-value" data-count="<?= (int) $stats['categories'] ?>"><?= (int) $stats['categories'] ?></p>
                <p class="stat-label">Collection types</p>
            </div>
            <div class="stat">
                <p class="stat-value" data-count="<?= (int) $stats['themes'] ?>"><?= (int) $stats['themes'] ?></p>
                <p class="stat-label">Themes to explore</p>
            </div>
            <div class="stat">
                <p class="stat-value"><?= $stats['total'] > 0 ? (int) ($stats['max_year'] - $stats['min_year']) : 0 ?><span class="stat-unit">yrs</span></p>
                <p class="stat-label">Of history covered</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading" data-reveal>
            <p class="eyebrow">Discover</p>
            <h2>Explore by theme</h2>
            <p>Not sure what you're looking for? Start with a theme that interests you.</p>
        </div>

        <div class="theme-grid">
            <?php foreach ($themes as $i => $theme):
                $count = $stats['by_theme'][$theme] ?? 0; ?>
            <a class="theme-card" data-reveal style="--i: <?= (int) $i ?>" href="collections.php?theme=<?= urlencode($theme) ?>">
                <span class="theme-index"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="theme-label"><?= e($theme) ?></span>
                <span class="theme-foot">
                    <span class="theme-count"><?= (int) $count ?> record<?= $count === 1 ? '' : 's' ?></span>
                    <span class="theme-arrow" aria-hidden="true">&rarr;</span>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading section-heading-row" data-reveal>
            <div>
                <p class="eyebrow">Latest</p>
                <h2>Recently added records</h2>
            </div>
            <a class="link-arrow" href="collections.php">Browse all collections <span aria-hidden="true">&rarr;</span></a>
        </div>

        <div class="feed-layout">
            <div class="feed">
                <?php if (empty($feed)): ?>
                    <p class="empty-state">No archive records have been added yet.</p>
                <?php else: foreach ($feed as $i => $a): ?>
                    <?= renderArchiveFeedItem($a, '', $i) ?>
                <?php endforeach; endif; ?>
            </div>

            <aside class="feed-aside" data-reveal>
                <div class="aside-block">
                    <h3 class="aside-title">Browse by type</h3>
                    <div class="chip-cloud">
                        <?php foreach (getCategoryList() as $c): ?>
                        <a class="chip" href="collections.php?category=<?= urlencode($c) ?>"><?= e($c) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="aside-block">
                    <h3 class="aside-title">Browse by period</h3>
                    <div class="chip-cloud">
                        <?php foreach (getPeriodList() as $key => $p): ?>
                        <a class="chip" href="explore.php?period=<?= urlencode($key) ?>"><?= e($p['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <p class="aside-note">Every record here is dummy sample data created for a university prototype.</p>
            </aside>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="cta-panel surface-dark" data-reveal>
            <div class="cta-copy">
                <h2>Looking for something specific — or just curious?</h2>
                <p>
                    ArchiveVault is built around two ways of finding history: search when you know what
                    you want, and Explore when you don't. Move through archives by theme, category and
                    time period, and discover records you didn't know to look for.
                </p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-primary" href="explore.php">Start exploring</a>
                <a class="btn btn-outline" href="search.php">Search archives</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
