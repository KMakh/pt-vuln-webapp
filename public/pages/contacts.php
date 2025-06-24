<main style="padding:60px 20px; background:#F9F9F9;">
  <section style="max-width:800px; margin:0 auto;">
    <h1 style="font-size:36px; color:#2D3E50; text-align:center; margin-bottom:30px;">Контакты</h1>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:30px;">
      <!-- Левая колонка с контактами (без изменений) -->
      <div style="background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        <h2 style="font-size:24px; margin-bottom:16px; color:#2D3E50;">Связаться с нами</h2>
        <p style="font-size:16px; color:#555; margin:8px 0;"><strong>Телефон:</strong> <a href="tel:+78121234567" style="color:#2D3E50; text-decoration:none;">+7 (812) 123-45-67</a></p>
        <p style="font-size:16px; color:#555; margin:8px 0;"><strong>Email:</strong> <a href="mailto:support@eventwave.ru" style="color:#2D3E50; text-decoration:none;">support@eventwave.ru</a></p>
        <p style="font-size:16px; color:#555; margin:8px 0;"><strong>Адрес:</strong><br>г. Санкт-Петербург, Невский пр., д. 1</p>
        <p style="font-size:16px; color:#555; margin:8px 0;"><strong>Часы работы:</strong> Пн–Пт 09:00–18:00</p>
      </div>

      <!-- Правая колонка: вместо карты теперь форма обратной связи -->
      <div style="background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        <h2 style="font-size:24px; margin-bottom:16px; color:#2D3E50;">Напишите нам</h2>
        <form action="#" method="POST">
          <div style="margin-bottom:15px;">
            <label for="name" style="display:block; margin-bottom:5px; font-size:14px; color:#555;">Ваше имя:</label>
            <input type="text" id="name" name="name" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; box-sizing: border-box;">
          </div>
          <div style="margin-bottom:15px;">
            <label for="email" style="display:block; margin-bottom:5px; font-size:14px; color:#555;">Ваш Email:</label>
            <input type="email" id="email" name="email" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; box-sizing: border-box;">
          </div>
          <div style="margin-bottom:20px;">
            <label for="message" style="display:block; margin-bottom:5px; font-size:14px; color:#555;">Сообщение:</label>
            <textarea id="message" name="message" rows="4" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; box-sizing: border-box; resize:vertical;"></textarea>
          </div>
          <button type="submit" style="width:100%; padding:12px; background-color:#2D3E50; color:#fff; border:none; border-radius:4px; font-size:16px; cursor:pointer;">Отправить</button>
        </form>
      </div>
      
    </div>
  </section>
</main>
