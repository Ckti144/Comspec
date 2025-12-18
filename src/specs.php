<?php
?>

<section class="page">
    <header class="page-header">
        <div>
            <h1 class="page-title">Specifications Catalog</h1>
            <p class="page-subtitle">Standard configurations, pricing, and visual references for each component.</p>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary">+ Add Specification</button>
            <button class="btn btn-ghost">Manage Categories</button>
        </div>
    </header>

    <section class="specs-grid">
        <?php foreach ($specCategories as $cat): ?>
            <article class="spec-card">
                <div class="spec-media">
                    <div class="spec-image" style="background-image: url('<?php echo htmlspecialchars($cat['image']); ?>');"></div>
                    <div class="spec-overlay">
                        <span class="spec-icon"><?php echo $cat['icon']; ?></span>
                        <span class="spec-tag"><?php echo htmlspecialchars($cat['name']); ?></span>
                    </div>
                </div>
                <div class="spec-content">
                    <header class="spec-header">
                        <h2><?php echo htmlspecialchars($cat['name']); ?></h2>
                        <span class="spec-price">RS <?php echo number_format($cat['price']); ?></span>
                    </header>
                    <p class="spec-description">
                        <?php echo htmlspecialchars($cat['description']); ?>
                    </p>
                    <dl class="spec-details">
                        <?php foreach ($cat['details'] as $label => $value): ?>
                            <div class="spec-detail-row">
                                <dt><?php echo htmlspecialchars($label); ?></dt>
                                <dd><?php echo htmlspecialchars($value); ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</section>


