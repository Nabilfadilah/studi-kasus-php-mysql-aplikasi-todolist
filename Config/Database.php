<?php

// namespace config
namespace Config {

    // class database, koneksi
    class Database
    {
        // function connnection
        static function getConnection(): \PDO
        {
            $host = "localhost";
            $port = 3306;
            $database = "belajar_php_todolist";
            $username = "root";
            $password = "";

            // jalankan  koneksi
            return new \PDO("mysql:host=$host:$port;dbname=$database", $username, $password);
        }
    }
}
