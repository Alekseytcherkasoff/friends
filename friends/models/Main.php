<?php

class Main
{

    /**
     * Проверяем существует ли пользователь с заданными $login и $password
     * @param string $login
     * @param string $password
     * @return mixed : ingeger user id or false
     */
    public static function checkUserData($login, $password)
    {
        $db = Db::getConnection();

        $sql = 'SELECT * FROM user WHERE login = :login AND password = :password';
        $result = $db->prepare($sql);
        $result->bindParam(':login', $login, PDO::PARAM_STR);
        $result->bindParam(':password', $password, PDO::PARAM_STR);
        $result->execute();
        $user = $result->fetch();
        if ($user) {
            return $user['id'];
        }
        return false;
    }


    /**
     * Запоминаем пользователя
     * @param string $login
     * @param string $password
     */
    public static function auth($userId)
    {
        $_SESSION['user'] = $userId;

        $db = Db::getConnection();
        $result = $db->query('SELECT flag from user WHERE id=' . $userId);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $flag = $result->fetch();
        $_SESSION['flag'] = $flag['flag'];
        return true;

    }

    public static function insertUser($login, $password, $name, $surname, $patronymic)
    {
        $db = Db::getConnection();
        $sql = 'INSERT INTO user (login, password, name, surname, patronymic) '
        . 'VALUES (:login, :password, :name, :surname, :patronymic)';
        
        $result = $db->prepare($sql);
        $result->bindParam(':login', $login, PDO::PARAM_STR);
        $result->bindParam(':password', $password, PDO::PARAM_STR);
        $result->bindParam(':name', $name, PDO::PARAM_STR);
        $result->bindParam(':surname', $surname, PDO::PARAM_STR);
        $result->bindParam(':patronymic', $patronymic, PDO::PARAM_STR);
        return $result->execute();
    }


    public static function insertDatePlace($time, $place, $date, $client)
    {
        $db = Db::getConnection();
        $sql = 'INSERT INTO place (time, place, date, client) '
        . 'VALUES (:time, :place, :date, :client)';
        
        $result = $db->prepare($sql);
        $result->bindParam(':time', $time, PDO::PARAM_STR);
        $result->bindParam(':place', $place, PDO::PARAM_INT);
        $result->bindParam(':date', $date, PDO::PARAM_STR);
        $result->bindParam(':client', $client, PDO::PARAM_STR);
        return $result->execute();
    }


    public static function getFioById($id)
    {
        $db = Db::getConnection();
        $sql = 'SELECT * from `user` WHERE `id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $result->execute();
        $FIO = $result->fetch();
        return $FIO['surname'].' '.$FIO['name'].' '.$FIO['patronymic'];
    }

    public static function selectAllPlaces() 
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `place` ORDER BY `date`, `time`, `place` ');
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['place'] = $row['place'];
            $groups[$i]['date'] = $row['date'];
            $groups[$i]['time'] = $row['time'];
            if($row['client'] == 'Незарегистрированный')
            {$groups[$i]['client'] = $row['client'];}
            else{$groups[$i]['client'] = self::getFioById($row['client']);}
            
            $i++;
         } 
        return $groups; 
    }
    

    

    public static function getDataManager($id)
    {
        $db = Db::getConnection();
        $sql = 'SELECT `surname`, `name`, `patronymic`, `avatar` from `user` WHERE `id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $result->execute();
        return $result->fetch();
    }

    public static function getParticipant($id)
    {
        $db = Db::getConnection();
        $sql = 'SELECT COUNT(`id`) FROM `participant` WHERE `event` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $result->execute();
        $res = $result->fetch();
        return $res['COUNT(`id`)'];
    }

    public static function selectAllEvents() 
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `event` ORDER BY `date`, `time` ');
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['time'] = $row['time'];
            $groups[$i]['date'] = $row['date'];
            $groups[$i]['title'] = $row['title'];
            $groups[$i]['description'] = $row['description'];
            $groups[$i]['manager'] = self::getDataManager($row['user']);
            $groups[$i]['participant'] = self::getParticipant($row['id']);
            $i++;
         } 
        return $groups; 
    }

    public static function sign_up($event, $user)
    {
        $db = Db::getConnection();
        $sql = 'INSERT INTO participant (event, user) VALUES (:event, :user)';
        
        $result = $db->prepare($sql);
        $result->bindParam(':event', $event, PDO::PARAM_INT);
        $result->bindParam(':user', $user, PDO::PARAM_INT);
        return $result->execute();
    }

}
