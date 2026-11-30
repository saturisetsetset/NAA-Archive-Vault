<?php
require_once __DIR__ . '/service/functions.php';
require_once __DIR__ . '/layout/archive-card.php';

$pageTitle = 'Search Archives — NAA ArchiveVault by Faa';
$activeNav = 'search';

$keyword = trim($_GET['q'] ?? '');
$hasSearched = ($_GET !== [] && array_key_exists('q', $_GET));
$page = max(1, (int) ($_GET['page'] ?? 1));
$result = null;

if ($keyword !== '') {
    $result = fetchArchivesPage(['keyword' => $keyword], $page, PER_PAGE_PUBLIC, 'newest');
}

$suggestions = ['Immigration', 'Poster', 'Photograph', 'Department', '1965'];

include __DIR__ . '/layout/header.php';
?>

<section class="page-intro">
    <div class="container">
        <p class="eyebrow anim" style="--d: 0">Know what you're looking for?</p>
        <h1 class="anim" style="--d: 60">Search archives</h1>
        <p class="lead anim" style="--d: 120">Search across archive IDs, titles, descriptions, creators, themes and categories.</p>

        <form class="search-pill search-pill-lg anim" style="--d: 180" action="search.php" method="get" role="search">
            <label for="searchInput" class="sr-only">Search archives</label>
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="text" id="searchInput" name="q" placeholder="Search archives…" value="<?= e($keyword) ?>" autocomplete="off">
            <?php if ($keyword !== ''): ?>
            <a class="btn btn-ghost btn-sm" href="search.php">Clear</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>
</section>

<section class="section section-top-tight">
    <div class="container">
        <?php if ($hasSearched && $keyword === ''): ?>
            <p class="form-error">Please enter a keyword.</p>
        <?php elseif ($keyword !== ''): ?>
            <h2 class="results-count"><?= (int) $result['total'] ?> archive<?= $result['total'] === 1 ? '' : 's' ?> found for “<?= e($keyword) ?>”</h2>

            <?php if (empty($result['rows'])): ?>
                <div class="empty-state">
                    <p class="empty-title">No archives found</p>
                    <p>Try another keyword, or explore a category instead.</p>
                    <a class="btn btn-outline" href="explore.php">Explore collections</a>
                </div>
            <?php else: ?>
                <div class="feed feed-wide">
                    <?php foreach ($result['rows'] as $i => $a): ?>
                        <?= renderArchiveFeedItem($a, $keyword, $i) ?>
                    <?php endforeach; ?>
                </div>
                <?= renderPagination($result['page'], $result['pages'], ['q' => $keyword]) ?>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state empty-state-left">
                <p class="empty-title">Try one of these</p>
                <div class="chip-cloud chip-cloud-lg">
                    <?php foreach ($suggestions as $s): ?>
                    <a class="chip chip-lg" href="search.php?q=<?= urlencode($s) ?>"><?= e($s) ?></a>
                    <?php endforeach; ?>
                </div>
                <p class="hint-text">Or <a class="link-underline" href="explore.php">explore collections</a> by theme, category and period instead.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
