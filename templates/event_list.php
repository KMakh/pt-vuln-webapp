<div id="events" class="row">
    <?php foreach ($events as $event): ?>
    <div class="col-md-4">
        <div class="card event-card h-100">
            <div class="position-relative">
                <div class="card-img-top bg-light" style="height: 180px; background: linear-gradient(120deg, #e0f2fe, #bae6fd); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-calendar-day text-primary" style="font-size: 3rem;"></i>
                </div>
                <div class="position-absolute top-0 end-0 m-2">
                    <span class="badge bg-primary" data-bs-toggle="tooltip" title="Дата проведения">
                        <i class="fa-solid fa-calendar-days me-1"></i>
                        <?php echo date('d.m.Y', strtotime($event['date'])); ?>
                    </span>
                </div>
                <div class="position-absolute bottom-0 start-0 m-2">
                    <span class="badge bg-danger" data-bs-toggle="tooltip" title="Время начала">
                        <i class="fa-solid fa-clock me-1"></i>
                        <?php echo date('H:i', strtotime($event['date'])); ?>
                    </span>
                </div>
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($event['title']); ?></h5>
                
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-map-marker-alt text-secondary me-2"></i>
                        <span><?php echo htmlspecialchars($event['location']); ?></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-user text-secondary me-2"></i>
                        <span>Организатор: <?php echo htmlspecialchars($event['organizer_email'] ?? 'Система'); ?></span>
                    </div>
                </div>
                
                <p class="card-text flex-grow-1">
                    <?php echo nl2br(substr(htmlspecialchars($event['description']), 0, 100)) . '...'; ?>
                </p>
                
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="fs-5 fw-bold text-primary" data-bs-toggle="tooltip" title="Цена за билет">
                        <?php echo number_format($event['price'], 0, '.', ' '); ?> ₽
                    </span>
                    <a href="<?php echo SITE_URL; ?>/event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">
                        <i class="fa-solid fa-circle-info me-1"></i> Подробнее
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($events)): ?>
<div class="alert alert-info">
    <i class="fa-solid fa-info-circle me-2"></i> На данный момент мероприятий не найдено.
</div>
<?php endif; ?>
