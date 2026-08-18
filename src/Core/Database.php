<?php 
class Database {
    private static ?PDO $connection = null;

    private function __construct() {
    }

    public static function getConnection() : PDO {
        if(self::$connection === null) {
            try {
                self::$connection = new PDO('pgsql:host=localhost; port=5432; dbname=gestion_notes', 'postgres', '12345');
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                self::$connection = new PDO('sqlite:' . __DIR__ . '/../../erp.db');
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->exec('PRAGMA foreign_keys = ON');
            }
        }
        return self::$connection;
    }

    public static function query(string $sql, bool $single = true) {
        $query = self::getConnection()->query($sql);
        return $single ? ($query->fetch(PDO::FETCH_ASSOC) ?: []) : $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function executeQuery(string $sql, array $datas, bool $single = true) {
        $prepare = self::getConnection()->prepare($sql);
        $prepare->execute($datas);
        return $single ? ($prepare->fetch(PDO::FETCH_ASSOC) ?: []) : $prepare->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function executeUpdate(string $sql, array $datas): int {
        $prepare = self::getConnection()->prepare($sql);
        $prepare->execute($datas);
        return $prepare->rowCount();
    }
}