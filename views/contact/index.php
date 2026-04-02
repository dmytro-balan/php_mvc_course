<?php
/** @var array $contacts */

use models\Users;

$this->Title = 'Контаки';
?>
<div class="sort">
    <div class="sort-wrap">
        <select name="select" id="select" data-module="contact">
            <option value="id">Створення</option>
            <option value="default" selected>Звичайно</option>
        </select>
        <a href="" id="sort-link">
            <div class="button">Сортувати</div>
        </a>
    </div>
</div>
<table class="contacts-table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Логін</th>
        <th>Номер телефону</th>
        <th>Коментар</th>
        <th>Дата створення</th>
        <th>Дії</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td><?= htmlspecialchars($contact['id']) ?></td>
            <td><?= htmlspecialchars($contact['login']) ?></td>
            <td><?= htmlspecialchars($contact['phone_number']) ?></td>
            <td><?= htmlspecialchars($contact['comment']) ?></td>
            <td><?= htmlspecialchars($contact['created_at']) ?></td>
            <td>
                <a href="/contact/delete/<?= $contact['id'] ?>/yes" class="delete-link">Видалити</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
