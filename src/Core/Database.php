<?php
// namespace App\Core;
// use PDOException;
// use PDOStatement;
// use PDO;
// class Database
// {

//     private function __construct()
//     {
//     }

//     private static function getInstance(): PDO|null
//     {
//         try {
//             $instance = null;
//             $dsn = "pgsql:host=localhost;dbname=gestion_note";
//             $instance = new PDO($dsn, "postgres", "12345");
//             $instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//             return $instance;
//         } catch (PDOException $e) {
//             echo("Erreur PostgreSQL : " . $e->getMessage());
//             return null;
//         }
//     }

//     public static function query(string $sql, bool $single = true): mixed
//     {
//         $query = self::getInstance()->query($sql);
//         return $single ? $query->fetch() : $query->fetchAll(PDO::FETCH_OBJ);
//     }

//     private static function prepare(string $sql, array $datas): PDOStatement
//     {
//         $prepare = Database::getInstance()->prepare($sql);
//         $prepare->execute($datas);
//         return $prepare;
//     }

//     public static function executeQuery(string $sql, array $datas, bool $single = true): mixed
//     {
//         $statement = self::prepare($sql, $datas);
//         return $single ? $statement->fetch() : $statement->fetchAll(PDO::FETCH_OBJ);
//     }

//     public static function executeUpdate(string $sql, array $datas): int|string
//     {
//         $statement = self::prepare($sql, $datas);
//         return (str_starts_with(strtoupper(trim($sql)), 'INSERT')) ? self::getInstance()->lastInsertId() : $statement->rowCount();
//     }

//     public static function getAllData(string $tableName): array
//     {
//         $sql = "SELECT * FROM $tableName";
//         return self::query($sql, false);
//     }
// }





namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    private static function getInstance(): PDO
    {
        if (self::$instance === null) {

            try {

                $dsn = "pgsql:host=localhost;dbname=gestion_note";

                self::$instance = new PDO(
                    $dsn,
                    "postgres",
                    "12345"
                );

                self::$instance->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

            } catch (PDOException $e) {

                die("Erreur PostgreSQL : " . $e->getMessage());
            }
        }

        return self::$instance;
    }

    public static function query(
        string $sql,
        bool $single = true
    ): mixed {

        $query = self::getInstance()->query($sql);

        return $single
            ? $query->fetch()
            : $query->fetchAll(PDO::FETCH_OBJ);
    }

    private static function prepare(
        string $sql,
        array $datas
    ): PDOStatement {

        $prepare = self::getInstance()->prepare($sql);

        $prepare->execute($datas);

        return $prepare;
    }

    public static function executeQuery(
        string $sql,
        array $datas,
        bool $single = true
    ): mixed {

        $statement = self::prepare($sql, $datas);

        return $single
            ? $statement->fetch()
            : $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public static function executeUpdate(
        string $sql,
        array $datas
    ): int|string {

        $statement = self::prepare($sql, $datas);

        return str_starts_with(
            strtoupper(trim($sql)),
            'INSERT'
        )
            ? self::getInstance()->lastInsertId()
            : $statement->rowCount();
    }

    public static function getAllData(
        string $tableName
    ): array {

        $sql = "SELECT * FROM $tableName";

        return self::query($sql, false);
    }


    public static function beginTransaction(): void
    {
        self::getInstance()->beginTransaction();
    }

    public static function commit(): void
    {
        self::getInstance()->commit();
    }

    public static function rollBack(): void
    {
        self::getInstance()->rollBack();
    }

    public static function inTransaction(): bool
    {
        return self::getInstance()->inTransaction();
    }
}











// class Database
// {
//     private static ?PDO $connection = null;

//     private function __construct()
//     {
//     }

//     public static function getConnection(): PDO
//     {
//         if (self::$connection === null) {
//             try {
//                 self::$connection = new PDO('pgsql:host=localhost; port=5432; dbname=gestion_notes', 'postgres', '12345');
//                 self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//             } catch (PDOException $e) {
//                 self::$connection = new PDO('sqlite:' . __DIR__ . '/../../erp.db');
//                 self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//                 self::$connection->exec('PRAGMA foreign_keys = ON');
//             }
//         }
//         return self::$connection;
//     }

