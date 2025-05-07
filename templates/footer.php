</div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3 fw-bold"><i class="fa-solid fa-ticket me-2"></i> EventWave</h5>
                    <p class="mb-3">Находите и бронируйте билеты на лучшие события и мероприятия в вашем городе</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3 fw-bold">Быстрые ссылки</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/index.php"><i class="fa-solid fa-angle-right me-2"></i>Главная</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=about"><i class="fa-solid fa-angle-right me-2"></i>О нас</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=faq"><i class="fa-solid fa-angle-right me-2"></i>FAQ</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=contacts"><i class="fa-solid fa-angle-right me-2"></i>Контакты</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3 fw-bold">Контакты</h5>
                    <address class="mb-0">
                        <p class="mb-2"><i class="fa-solid fa-location-dot me-2"></i> ул. Билетная, 123</p>
                        <p class="mb-2"><i class="fa-solid fa-phone me-2"></i> +7 (123) 456-7890</p>
                        <p class="mb-2"><i class="fa-solid fa-envelope me-2"></i> info@eventwave.ru</p>
                    </address>
                </div>
            </div>
            <hr class="mt-4 mb-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> EventWave. Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Инициализация всех тултипов
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Плавная прокрутка для якорных ссылок
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const target = document.querySelector(targetId);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
