<?php
/** @var array $user */


$this->Title = 'Профіль користувача';
?>
<div class="main_profile">
    <div class="easyFinance">
        <h1>Профіль користувача</h1>
    </div>
</div>
<div class="profile_block">
    <p>Ім'я:<span><?= htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']) ?></span></p>
    <p>Статус користувача: <?= $user['access_level'] == 2 ? 'Адміністратор' : 'Користувач' ?></p>
    <div class="action_button">
        <div class="profile-buttons">
            <a href="/users/edit/<?= $user['id'] ?>">
                <div class="button">Пароль</div>
            </a>
        </div>
        <div class="profile-buttons">
            <a href="/users/delete/<?= $user['id'] ?>">
                <div class="button">Видалити</div>
            </a>
        </div>
    </div>
</div>