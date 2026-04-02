<?php

namespace models;

use core\Model;

/**
 * @property int $id ID повідомлення
 * @property string $login Логін
 * @property string $phone_number Номер телефону
 * @property string $comment Коментар
 * @property string $created_at Створення
 */
class Contact extends Model
{
    public static $tableName = 'contact_us';

    public static function addContact($login, $phone_number, $comment = null)
    {
        $contact = new Contact();
        $contact->login = $login;
        $contact->phone_number = $phone_number;
        $contact->comment = $comment;
        $contact->save();
    }

    public static function getContactById($id)
    {
        $row = self::findById($id);
        return $row ? $row : null;
    }

    public static function deleteContact($id)
    {
        self::deleteById($id);
    }

    public static function doesContactExist($login): bool
    {
        $result = self::findByCondition(['login' => $login]);
        return !empty($result);
    }

    public static function getAllContacts()
    {
        return self::findAll();
    }

    public static function getSortedContacts($orderBy, $direction = 'DESC')
    {
        return self::sortedSome($orderBy, $direction);
    }
}
