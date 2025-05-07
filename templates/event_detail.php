<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="fw-bold mb-4"><?php echo htmlspecialchars($event['title']); ?></h1>
                
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge bg-primary" data-bs-toggle="tooltip" title="Дата и время проведения">
                        <i class="fa-solid fa-calendar-day me-1"></i>
                        <?php echo date('d.m.Y H:i', strtotime($event['date'])); ?>
                    </span>
                    <span class="badge bg-success" data-bs-toggle="tooltip" title="Стоимость билета">
                        <i class="fa-solid fa-tag me-1"></i>
                        <?php echo number_format($event['price'], 0, '.', ' '); ?> ₽
                    </span>
                    <span class="badge bg-secondary" data-bs-toggle="tooltip" title="Место проведения">
                        <i class="fa-solid fa-map-marker-alt me-1"></i>
                        <?php echo htmlspecialchars($event['location']); ?>
                    </span>
                </div>
                
                <div class="mb-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-align-left me-2"></i>Описание:</h5>
                    <div class="bg-light p-4 rounded">
                        <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                    </div>
                </div>
                
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle p-2 me-3">
                        <i class="fa-solid fa-user fs-4 text-primary"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-secondary">Организатор:</p>
                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($event['organizer_email'] ?? 'Система'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold"><i class="fa-solid fa-map-location-dot me-2"></i>Местоположение</h5>
            </div>
            <div class="card-body">
                <div class="bg-light p-3 rounded text-center mb-3">
                    <i class="fa-solid fa-map-marked-alt fs-1 text-primary"></i>
                    <p class="mt-2 mb-0 fw-bold"><?php echo htmlspecialchars($event['location']); ?></p>
                </div>
                <p class="text-center text-muted">
                    <small>* Точную схему проезда вы получите после покупки билета</small>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card sticky-top" style="top: 20px; z-index: 1;">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fa-solid fa-ticket-alt me-2"></i> Заказать билеты
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="<?php echo SITE_URL; ?>/order.php" method="post">
                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                        
                        <div class="mb-4">
                            <label for="tickets_count" class="form-label">Количество билетов</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fa-solid fa-ticket"></i>
                                </span>
                                <input type="number" class="form-control" id="tickets_count" name="tickets_count" 
                                       min="1" max="10" value="1" required>
                            </div>
                            <small class="text-muted">Максимум 10 билетов на одно бронирование</small>
                        </div>
                        
                        <div class="bg-light p-3 rounded mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Цена за билет:</span>
                                <span class="fw-bold"><?php echo number_format($event['price'], 0, '.', ' '); ?> ₽</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Итого:</span>
                                <span class="fw-bold fs-5 text-primary" id="total_price">
                                    <?php echo number_format($event['price'], 0, '.', ' '); ?> ₽
                                </span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold">
                            <i class="fa-solid fa-shopping-cart me-2"></i> Оформить заказ
                        </button>
                    </form>
                    
                    <script>
                        document.getElementById('tickets_count').addEventListener('change', function() {
                            const count = parseInt(this.value) || 1;
                            const price = <?php echo $event['price']; ?>;
                            const total = count * price;
                            document.getElementById('total_price').innerText = total.toLocaleString('ru-RU') + ' ₽';
                        });
                    </script>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="fa-solid fa-user-lock fs-1 text-secondary mb-3"></i>
                        <p class="mb-4">Пожалуйста, войдите в систему, чтобы заказать билеты</p>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary w-100">
                            <i class="fa-solid fa-sign-in-alt me-2"></i> Войти в систему
                        </a>
                        <div class="mt-3">
                            <a href="<?php echo SITE_URL; ?>/register.php">
                                <i class="fa-solid fa-user-plus me-1"></i> Зарегистрироваться
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <div class="d-flex align-items-center justify-content-center text-center gap-3">
                    <div>
                        <i class="fa-solid fa-shield-alt fs-4 text-primary"></i>
                        <div class="mt-1 small">Безопасная оплата</div>
                    </div>
                    <div>
                        <i class="fa-solid fa-undo fs-4 text-primary"></i>
                        <div class="mt-1 small">Возврат доступен</div>
                    </div>
                    <div>
                        <i class="fa-solid fa-qrcode fs-4 text-primary"></i>
                        <div class="mt-1 small">Электронный билет</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline-primary">
        <i class="fa-solid fa-arrow-left me-2"></i> Вернуться к списку событий
    </a>
</div>
