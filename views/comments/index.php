<?php
/** @var array $comments */

$this->Title = 'Відгуки';

use models\Users;

?>

<div class="comments-section">
    <h1>Відгуки</h1>
    <?php if (Users::isUserLogged()): ?>
        <div class="comment-form">
            <form action="/comments/add" method="post" >
                <div class="form-group">
                    <label for="content">Додати відгук:</label>
                    <input name="content" id="content" class="input-comment" placeholder="Коментар">
                </div>
                <button class="button addComment" type="submit">Додати</button>
            </form>
        </div>
    <?php else: ?>
        <p>Увійдіть, щоб залишити коментар.</p>
    <?php endif; ?>
    <div class="comments-list">
        <?php foreach ($comments as $comment): ?>
            <div class="comment-item" data-comment-id="<?= $comment['id'] ?>">
                <p><strong><?= htmlspecialchars($comment['username']) ?>
                        :</strong> <?= htmlspecialchars($comment['content']) ?></p>
                <p class="comment-meta">Створено: <?= htmlspecialchars($comment['created_at']) ?></p>

                <?php if (Users::isUserLogged() && (Users::getLoggedUserId() == $comment['user_id'] || Users::isAdmin())): ?>
                    <form action="/comments/delete/<?= $comment['id'] ?>" method="post">
                        <button class="button delete" data-comment-id="<?= $comment['id'] ?>">Видалити</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

