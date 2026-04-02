<?php
/** @var array $employee */

$this->Title = 'Видалити';
?>
<div class="form-wrap">
    <form action="" method="post">
        <div class="info">
            <h1>Видалити працівника "<?= $employee['name'] ?>"?</h1>
        </div>
        <div class="form-part">
            <div>
                <label for="title">Працівник</label>
            </div>
            <div>
                <input type="text" name="name" id="name" value="<?= $employee['name'] ?>" readonly="readonly">
            </div>
        </div>
        <div class="form-part choice-buttons">
            <a href="/employees/delete/<?= $employee['id'] ?>/yes">
                <div class="button"> Видалити</div>
            </a>
            <a href="/employees" class="button-cancel">
                <div class="button">Відмінити</div>
            </a>
        </div>
    </form>
</div>