<div class="row">
    <?php foreach ($events as $event): ?>
    <div class="col-md-4">
        <div class="card event-card">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    <?php echo date('d.m.Y H:i', strtotime($event['date'])); ?>
                </h6>
                <p class="card-text">
                    <?php echo nl2br(substr(htmlspecialchars($event['description']), 0, 100)) . '...'; ?>
                </p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-info"><?php echo number_format($event['price'], 0, '.', ' '); ?> ₽</span>
                    <a href="/event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">Details</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($events)): ?>
<div class="alert alert-info">
    No events available at the moment.
</div>
<?php endif; ?>
