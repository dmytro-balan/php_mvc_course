<?php
/** @var array $errors */
/** @var array $model */

$this->Title = 'Додавання працівника';
?>
<div>
    <form class="form-wrap" action="" method="post" enctype="multipart/form-data">
        <div class="info">
            <div class="title">
                <h1>Додавання працівника</h1>
            </div>
        </div>
        <div class="form-part">
            <div>
                <label for="title">Прізвище та ім'я</label>
            </div>
            <div>
                <input type="text" name="name" id="name"
                       value="<?= isset($model['name']) ? htmlspecialchars($model['name']) : '' ?>"
                       placeholder="Прізвище та ім'я">
            </div>
            <?php if (!empty($errors['name'])): ?>
                <div class="error">
                    <p><?= htmlspecialchars($errors['name']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <div>
                <label for="position">Посада</label>
            </div>
            <div>
                <input type="text" name="position" id="position"
                       value="<?= isset($model['position']) ? htmlspecialchars($model['position']) : '' ?>" placeholder="Посада">
            </div>
            <?php if (!empty($errors['position'])): ?>
                <div class="error">
                    <p><?= htmlspecialchars($errors['position']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <div>
                <label for="description">Опис</label>
            </div>
            <div>
                <input type="text" name="description" id="description"
                       value="<?= isset($model['description']) ? htmlspecialchars($model['description']) : '' ?>"
                       placeholder="Опис">
            </div>
            <?php if (!empty($errors['description'])): ?>
                <div class="error">
                    <p><?= htmlspecialchars($errors['description']); ?></p>
                </div>
            <?php endif; ?>
        </div
        <div class="form-part">
            <div>
                <label for="file">Вибрати фотографію</label>
                <p class="chosen-files"></p>

            </div>
            <div>
                <input type="file" name="file" id="file" >
            </div>
            <?php if (!empty($errors['file'])): ?>
                <div class="error">
                    <p><?= htmlspecialchars($errors['file']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part choice-buttons">
            <button class="button add" type="submit">Додати</button>
            <a href="/employees/index" class="button-cancel">
                <div class="button">Повернутись</div>
            </a>
        </div>
    </form>
</div>
<script src="/static/js/file_input.js" defer></script>
