<?php
// Get all unique categories from the database, excluding 'all'
$stmt = $pdo->query("SELECT DISTINCT category FROM portfolio_images ORDER BY FIELD(category, 'wedding', 'pre-wedding', 'engagement', 'maternity', 'interior', 'fashion', 'product', 'jewellery')");
$db_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$categories = array_merge(['all'], $db_categories);
$all_images = getPortfolioImages($pdo);

// --- Logic for the 'All' section ---
// This array will hold one representative image from each category
$all_grid_images = [];
// This array will track which categories we've already added an image for
$added_categories = [];

foreach ($all_images as $image) {
    // If we haven't added an image for this category yet
    if (!in_array($image['category'], $added_categories)) {
        // Add this image to our special 'All' grid array
        $all_grid_images[] = $image;
        // Mark this category as added so we don't add another image from it
        $added_categories[] = $image['category'];
    }
}
?>
<section id="gallery">
    <div class="section-header">
        <h2>Our Portfolio</h2>
        <p>“A Repository Of Creativity.”</p>
    </div>
    <div class="portfolio-nav">
        <?php foreach ($categories as $cat): ?>
            <button class="filter-btn <?= $cat === 'all' ? 'active' : '' ?>" data-filter="<?= htmlspecialchars($cat) ?>">
                <?= ucwords(str_replace('-', ' ', htmlspecialchars($cat))) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="gallery-grid all-grid">
        <?php foreach ($all_grid_images as $image): ?>
        <div class="gallery-item" data-category="<?= htmlspecialchars($image['category']) ?>">
            <img alt="<?= htmlspecialchars($image['description'] ?? $image['category']) ?>" loading="lazy" src="<?= htmlspecialchars($image['image_url']) ?>" />
            <div class="gallery-caption">
                <h3><?= ucwords(str_replace('-', ' ', htmlspecialchars($image['category']))) ?></h3>
                <p><?= htmlspecialchars($image['description'] ?? 'View More') ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php foreach ($db_categories as $cat): ?>
    <div class="gallery-grid <?= htmlspecialchars($cat) ?>-grid" style="display: none;">
        <?php
        $category_images = array_filter($all_images, function($img) use ($cat) {
            return $img['category'] === $cat;
        });
        foreach ($category_images as $image):
        ?>
        <div class="gallery-item" data-category="<?= htmlspecialchars($image['category']) ?>">
            <img alt="<?= htmlspecialchars($image['category']) ?> image" loading="lazy" src="<?= htmlspecialchars($image['image_url']) ?>" />
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</section>