<div class="row">
    <div class="col-md-8">
        <h1><?php echo htmlspecialchars($event['title']); ?></h1>
        
        <div class="mb-3">
            <span class="badge bg-primary">
                <?php echo date('d.m.Y H:i', strtotime($event['date'])); ?>
            </span>
            <span class="badge bg-info">
                <?php echo number_format($event['price'], 0, '.', ' '); ?> ₽
            </span>
            <span class="badge bg-secondary">
                <?php echo htmlspecialchars($event['location']); ?>
            </span>
        </div>
        
        <div class="mb-4">
            <h5>Description:</h5>
            <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
        </div>
        
        <div class="mb-3">
            <p>Organizer: <?php echo htmlspecialchars($event['organizer_email'] ?? 'System'); ?></p>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Book Tickets</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="/order.php" method="post">
                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                        
                        <div class="mb-3">
                            <label for="tickets_count" class="form-label">Number of Tickets</label>
                            <input type="number" class="form-control" id="tickets_count" name="tickets_count" 
                                   min="1" max="10" value="1" required>
                        </div>
                        
                        <div class="mb-3">
                            <p>Price per ticket: <strong><?php echo number_format($event['price'], 0, '.', ' '); ?> ₽</strong></p>
                            <p>Total: <strong><span id="total_price"><?php echo number_format($event['price'], 0, '.', ' '); ?></span> ₽</strong></p>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">Book Now</button>
                    </form>
                    
                    <script>
                        document.getElementById('tickets_count').addEventListener('change', function() {
                            const count = this.value;
                            const price = <?php echo $event['price']; ?>;
                            const total = count * price;
                            document.getElementById('total_price').innerText = total.toLocaleString('ru-RU');
                        });
                    </script>
                <?php else: ?>
                    <div class="alert alert-info">
                        Please <a href="/login.php">login</a> to book tickets.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
