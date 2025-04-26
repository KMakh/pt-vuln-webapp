![image](https://github.com/user-attachments/assets/a32c323b-620d-48a6-bbf4-ea79def9285b)# PHP-non-binary-hack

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
      - (используется для LFI или загрузки картинок)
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

## 🚀 Как развернуть
потом
