<?php

    namespace Database;

    use Exception;
    use mysqli;

    class SqliDatabase
    {
        private static ?SqliDatabase $instance = null;
        private mysqli $connection;

        private function __construct()
        {
            try {
                $this->connection = new mysqli(
                    "localhost",
                    "auto_user",
                    "123456",
                    "baza_automobila"
                );

                if ($this->connection->connect_error) {
                    die("Greška kod spajanja: " . $this->connection->connect_error);
                }
            } catch (Exception $e) {
                throw new Exception("Database konekcijska greška: " . $e->getMessage());
            }

        }

        public static function getInstance(): SqliDatabase
        {
            if (self::$instance == null) {
                self::$instance = new SqliDatabase();
            }
            return self::$instance;
        }

        public function getConnection(): mysqli
        {
            return $this->connection;
        }

        private function __clone()
        {
        }
    }