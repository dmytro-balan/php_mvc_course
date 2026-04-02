<?php
/** @var array $employee */

use models\Users;

$this->Title = 'Працівник';
?>
<div class="block employees-view">
    <?php $filePath = 'files/employees/' . $employee['photo']; ?>
    <?php if (is_file($filePath)) : ?>
        <div class="block-item-employees">
            <img src="/<?= $filePath ?>" alt="">
        </div>
    <?php else: ?>
        <div class="block-item-employees">
            <img src="/files/images/no-image.jpg" alt="">
        </div>
    <?php endif; ?>
    <div class="block-item-employees">
        <h5><?= $employee['name'] ?></h5>
    </div>
    <div class="block-item-employees">
        <p class="description"><?= $employee['position'] ?></p>
    </div>
    <div class="block-item-employees">
        <p class="description small"><?= $employee['description'] ?></p>
    </div>
    <div class="block-item-employees">
        <div class="block-item with-buttons padding">
            <?php if (Users::isAdmin()) : ?>
                <a href="/employees/edit/<?= $employee['id'] ?>">
                    <div class="button with-border">Редагувати</div>
                </a>
            <?php endif; ?>
        </div>
        <div class="block-item with-buttons padding">
            <?php if (Users::isAdmin()) : ?>
                <a href="/employees/delete/<?= $employee['id'] ?>">
                    <div class="button with-border">Видалити</div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="back">
    <a href="/employees">
        <div class="button">Повернутись</div>
    </a>
</div>

