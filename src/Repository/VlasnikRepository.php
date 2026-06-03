<?php

    namespace Repository;

    use Database\SqliDatabase;
    use Exception;
    use Models\Vlasnik;

    class VlasnikRepository
    {
        private $connection;

        public function __construct()
        {
            $this->connection = SqliDatabase::getInstance()->getConnection();
        }

        public function getAll(): array
        {
            try {
                $sql = "SELECT * FROM vlasnici ORDER BY id DESC";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                if (!$stmt->execute()) {
                    throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
                }

                $result = $stmt->get_result();

                $data = [];

                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }

                $stmt->close();

                return $data;
            } catch (Exception $e) {
                throw new Exception("Greška kod dohvata vlasnika: " . $e->getMessage());
            }
        }

        public function countAll(): int
        {
            try {
                $sql = "SELECT COUNT(*) AS total FROM vlasnici";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->execute();

                $result = $stmt->get_result();
                $row = $result->fetch_assoc();

                $stmt->close();

                return (int)$row["total"];
            } catch (Exception $e) {
                throw new Exception("Greška kod brojanja vlasnika: " . $e->getMessage());
            }
        }

        public function getPaginated(int $limit, int $offset): array
        {
            try {
                $sql = "SELECT * FROM vlasnici
                ORDER BY id DESC
                LIMIT ? OFFSET ?";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->bind_param("ii", $limit, $offset);

                $stmt->execute();

                $result = $stmt->get_result();

                $data = [];

                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }

                $stmt->close();

                return $data;
            } catch (Exception $e) {
                throw new Exception("Greška kod pagination vlasnika: " . $e->getMessage());
            }
        }

        public function search(string $pojam): array
        {
            $sql = "SELECT * FROM vlasnici
                WHERE ime LIKE ?
                   OR prezime LIKE ?
                   OR email LIKE ?";

            $stmt = $this->connection->prepare($sql);

            if (!$stmt) {
                throw new Exception("Priprema upita ne valja: " . $this->connection->error);
            }

            $search = "%" . $pojam . "%";

            $stmt->bind_param("sss", $search, $search, $search);

            if (!$stmt->execute()) {
                throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
            }

            $result = $stmt->get_result();

            $data = [];

            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }

            $stmt->close();

            return $data;
        }

        public function insert(Vlasnik $vlasnik): bool
        {
            try {
                $sql = "INSERT INTO vlasnici (ime, prezime, email, aktivan)
                    VALUES (?, ?, ?, ?)";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->bind_param(
                    "sssi",
                    $vlasnik->ime,
                    $vlasnik->prezime,
                    $vlasnik->email,
                    $vlasnik->aktivan
                );

                if (!$stmt->execute()) {
                    throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
                }

                $stmt->close();

                return true;
            } catch (Exception $e) {
                throw new Exception("Greška kod inserta vlasnika: " . $e->getMessage());
            }
        }

        public function getById(int $id): ?array
        {
            try {
                $sql = "SELECT * FROM vlasnici WHERE id = ?";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->bind_param("i", $id);

                if (!$stmt->execute()) {
                    throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
                }

                $result = $stmt->get_result();

                $data = $result->fetch_assoc() ?: null;

                $stmt->close();

                return $data;
            } catch (Exception $e) {
                throw new Exception("Greška kod dohvata vlasnika po ID-u: " . $e->getMessage());
            }
        }

        public function update(Vlasnik $vlasnik): bool
        {
            try {
                $sql = "UPDATE vlasnici
                    SET ime = ?, prezime = ?, email = ?, aktivan = ?
                    WHERE id = ?";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->bind_param(
                    "sssii",
                    $vlasnik->ime,
                    $vlasnik->prezime,
                    $vlasnik->email,
                    $vlasnik->aktivan,
                    $vlasnik->id
                );

                if (!$stmt->execute()) {
                    throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
                }

                $stmt->close();

                return true;
            } catch (Exception $ex) {
                throw new Exception("Greška kod update vlasnika: " . $ex->getMessage());
            }
        }

        public function delete(int $id): bool
        {
            try {
                $sql = "DELETE FROM vlasnici WHERE id = ?";

                $stmt = $this->connection->prepare($sql);

                if (!$stmt) {
                    throw new Exception("Priprema upita ne valja: " . $this->connection->error);
                }

                $stmt->bind_param("i", $id);

                if (!$stmt->execute()) {
                    throw new Exception("Izvršavanje upita nije uspjelo: " . $stmt->error);
                }

                $stmt->close();

                return true;
            } catch (Exception $ex) {
                throw new Exception("Greška kod DELETE vlasnika: " . $ex->getMessage());
            }
        }
    }