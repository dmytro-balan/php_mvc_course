<?php
/** @var array $employee*/
/** @var array $errors */

/** @var array $model */


$this->Title = 'Редагування працівника';
?>
<div>
    <form class="form-wrap" action="" method="post" enctype="multipart/form-data">
        <div class="info">
            <div class="title">
                <h1>Редагування працівника</h1>
            </div>
        </div>
        <div class="form-part">
            <div>
                <label for="title">Призвіще та ім'я</label>
            </div>
            <div>
                <input type="text" name="name" id="name"
                       value="<?= htmlspecialchars($model['name'] ?? $employee['name']) ?>">
            </div>
            <?php if (!empty($errors['name'])): ?>
                <div class="error">
                    <p><?= $errors['name']; ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <div>
                <label for="link">Посада</label>
            </div>
            <div>
                <input type="text" name="position" id="position"
                       value="<?= htmlspecialchars($model['position'] ?? $employee['position']) ?>">
            </div>
            <?php if (!empty($errors['position'])): ?>
                <div class="error">
                    <p><?= $errors['position']; ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <div>
                <label for="description">Опис</label>
            </div>
            <div>
                <input type="text" name="description" id="description"
                       value="<?= htmlspecialchars($model['description'] ?? $employee['description']) ?>">
            </div>
            <?php if (!empty($errors['description'])): ?>
                <div class="error">
                    <p><?= $errors['description']; ?></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <?php $filePath = 'files/employees/' . $employee['photo']; ?>
            <?php if (is_file($filePath)) : ?>
                <div class="form-photo">
                    <img src="/<?= $filePath ?>" alt="">
                </div>
            <?php else: ?>
                <div class="form-photo">
                    <img src="/files/images/no-image.jpg" alt="">
                </div>
            <?php endif; ?>
        </div>
        <div class="form-part">
            <div>
                <label for="file">Вибрати фотографію</label>
                <p class="chosen-files"></p>
            </div>
            <div>
                <input type="file" name="file" id="file" accept="image/jpeg">
            </div>
        </div>
        <div class="choice-buttons">
            <button class="button add" type="submit">Зберегти</button>
            <a href="/employees" class="button-cancel">
                <div class="button">Відмінити</div>
            </a>
        </div>
    </form>
</div>
<script src="/static/js/file_input.js"></script>