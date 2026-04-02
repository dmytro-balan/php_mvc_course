<?php

namespace controllers;

use core\Controller;
use models\Employees;
use models\Users;

class EmployeesController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function actionIndex()
    {
        $rows = Employees::getAllEmployees();
        return $this->render(null, ['rows' => $rows]);
    }

    public function actionAdd()
    {
        if (!Users::isAdmin()) {
            $this->addErrorMessage('Ви не маєте прав адміністратора');
            return $this->redirect('/users/login');
        }

        $model = [
            'name' => '',
            'position' => '',
            'description' => '',
        ];

        if ($this->isPost) {
            $errors = [];
            $model = $_POST;

            if (Employees::doesEmployeeExist($_POST['name'])) {
                $errors['name'] = "Такий працівник існує";
            }
            if (empty($_POST['name'])) {
                $errors['name'] = 'Без назви';
            }
            if (empty($_POST['position'])) {
                $errors['position'] = 'Жодної посади';
            }
            if (empty($_POST['description'])) {
                $errors['description'] = 'Без опису';
            }
            if (empty($_FILES['file']['tmp_name'])) {
                $errors['file'] = 'Немає файлу';
            } else {
                $fileError = $_FILES['file']['error'];
                if ($fileError !== UPLOAD_ERR_OK) {
                    $errors['file'] = 'Помилка завантаження файлу';
                }
            }

            if (count($errors) > 0) {
                return $this->render(null, [
                    'errors' => $errors,
                    'model' => $model,
                ]);
            } else {
                Employees::addEmployee($_POST['name'], $_POST['position'], $_FILES['file'], $_POST['description']);
                return $this->redirect('/employees');
            }
        }

        return $this->render(null, ['model' => $model]);
    }

    public function actionDelete($params)
    {
        $id = intval($params[0]);
        $yes = isset($params[1]) && $params[1] === 'yes';

        if (!Users::isAdmin()) {
            $this->addErrorMessage('Ви не маєте прав адміністратора');
            return $this->redirect('/users/login');
        }

        if ($id > 0) {
            $employee = Employees::getEmployeeById($id);
            if (!$employee) {
                $this->addErrorMessage('Error: Працівника не знайдено');
                return $this->render();
            }

            if ($yes) {
                $filePath = 'files/employees/' . $employee['photo'];
                if (is_file($filePath)) {
                    unlink($filePath);
                }
                Employees::deleteEmployee($id);
                return $this->redirect('/employees');
            }

            return $this->render(null, [
                'employee' => $employee
            ]);
        } else {
            $this->addErrorMessage('Error: Неправильний працівник ID');
            return $this->render();
        }
    }

    public function actionEdit($params)
    {
        $id = intval($params[0]);

        if (!Users::isAdmin()) {
            $this->addErrorMessage('Ви не маєте прав адміністратора');
            return $this->redirect('/users/login');
        }

        if ($id > 0) {
            $employee = Employees::getEmployeeById($id);
            if (!$employee) {
                $this->addErrorMessage('Error: Працівника не знайдено');
                return $this->render();
            }

            if ($this->isPost) {
                $errors = [];
                $model = $_POST;

                if (empty($model['name'])) {
                    $errors['name'] = 'Без назви';
                }
                if (empty($model['position'])) {
                    $errors['position'] = 'Жодної посади';
                }
                if (empty($model['description'])) {
                    $errors['description'] = 'Без опису';
                }

                if (count($errors) > 0) {
                    return $this->render(null, [
                        'errors' => $errors,
                        'model' => $model,
                        'employee' => $employee,
                    ]);
                } else {
                    Employees::updateEmployee($id, $model);

                    if (!empty($_FILES['file']['tmp_name'])) {
                        Employees::changePhoto($id, $_FILES['file']);
                    }

                    return $this->redirect('/employees');
                }
            }

            return $this->render(null, [
                'employee' => $employee,
                'model' => $employee,
            ]);
        } else {
            $this->addErrorMessage('Error: Неправильний працівник ID');
            return $this->render();
        }
    }

    public function actionView($params)
    {
        $id = intval($params[0]);
        $employee = Employees::getEmployeeById($id);

        if (!$employee) {
            $this->addErrorMessage('Error: Працівника не знайдено');
            return $this->redirect('/employees');
        }

        return $this->render(null, [
            'employee' => $employee,
        ]);
    }
}
