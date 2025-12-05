<?php
$pageTitle = 'Каталог услуг - Главная';
require_once 'templates/header.php';
?>

<section class="services-section">
    <h1>Наши услуги</h1>
    <p>Выберите услугу, которая вам нужна</p>
    
    <div id="services-list">
        <p>Загрузка услуг...</p>
    </div>
</section>

<section class="form-section">
    <h2>Оставить заявку</h2>
    <form id="application-form">
        <div class="form-group">
            <label for="name">Имя *</label>
            <input type="text" id="name" name="name" required>
            <div class="error" id="name-error"></div>
        </div>
        
        <div class="form-group">
            <label for="phone">Телефон *</label>
            <input type="tel" id="phone" name="phone" required>
            <div class="error" id="phone-error"></div>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
            <div class="error" id="email-error"></div>
        </div>
        
        <div class="form-group">
            <label for="service">Услуга (необязательно)</label>
            <select id="service" name="service">
                <option value="">Выберите услугу</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Отправить заявку</button>
    </form>
    <div id="form-message" class="message"></div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadServices()
        setupForm()
    });
</script>

<?php
require_once 'templates/footer.php';
?>