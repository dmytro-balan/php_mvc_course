<?php

namespace models;

use core\Core;
use core\Model;

/**
 * @property  int $id ID працівника
 * @property  string $name Ім'я працівника
 * @property  string $position Посада працівника
 * @property  string $photo URL фото працівника
 * @property  string $description Короткий опис працівника
 */
class Employees extends Model
{
    public static $tableName = 'employees';

    public static function addEmployee($name, $position, $photo, $description)
    {
        $employee = new Employees();
        $employee->name = $name;
        $employee->position = $position;
        $employee->description = $description;

        if ($photo['error'] === UPLOAD_ERR_OK) {
            $fileName = basename($photo['name']);
            $tmpFilePath = $photo['tmp_name'];
            $newPath = "files/employees/{$fileName}";
            if (move_uploaded_file($tmpFilePath, $newPath)) {
                $employee->photo = $fileName;
            } else {
                throw new \Exception('File upload error');
            }
        }
        $employee->save();
    }

    public static function changePhoto($id, $newPhoto)
    {
        $employee = self::findById($id);

        if (is_array($employee)) {
            $employee = (object)$employee;
        }

        if ($employee) {
            if ($newPhoto['error'] === UPLOAD_ERR_OK) {
                $fileName = basename($newPhoto['name']);
                $tmpFilePath = $newPhoto['tmp_name'];
                $newPath = "files/employees/{$fileName}";
                if (move_uploaded_file($tmpFilePath, $newPath)) {
                    $employee->photo = $fileName;
                    self::updateEmployee($id, ['photo' => $fileName]);
                    return $fileName;
                } else {
                    throw new \Exception('File upload error');
                }
            } else {
                throw new \Exception('File upload error');
            }
        } else {
            throw new \Exception('News not found');
        }
    }


    public static function getEmployeeById($id)
    {
        $row = self::findById($id);
        return $row ? $row : null;
    }


    public static function deleteEmployee($id)
    {
        self::deleteById($id);
    }


    public static function doesEmployeeExist($name): bool
    {
        $result = self::findByCondition(['name' => $name]);
        return !empty($result);
    }


    public static function updateEmployee($id, $fields)
    {
        self::update($id, $fields);
    }


    public static function getAllEmployees()
    {
        return self::findAll();
    }

}
