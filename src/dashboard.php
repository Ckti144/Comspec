<?php

// Helper to compute stock status
function getStatusBadge($current, $threshold)
{
    if ($current <= 0) {
        return ['Out of Stock', 'status-badge danger'];
    }
    if ($current <= $threshold) {
        return ['Low Stock', 'status-badge warning'];
    }
    return ['In Stock', 'status-badge success'];
}

// Aggregate totals
$totalItems = count($stockItems);

$lowStockItems = array_filter($stockItems, function ($item) {
    return $item['current'] <= $item['threshold'];
});
?>

<section class="page">
    <header class="page-header">
        <div>
            <h1 class="page-title">Inventory Dashboard</h1>
            <p class="page-subtitle">Real-time overview of your computer components and stock.</p>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary">+ Add New Item</button>
            <button class="btn btn-ghost">Export Report</button>
        </div>
    </header>

    <section class="stats-grid">
        <article class="stat-card">
            <div class="stat-label">Total Available Items</div>
            <div class="stat-value"><?php echo $totalItems; ?></div>
            <div class="stat-meta">Across all categories</div>
        </article>
        <article class="stat-card accent-green">
            <div class="stat-label">Today's Sales</div>
            <div class="stat-value"><?php echo $todaySales; ?></div>
            <div class="stat-meta">Units sold so far</div>
        </article>
        <article class="stat-card accent-blue">
            <div class="stat-label">Registered Families</div>
            <div class="stat-value"><?php echo $registeredFamilies; ?></div>
            <div class="stat-meta">Active registered users</div>
        </article>
        <article class="stat-card accent-red">
            <div class="stat-label">Low Stock Items</div>
            <div class="stat-value"><?php echo count($lowStockItems); ?></div>
            <div class="stat-meta">Need restocking attention</div>
        </article>
    </section>

    <section class="panel">
        <header class="panel-header">
            <div>
                <h2 class="panel-title">Quick Stock Status</h2>
                <p class="panel-subtitle">Monitor items that may require restocking soon.</p>
            </div>
            <div class="panel-filters">
                <button class="chip chip-active">All</button>
                <button class="chip">In Stock</button>
                <button class="chip chip-warning">Low Stock</button>
                <button class="chip chip-danger">Out of Stock</button>
            </div>
        </header>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Threshold</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stockItems as $item): ?>
                        <?php
                        [$statusLabel, $statusClass] = getStatusBadge($item['current'], $item['threshold']);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td><?php echo (int) $item['current']; ?></td>
                            <td><?php echo (int) $item['threshold']; ?></td>
                            <td>
                                <span class="<?php echo $statusClass; ?>">
                                    <?php echo $statusLabel; ?>
                                </span>
                            </td>
                            <td class="table-actions">
                                <button class="btn btn-xs btn-outline">Adjust</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>


