<?php
/**
 * Reusable archive components. Expects functions.php to be loaded.
 *   renderArchiveCard($a, $keyword)  -> grid card
 *   renderArchiveFeedItem($a)        -> Medium-style list row
 */

function renderArchiveCard(array $a, $keyword = '', $index = 0) {
    $url   = 'archive-detail.php?id=' . urlencode($a['archive_id']);
    $img   = archiveImagePath($a['image']);
    ob_start();
    ?>
    <article class="archive-card" data-reveal style="--i: <?= (int) $index ?>">
        <a class="archive-thumb" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e($img) ?>" alt="" loading="lazy">
        </a>
        <div class="archive-card-body">
            <p class="archive-card-meta">
                <span><?= e($a['category']) ?></span>
                <span class="dot-sep" aria-hidden="true"></span>
                <span><?= e($a['year']) ?></span>
            </p>
            <h3 class="archive-card-title">
                <a href="<?= e($url) ?>"><?= highlight($a['title'], $keyword) ?></a>
            </h3>
            <p class="archive-card-desc"><?= highlight(excerpt($a['description'], 120), $keyword) ?></p>
            <div class="archive-card-footer">
                <?= digitalAvailabilityBadge($a['digital_availability']) ?>
                <a class="link-arrow" href="<?= e($url) ?>">View details <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function renderArchiveFeedItem(array $a, $keyword = '', $index = 0) {
    $url = 'archive-detail.php?id=' . urlencode($a['archive_id']);
    $img = archiveImagePath($a['image']);
    ob_start();
    ?>
    <article class="feed-item" data-reveal style="--i: <?= (int) $index ?>">
        <div class="feed-main">
            <p class="feed-meta">
                <span class="avatar" aria-hidden="true"><?= e(creatorInitials($a['creator'])) ?></span>
                <span class="feed-creator"><?= highlight($a['creator'], $keyword) ?></span>
                <span class="dot-sep" aria-hidden="true"></span>
                <span><?= e($a['year']) ?></span>
            </p>
            <h3 class="feed-title"><a href="<?= e($url) ?>"><?= highlight($a['title'], $keyword) ?></a></h3>
            <p class="feed-desc"><?= highlight(excerpt($a['description'], 150), $keyword) ?></p>
            <div class="feed-foot">
                <span class="chip"><?= e($a['theme']) ?></span>
                <span class="feed-cat"><?= e($a['category']) ?></span>
                <?= digitalAvailabilityBadge($a['digital_availability']) ?>
            </div>
        </div>
        <a class="feed-thumb" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e($img) ?>" alt="" loading="lazy">
        </a>
    </article>
    <?php
    return ob_get_clean();
}
