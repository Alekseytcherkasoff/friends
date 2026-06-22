<?php

class Admin
{
    public static function selectAllUsers() 
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `user` WHERE `flag` = 0');
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['login'] = $row['login'];
            $groups[$i]['password'] = $row['password'];
            $groups[$i]['surname'] = $row['surname'];
            $groups[$i]['name'] = $row['name'];
            $groups[$i]['patronymic'] = $row['patronymic'];
            $i++;
         } 
        return $groups; 
    }
    
    public static function DelUserById($id)
    {
        $db = Db::getConnection();
        $sql = 'DELETE FROM `user` WHERE `user`.`id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        return $result->execute();
    }


    public static function delAllParticipant($id) 
    {
        $db = Db::getConnection();
        $sql = 'DELETE FROM `participant` WHERE `user`.`event` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        return $result->execute();
    }


    public static function delOneEvent($id)
    {
        $db = Db::getConnection();
        $sql = 'DELETE FROM `event` WHERE `event`.`id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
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
        return $FIO;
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
            $groups[$i]['surname'] = self::getFioById($row['user'])['surname'];
            $groups[$i]['name'] = self::getFioById($row['user'])['name'];
            $groups[$i]['patronymic'] = self::getFioById($row['user'])['patronymic'];
            $groups[$i]['description'] = $row['description'];
            $i++;
         } 
        return $groups; 
    }


}