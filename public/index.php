<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Event.php';

$pageTitle = 'Главная - Бронирование билетов';

// Instantiate event manager
$eventManager = new Event();

// Check if search was performed
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $events = $eventManager->searchEvents($searchTerm);
} else {
    // Get all events if no search
    $events = $eventManager->getAllEvents();
}

// Calculate stats
$upcomingEventsCount = count($events);
$uniqueLocations = [];
foreach ($events as $event) {
    $uniqueLocations[$event['location']] = true;
}
$uniqueLocationsCount = count($uniqueLocations);

// Include header
include __DIR__ . '/../templates/header.php';
?>

<div class="container" id="events">
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0"><i class="fa-solid fa-calendar-days me-2"></i>Ближайшие события</h2>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end mt-3 mt-md-0">
            <form method="GET" action="index.php" class="w-100">                <div class="input-group" style="max-width: 300px; float: right;">
                    <input type="text" class="form-control" placeholder="Поиск событий..." name="search"
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fa-solid fa-search"></i>
                    </button>
                    <input type="hidden" name="debug" value="0">
                </div>
            </form>
        </div>
    </div>    <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
        <div class="alert alert-info mb-4">
            <i class="fa-solid fa-search me-2"></i> Результаты поиска для:
            <strong><?php echo htmlspecialchars($_GET['search']); ?></strong>
            <a href="index.php" class="float-end">Сбросить</a>
        </div>
    <?php endif; ?>

    <!-- Regular events display -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 mb-3">
                        <i class="fa-solid fa-calendar-check text-primary fs-3"></i>
                    </div>
                    <h5 class="fw-bold"><?php echo $upcomingEventsCount; ?></h5>
                    <p class="text-muted mb-0">Предстоящих событий</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 mb-3">
                        <i class="fa-solid fa-location-dot text-success fs-3"></i>
                    </div>
                    <h5 class="fw-bold"><?php echo $uniqueLocationsCount; ?></h5>
                    <p class="text-muted mb-0">Уникальных мест</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3 mb-3">
                        <i class="fa-solid fa-users text-danger fs-3"></i>
                    </div>
                    <h5 class="fw-bold">100+</h5>
                    <p class="text-muted mb-0">Счастливых клиентов</p>
                </div>
            </div>
        </div>
    </div>

    <div id="eventsContainer">
        <?php include __DIR__ . '/../templates/event_list.php'; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('eventSearch');
        const eventsContainer = document.getElementById('eventsContainer');
        const eventCards = document.querySelectorAll('.event-card');

        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            let visibleCount = 0;

            document.querySelectorAll('.col-md-4').forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const description = card.querySelector('.card-text').textContent.toLowerCase();
                const location = card.querySelector('.fa-map-marker-alt').nextElementSibling.textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm) || location.includes(searchTerm)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                if (!document.querySelector('.no-results')) {
                    const noResults = document.createElement('div');
                    noResults.className = 'alert alert-info no-results';
                    noResults.innerHTML = '<i class="fa-solid fa-info-circle me-2"></i> События не найдены. Попробуйте изменить поисковый запрос.';
                    eventsContainer.appendChild(noResults);
                }
            } else {
                const noResults = document.querySelector('.no-results');
                if (noResults) {
                    noResults.remove();
                }
            }
        });
    });
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>