//     public static function query(string $sql, bool $single = true)
//     {
//         $query = self::getConnection()->query($sql);
//         return $single ? ($query->fetch(PDO::FETCH_ASSOC) ?: []) : $query->fetchAll(PDO::FETCH_ASSOC);
//     }

//     public static function executeQuery(string $sql, array $datas, bool $single = true)
//     {
//         $prepare = self::getConnection()->prepare($sql);
//         $prepare->execute($datas);
//         return $single ? ($prepare->fetch(PDO::FETCH_ASSOC) ?: []) : $prepare->fetchAll(PDO::FETCH_ASSOC);
//     }

//     public static function executeUpdate(string $sql, array $datas): int
//     {
//         $prepare = self::getConnection()->prepare($sql);
//         $prepare->execute($datas);
//         return $prepare->rowCount();
//     }
// }

// class Database
// {

//     private function __construct()
//     {
//     }

//     private static function getInstance(): PDO|null
//     {
//         try {
//             $instance = null;
//             $dsn = "pgsql:host=localhost;dbname=gestion_note";
//             $instance = new PDO($dsn, "postgres", "12345");
//             $instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//             return $instance;
//         } catch (PDOException $e) {
//             die("Erreur PostgreSQL : " . $e->getMessage());
//             return null;
//         }
//     }

//     public static function query(string $sql, bool $single = true): mixed
//     {
//         $query = self::getInstance()->query($sql);
//         return $single ? $query->fetch() : $query->fetchAll(PDO::FETCH_OBJ);
//     }

//     private static function prepare(string $sql, array $datas): PDOStatement
//     {
//         $prepare = Database::getInstance()->prepare($sql);
//         $prepare->execute($datas);
//         return $prepare;
//     }

//     public static function executeQuery(string $sql, array $datas, bool $single = true): mixed
//     {
//         $statement = self::prepare($sql, $datas);
//         return $single ? $statement->fetch() : $statement->fetchAll(PDO::FETCH_OBJ);
//     }

//     public static function executeUpdate(string $sql, array $datas): int|string
//     {
//         $statement = self::prepare($sql, $datas);
//         return (str_starts_with(strtoupper(trim($sql)), 'INSERT')) ? self::getInstance()->lastInsertId() : $statement->rowCount();
//     }

//     public static function getAllData(string $tableName): array
//     {
//         $sql = "SELECT * FROM $tableName";
//         return self::query($sql, false);
//     }
// }


// function connexionDB(): PDO
// {
//     try {
//         $pdo = new PDO(
//             "pgsql:host=localhost;dbname=note;port=5432",
//             "postgres",
//             "Marou2002?"
//         );

//         $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
//         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//         return $pdo;
//     } catch (Exception $ex) {
//         die("Erreur : " . $ex->getMessage());
//     }
// }

// function deconnecteDB(): PDO
// {

//     static $pdo = null;

//     if ($pdo === null) {
//         $pdo = new PDO(
//             "pgsql:host=localhost;dbname= approvisionnement;port=5432",
//             "postgres",
//             "Marou2002?"
//         );

//         $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
//         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     }

//     return $pdo;
// }

// function query(PDO $pdo, string $sql, bool $single = true): array|false
// {
//     $query = $pdo->query($sql);

//     return $single ? $query->fetch() : $query->fetchAll();
// }

// function prepare(PDO $pdo, string $sql, array $datas): PDOStatement
// {
//     $statement = $pdo->prepare($sql);
//     $statement->execute($datas);

//     return $statement;
// }

// function executeQuery(PDO $pdo, string $sql, array $datas, bool $single = true): array|false
// {
//     $statement = prepare($pdo, $sql, $datas);

//     return $single
//         ? $statement->fetch()
//         : $statement->fetchAll();
// }

// function executeUpdate(PDO $pdo, string $sql, array $datas): int|string
// {
//     $statement = prepare($pdo, $sql, $datas);

//     if (str_starts_with(strtoupper(trim($sql)), "INSERT")) {
//         return $pdo->lastInsertId();
//     }

//     return $statement->rowCount();
// }




// function getAllTable(string $tablename):array{
// $pdo = connexionDB();
// $sql="SELECT * FROM $tablename";
// $result =query($pdo,$sql,false);
// $pdo=null;
// return $result;
// }