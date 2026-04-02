<?php

namespace controllers;
use core\Controller;
use models\Comment;
use models\Users;

class CommentsController extends Controller
{
    public function actionIndex()
    {
        $comments = Comment::getComments();

        $viewPath = null;

       return $this->render($viewPath, [
            'comments' => $comments,
        ]);
    }

    public function actionAdd()
    {
        header('Content-Type: application/json');

        if (!Users::isUserLogged()) {
            echo json_encode(['success' => false, 'message' => 'Ви повинні увійти, щоб додати коментар']);
            exit;
        }

        if ($this->isPost) {
            $user_id = Users::getLoggedUserId();
            $content = $_POST['content'];
            $created_at = date('Y-m-d H:i:s');

            if (empty($content)) {
                echo json_encode(['success' => false, 'message' => 'Коментар не може бути порожнім']);
                exit;
            }

            Comment::addComment( $user_id, $content, $created_at);
            echo json_encode(['success' => true, 'message' => 'Коментар успішно додано']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Недійсний запит']);
        exit;
    }

    public function actionDelete($params)
    {
        header('Content-Type: application/json');

        if (!Users::isUserLogged()) {
            echo json_encode(['success' => false, 'message' => 'Ви повинні увійти, щоб видалити коментар']);
            exit;
        }

        $comment_id = intval($params[0]);
        $comment = Comment::findCommentById($comment_id);

        if (!$comment) {
            echo json_encode(['success' => false, 'message' => 'Error: Коментар не знайдено']);
            exit;
        }

        $user_id = Users::getLoggedUserId();

        if ($comment['user_id'] == $user_id || Users::isAdmin()) {
            Comment::deleteComment($comment_id);
            echo json_encode(['success' => true, 'message' => 'Коментар успішно видалено']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error: Ви не маєте дозволу на видалення цього коментаря']);
        }
        exit;
    }

}
