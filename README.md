# PHP-non-binary-hack

## Стек:
*PHP 8.0+
*MySQL
*Без фреймворков (чтобы уязвимости были проще реализованы)
*Минимальная шаблонизация (простые include'ы)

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
## 🛠️ Реализованные уязвимости
- LFI (Local File Inclusion)
- IDOR (Insecure Direct Object Reference)
- SSRF (Server-Side Request Forgery)

