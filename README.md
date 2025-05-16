## Стек:
* PHP 8.0+
* MySQL


## 📂 Структура проекта
```
/public/
      - index.php
      - login.php
      - register.php
      - event.php
      - order.php
      - page.php               ← LFI-лоадер
      - pages/                 ← папка со всеми статическими страницами
             - about.php
             - faq.php
             - contacts.php
      - admin/
             * dashboard.php
             * add_event.php
             * edit_event.php
             * check_image.php (для SSRF)
/src/
      - Db.php
      - Auth.php
      - Event.php
      - Order.php
/templates/
      - header.php
      - footer.php
      - event_list.php
      - event_detail.php
/config/
      - config.php
/uploads/

```
## 📊 Таблицы БД
```
users (id, email, password_hash, is_admin, created_at).
events (id, title, description, date, price, location, organizer_id).
orders (id, user_id, event_id, tickets_count, total_price, status).
```
## 🛠️ Реализованные уязвимости
- LFI (Local File Inclusion)
- IDOR (Insecure Direct Object Reference)
- SSRF (Server-Side Request Forgery)
- RFI (Remote File Inclusion)
- SQL - инъекция ради кайфа

## Как развернуть

### Docker Setup

1. Установите Docker и Docker Compose
2. Клонируйте репозиторий
3. Запустите контейнеры:
```
docker compose up -d
```
4. База данных инициализируется автоматически при запуске контейнера
5. Приложение доступно по адресу: http://localhost:8080
