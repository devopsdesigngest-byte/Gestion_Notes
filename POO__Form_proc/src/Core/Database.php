<?php

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    private static function getInstance(): PDO|null
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        try {
            $dsn = "pgsql:host=localhost;dbname=gestion_note";
            self::$instance = new PDO($dsn, "postgres", "12345");
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return self::$instance;
        } catch (PDOException $e) {
            die("Erreur PostgreSQL : " . $e->getMessage());
            return null;
        }
    }

    public static function beginTransaction(): bool
    {
        return self::getInstance()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::getInstance()->commit();
    }

    public static function rollBack(): bool
    {
        return self::getInstance()->inTransaction()
            ? self::getInstance()->rollBack() : false;
    }

    public static function query(string $sql, bool $single = true): mixed
    {
        $query = self::getInstance()->query($sql);
        return $single ? $query->fetch() : $query->fetchAll(PDO::FETCH_OBJ);
    }

    private static function prepare(string $sql, array $datas): PDOStatement
    {
        $prepare = Database::getInstance()->prepare($sql);
        $prepare->execute($datas);
        return $prepare;
    }

    public static function executeQuery(string $sql, array $datas, bool $single = true): mixed
    {
        $statement = self::prepare($sql, $datas);
        return $single ? $statement->fetch() : $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public static function executeUpdate(string $sql, array $datas): int|string
    {
        $statement = self::prepare($sql, $datas);
        return (str_starts_with(strtoupper(trim($sql)), 'INSERT')) ? self::getInstance()->lastInsertId() : $statement->rowCount();
    }

    public static function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM $tableName";
        return self::query($sql, false);
    }
}