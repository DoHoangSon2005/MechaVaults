<?php

class DBConnection
{
    private $host;
    private $user;
    private $pass;
    private $dbname;
    private $conn;

    public function __construct()
    {
        $this->host = DB_HOST;
        $this->dbname = DB_NAME;
        $this->user = DB_USER;
        $this->pass = DB_PASS;

        try {
            if (DB_DRIVER === 'mysql') {
                $sqlStr = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
                $this->conn = new PDO($sqlStr, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } else {
                $sqlitePath = DB_SQLITE_PATH;
                $dir = dirname($sqlitePath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }

                $isNew = !file_exists($sqlitePath) || filesize($sqlitePath) === 0;
                $this->conn = new PDO('sqlite:' . $sqlitePath, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                $this->conn->exec('PRAGMA foreign_keys = ON;');

                if ($isNew || !$this->sqliteTableExists('users')) {
                    $this->initializeSqlite();
                }
            }
        } catch (PDOException $e) {
            $this->conn = null;
        }
    }

    public function getConnection()
    {
        return $this->conn;
    }

    private function sqliteTableExists($table)
    {
        $stmt = $this->conn->prepare("SELECT name FROM sqlite_master WHERE type = 'table' AND name = :name");
        $stmt->execute([':name' => $table]);
        return (bool) $stmt->fetchColumn();
    }

    private function initializeSqlite()
    {
        $schemaFile = APP_ROOT . '/database/schema_sqlite.sql';
        if (file_exists($schemaFile)) {
            $sql = file_get_contents($schemaFile);
            if ($sql !== false) {
                $this->conn->exec($sql);
            }
        }

        $seederFile = APP_ROOT . '/database/seeder.php';
        if (file_exists($seederFile)) {
            $seed = require $seederFile;
            if (is_callable($seed)) {
                $seed($this->conn);
            }
        }
    }
}
