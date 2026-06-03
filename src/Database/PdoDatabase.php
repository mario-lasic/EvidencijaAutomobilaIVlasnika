<?php

    namespace Database;

    use PDO;
    use PDOException;

    class PdoDatabase
    {
        private static ?PdoDatabase $instance = null;
        private PDO $connection;

        private function __construct()
        {
            try {
                $this->connection = new PDO(
                    "mysql:host=localhost;dbname=baza_automobila;charset=utf8mb4",
                    "auto_user",
                    "123456"
                );

                $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("PDO Greška: " . $e->getMessage());
            }
        }

        public static function getInstance(): PdoDatabase
        {
            if (self::$instance === null) {
                self::$instance = new PdoDatabase();
            }

            return self::$instance;
        }

        public function getConnection(): PDO
        {
            return $this->connection;
        }
    }