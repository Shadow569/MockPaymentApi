<?php

namespace App\StorageAdapter;

class MysqlAdapter implements Interfaces\DatabaseStorageAdapterInterface
{
    private \PDO $adapter;

    public function __construct()
    {
        $host = getenv('MYSQL_HOST');
        $database = getenv('MYSQL_DB');
        $username = getenv('MYSQL_USER');
        $password = getenv('MYSQL_PASSWORD');

        if(empty($host) || empty($username) || empty($password)){
            throw new \Error("Database connection information is not configured!");
        }

        $connectionDsn = "mysql:host=$host;";
        if(!empty($database)){
            $connectionDsn .= "dbname=$database";
        }

        $this->adapter = new \PDO(
            $connectionDsn,
            $username,
            $password,
            array(
                \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
            )
        );

        $this->adapter->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }

    public function getAdapter(): \PDO
    {
        return $this->adapter;
    }
}