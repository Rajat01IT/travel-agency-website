<?php
// This template expects: $packages, $total_pages, $page, $_GET
?>
<div class="tours-grid">
    <?php if (empty($packages)): ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <h3>No packages found</h3>
            <p>Try adjusting your search criteria.</p>
        </div>
    <?php else: ?>
        <?php foreach ($packages as $package): ?>
            <div class="tour-card">
                <?php
                $image = !empty($package['image']) ? htmlspecialchars($package['image']) : 'https://via.placeholder.com/400x300?text=No+Image';
                ?>
                <div class="tour-image" style="background-image: url('<?php echo $image; ?>');"></div>
                <div class="tour-content">
                    <h3><?php echo htmlspecialchars($package['title']); ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['location']); ?></p>
                    <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($package['duration']); ?></p>
                    <div class="tour-footer">
                        <p class="tour-price">From ₹<?php echo number_format($package['price'], 2); ?></p>
                        <a href="package_details.php?id=<?php echo $package['id']; ?>" class="btn">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div class="pagination-container">
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" class="btn pagination-link">Previous</a>
            <?php endif; ?>

            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);

            if ($start_page > 1): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>" class="btn pagination-link">1</a>
                <?php if ($start_page > 2): ?><span>...</span><?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"
                   class="btn pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($end_page < $total_pages): ?>
                <?php if ($end_page < $total_pages - 1): ?><span>...</span><?php endif; ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $total_pages])); ?>" class="btn pagination-link"><?php echo $total_pages; ?></a>
            <?php endif; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" class="btn pagination-link">Next</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>