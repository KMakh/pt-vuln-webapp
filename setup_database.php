<?php
require_once __DIR__ . '/config/config.php';

try {
    // Create connection to MySQL without selecting a database
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL successfully... \n";

    // Create database if it doesn't exist
    $dbname = DB_NAME;
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database '$dbname' created or already exists... \n";

    // Select the database
    $conn->exec("USE `$dbname`");

    // Create tables

    // Users table
    $conn->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `email` VARCHAR(255) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "Table 'users' created... \n";

    // Events table
    $conn->exec("CREATE TABLE IF NOT EXISTS `events` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `description` TEXT NOT NULL,
        `date` DATETIME NOT NULL,
        `price` DECIMAL(10,2) NOT NULL,
        `location` VARCHAR(255) NOT NULL,
        `organizer_id` INT NOT NULL,
        FOREIGN KEY (`organizer_id`) REFERENCES `users`(`id`)
    ) ENGINE=InnoDB");
    echo "Table 'events' created... \n";

    // Orders table
    $conn->exec("CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `event_id` INT NOT NULL,
        `tickets_count` INT NOT NULL,
        `total_price` DECIMAL(10,2) NOT NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
        FOREIGN KEY (`event_id`) REFERENCES `events`(`id`)
    ) ENGINE=InnoDB");
    echo "Table 'orders' created... \n";

    // Create admin user
    $email = 'admin@example.com';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if admin exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() === 0) {
        $stmt = $conn->prepare("INSERT INTO users (email, password_hash, is_admin) VALUES (?, ?, 1)");
        $stmt->execute([$email, $password_hash]);
        echo "Admin user created with email: $email and password: $password \n";
    } else {
        echo "Admin user already exists with email: $email \n";
    }

    // Create some sample events
    // First, we need a regular user to be the organizer
    $userEmail = 'user@example.com';
    $userPassword = 'user123';
    $userPasswordHash = password_hash($userPassword, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$userEmail]);
    if ($stmt->rowCount() === 0) {
        $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        $stmt->execute([$userEmail, $userPasswordHash]);
        echo "Regular user created with email: $userEmail and password: $userPassword \n";
    } else {
        echo "Regular user already exists with email: $userEmail \n";
    }

    // Get user IDs
    $adminId = $conn->query("SELECT id FROM users WHERE email = 'admin@example.com'")->fetchColumn();
    $userId = $conn->query("SELECT id FROM users WHERE email = 'user@example.com'")->fetchColumn();

    // Create sample events
    $events = [
        [
            'title' => 'Концерт на ВДНХ',
            'description' => 'Большой открытый концерт с участием популярных российских исполнителей на главной сцене ВДНХ.',
            'date' => date('Y-m-d H:i:s', strtotime('+10 days')),
            'price' => 1500.00,
            'location' => 'Москва, ВДНХ',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Финал Кубка России по баскетболу',
            'description' => 'Заключительная игра сезона в крупнейшем баскетбольном турнире страны.',
            'date' => date('Y-m-d H:i:s', strtotime('+5 days')),
            'price' => 2000.00,
            'location' => 'Москва, ЦСКА Арена',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Выставка современного искусства в Эрмитаже',
            'description' => 'Современные художники из России и Европы в одном из главных музеев страны.',
            'date' => date('Y-m-d H:i:s', strtotime('+15 days')),
            'price' => 600.00,
            'location' => 'Санкт-Петербург, Государственный Эрмитаж',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'IT-форум "Цифровая Россия 2025"',
            'description' => 'Главная технологическая конференция года. Темы: искусственный интеллект, безопасность, госуслуги.',
            'date' => date('Y-m-d H:i:s', strtotime('+20 days')),
            'price' => 3000.00,
            'location' => 'Казань, IT-парк',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Ночь стартапов',
            'description' => 'Молодые предприниматели представляют свои идеи инвесторам и экспертам.',
            'date' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'price' => 0.00,
            'location' => 'Сколково, Технопарк',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Фестиваль уличной еды',
            'description' => 'Попробуйте блюда от лучших шеф-поваров и фудтраков со всей России.',
            'date' => date('Y-m-d H:i:s', strtotime('+12 days')),
            'price' => 400.00,
            'location' => 'Екатеринбург, Площадь 1905 года',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Киноночь в парке Горького',
            'description' => 'Просмотр классических фильмов под открытым небом. Уютная атмосфера и живая музыка.',
            'date' => date('Y-m-d H:i:s', strtotime('+3 days')),
            'price' => 200.00,
            'location' => 'Москва, Парк Горького',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Московский марафон',
            'description' => 'Ежегодный забег по центру столицы. Дистанции: 5 км, 10 км, полумарафон.',
            'date' => date('Y-m-d H:i:s', strtotime('+9 days')),
            'price' => 1200.00,
            'location' => 'Москва, Лужники',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Мастер-класс по фотографии',
            'description' => 'Практические занятия с профессиональными фотографами. Обработка, композиция, свет.',
            'date' => date('Y-m-d H:i:s', strtotime('+14 days')),
            'price' => 1000.00,
            'location' => 'Новосибирск, Центр креативных индустрий',
            'organizer_id' => $adminId
        ],
        [
            'title' => 'Вечер стендап-комедии',
            'description' => 'Лучшие комики Москвы и Петербурга на одной сцене. Будет весело!',
            'date' => date('Y-m-d H:i:s', strtotime('+11 days')),
            'price' => 800.00,
            'location' => 'Санкт-Петербург, клуб "Баррель"',
            'organizer_id' => $adminId
        ]
    ];


    // Check if events exist, if not add them

    $stmt = $conn->query("SELECT COUNT(*) FROM events");
    if ((int)$stmt->fetchColumn() === 0) {
        $stmt = $conn->prepare("INSERT INTO events (title, description, date, price, location, organizer_id) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($events as $event) {
            $stmt->execute([
                $event['title'],
                $event['description'],
                $event['date'],
                $event['price'],
                $event['location'],
                $event['organizer_id']
            ]);
        }
        echo "Sample events created \n";
    } else {
        echo "Events already exist in the database \n";
    }

    echo "Database setup complete! You can now start the application. \n";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
