<?php

class DatabaseConnection{
    public static $serverName = 'localhost';
    public static $userName = 'root';
    public static $password = 'Mysql@2005';
    public static $databaseName = 'vishnu_crownlink';
    public static $actualConnection = null;


    public static function connection(){
        if(self::$actualConnection == null){
            $temp = new  mysqli(self::$serverName,self::$userName,self::$password,self::$databaseName);
            if($temp){
                self::$actualConnection = $temp;
                return self::$actualConnection;
            }
            else{
                echo("Error connection");
                die("Error In Connection With Database");
            }
        }
        else{
            return self::$actualConnection;
        }
    }
}

