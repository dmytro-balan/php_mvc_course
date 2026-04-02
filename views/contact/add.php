<?php
/** @var array $errors */
/** @var array $model */
/** @var array $user */

$this->Title = 'Додавання контакту';
?>

<div class="form-container">
    <div class="info">
        <div class="title">
            <h1>Додавання контакту</h1>
        </div>
    </div>

    <form class="form-wrap" action="" method="post">
        <div class="form-part">
            <div>
                <label for="login">Логін</label>
            </div>
            <div>
                <input type="text" name="login" id="login"
                       value="<?= htmlspecialchars($model['login'] ?? $user['login']) ?>"
                       placeholder="Логін">
                <?php if (!empty($errors['login'])): ?>
                    <div class="error">
                        <p><?= htmlspecialchars($errors['login']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-part">
            <div>
                <label for="phone_number">Номер телефону</label>
            </div>
            <div>
                <input type="text" name="phone_number" id="phone_number"
                       value="<?= isset($model['phone_number']) ? htmlspecialchars($model['phone_number']) : '' ?>"
                       placeholder="Номер телефону">
                <?php if (!empty($errors['phone_number'])): ?>
                    <div class="error">
                        <p><?= htmlspecialchars($errors['phone_number']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-part">
            <div>
                <label for="comment">Коментар (не обов'язково)</label>
            </div>
            <div>
                <textarea name="comment" id="comment" placeholder="Ваш коментар"><?= htmlspecialchars($model['comment'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="form-part choice-buttons">
            <button class="button add" type="submit">Додати</button>
            <a href="/" class="button-cancel">
                <div class="button">Відміна</div>
            </a>
        </div>
    </form>
</div>
<script src="/static/js/file_input.js" defer></script>