<?php

namespace controllers;

use core\Controller;
use models\Contact;
use models\Users;

class ContactController extends Controller
{
    public function actionIndex()
    {
        $contacts = Contact::getAllContacts();
        $viewPath = null;

        return  $this->render($viewPath, ['contacts' => $contacts]);


    }

    public function actionAdd()
    {
        if (!Users::isUserLogged()) {
            $this->addErrorMessage('Ви не увійшли!');
            return $this->redirect('/users/login');
        }

        $userId = Users::getLoggedUserId();

        if (!$userId) {
            return $this->redirect('/users/login');
        }

        $user = Users::findById($userId);

        $model = [
            'login' => $user['login'] ?? '',
            'phone_number' => '',
            'comment' => ''
        ];

        if ($this->isPost) {
            $errors = [];
            $model = $_POST;

            if (empty($_POST['login'])) {
                $errors['login'] = 'Логін є обов\'язковим.';
            }
            if (empty($_POST['phone_number'])) {
                $errors['phone_number'] = 'Номер телефону є обов\'язковим.';
            }

            if (count($errors) > 0) {
                return $this->render(null, [
                    'errors' => $errors,
                    'model' => $model,
                    'user' => $user
                ]);
            } else {
                try {
                    Contact::addContact($_POST['login'], $_POST['phone_number'], $_POST['comment']);
                    $this->addSuccessMessage('Контакт успішно додано');
                    return $this->redirect('/');
                } catch (\Exception $e) {
                    $errors['general'] = 'Помилка при додаванні контакту: ' . $e->getMessage();
                    return $this->render(null, [
                        'errors' => $errors,
                        'model' => $model,
                        'user' => $user
                    ]);
                }
            }
        }

        return $this->render(null, ['model' => $model, 'user' => $user]);
    }



    public function actionDelete($params)
    {
        $id = intval($params[0]);
        $yes = isset($params[1]) && $params[1] === 'yes';


        if (!$id) {
            $this->addErrorMessage('Невірний ID.');
            return $this->render();
        }


        if ($yes) {
            Contact::deleteContact($id);
            return $this->redirect('/contact');
        }

        return $this->render('contact/delete.php', [
            'id' => $id
        ]);
    }

    public function actionSort($params)
    {
        $field = $params[0];
        $contacts = Contact::getSortedContacts($field);
        return $this->render('views/contact/index.php', ['contacts' => $contacts]);
    }

}
