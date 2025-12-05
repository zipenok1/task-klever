<?php

$serviceId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pageTitle = 'Услуга - Подробнее';
require_once 'templates/header.php';
?>

<section id="service-details">
    <div class="loading">Загрузка информации об услуге...</div>
</section>

<section class="form-section">
    <h2>Заказать эту услугу</h2>
    <form id="application-form">
        <input type="hidden" id="service-id" value="<?php echo $serviceId; ?>">
        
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
        
        <button type="submit" class="btn">Отправить заявку</button>
    </form>
    <div id="form-message" class="message"></div>
</section>

<div class="back-link">
    <a href="index.php" class="btn secondary">← Назад к списку</a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceId = <?php echo $serviceId; ?>;
        
        if (serviceId > 0) {
            loadService(serviceId);
            setupForm();
        } else {
            document.getElementById('service-details').innerHTML = 
                '<p class="error">Не указан ID услуги</p>';
        }
    });
</script>

<?php
require_once 'templates/footer.php';
?>