<?php
/** @var array $rows */

use models\Users;

$this->Title = 'Працівники';
?>
<div class="info center">
    <h1>Наші працівники</h1>
</div>
<div class="swiper-container">
    <div class="swiper-wrapper">
        <?php foreach ($rows as $row) : ?>
            <div class="swiper-slide">
                <div class="employee-item">
                    <img class="employee-photo" src="/files/employees/<?= htmlspecialchars($row['photo']) ?>"
                         alt="<?= htmlspecialchars($row['name']) ?>">
                    <h5><?= htmlspecialchars($row['name']) ?></h5>
                    <p><?= htmlspecialchars($row['position']) ?></p>
                    <div class="employee-actions">
                        <a href="/employees/view/<?= $row['id'] ?>">
                            <div class="button">Докладніше</div>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
<div class="block-item with-buttons padding">
    <?php if (Users::isAdmin()) : ?>
        <a href="/employees/add/<?= $row['id'] ?>">
            <div class="button with-border">Додати</div>
        </a>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
<script src="/static/js/slider.js"></script>

