<?php

class User
{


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

    public static function insertEvent($time, $date, $title, $description, $user)
    {
        $db = Db::getConnection();
        $sql = 'INSERT INTO event (time, date, title, description, user) '
        . 'VALUES (:time, :date, :title, :description, :user)';
        
        $result = $db->prepare($sql);
        $result->bindParam(':time', $time, PDO::PARAM_STR);
        $result->bindParam(':date', $date, PDO::PARAM_STR);
        $result->bindParam(':title', $title, PDO::PARAM_STR);
        $result->bindParam(':description', $description, PDO::PARAM_STR);
        $result->bindParam(':user', $user, PDO::PARAM_INT);
        return $result->execute();
    }

    public static function insertNewAvatar($user, $avatar)
    {
        $db = Db::getConnection();
        $sql = 'UPDATE `user` SET `avatar` = :avatar WHERE `user`.`id` = :user';
        
        $result = $db->prepare($sql);
        $result->bindParam(':avatar', $avatar, PDO::PARAM_STR);
        $result->bindParam(':user', $user, PDO::PARAM_INT);
        return $result->execute();
    }
    
    public static function selectAllEventsById($user) 
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `event` WHERE `user` = '.$user.' ORDER BY `date`, `time` ');
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['time'] = $row['time'];
            $groups[$i]['date'] = $row['date'];
            $groups[$i]['title'] = $row['title'];
            $groups[$i]['description'] = $row['description'];
            $i++;
         } 
        return $groups; 
    }

    public static function getEvent($id) 
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `event` WHERE `id` = '.$id.' ORDER BY `date`, `time` ');
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['time'] = $row['time'];
            $groups[$i]['date'] = $row['date'];
            $groups[$i]['title'] = $row['title'];
            $groups[$i]['description'] = $row['description'];
            $i++;
         } 
        return $groups; 
    }
    
    
    public static function selectAllMyEventsById($user)
    {
        $db = Db::getConnection();
        $result = $db->query('SELECT * from `participant` WHERE `user` = '.$user);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        $groups = array();
        $i = 0;
        while($row = $result->fetch()){
            $groups[$i]['id'] = $row['id'];
            $groups[$i]['event'] = $row['event'];
            $groups[$i]['time'] = self::getEvent($row['event'])[0]['time'];
            $groups[$i]['date'] = self::getEvent($row['event'])[0]['date'];
            $groups[$i]['title'] = self::getEvent($row['event'])[0]['title'];
            $groups[$i]['description'] = self::getEvent($row['event'])[0]['description'];

            $i++;
         } 
        return $groups; 
    }
  
    public static function delOneEvent($id)
    {
        $db = Db::getConnection();
        $sql = 'DELETE FROM `event` WHERE `event`.`id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        return $result->execute();
    }

    public static function delOneParticipation($id)
    {
        $db = Db::getConnection();
        $sql = 'DELETE FROM `participant` WHERE `participant`.`id` = :id';
        $result = $db->prepare($sql);
        $result->bindParam(':id', $id, PDO::PARAM_INT);
        return $result->execute();
    }
    

}
