<?php $services = getServices($pdo); ?>
<section id="services">
    <div class="section-header">
        <h2>Our Services</h2>
        <p>We offer a range of professional photography services tailored to your unique needs.</p>
    </div>
    <div class="services-grid">
        <?php foreach ($services as $service): ?>
        <div class="service-card">
            <div class="service-icon">
                <i class="<?= htmlspecialchars($service['icon_class']) ?>"></i>
            </div>
            <h3><?= htmlspecialchars($service['title']) ?></h3>
            <p><?= htmlspecialchars($service['description']) ?></p>
            <a href="#contact">
                Book Now
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>