<?php

    namespace Repository;

    use Database\PdoDatabase;
    use Models\Automobil;
    use PDO;
    use PDOException;

    class AutomobilRepository
    {
        private PDO $connection;

        public function __construct()
        {
            $this->connection = PdoDatabase::getInstance()->getConnection();
        }

        public function getAll(): array
        {
            try {
                $sql = "SELECT 
                    automobili.*,
                    CONCAT(vlasnici.ime, ' ', vlasnici.prezime) AS vlasnik,
                    vlasnici.email AS vlasnik_email
                FROM automobili
                INNER JOIN vlasnici ON automobili.vlasnikid = vlasnici.id
                ORDER BY automobili.id DESC";

                $stmt = $this->connection->prepare($sql);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw new PDOException("PDO SELECT automobila greška: " . $e->getMessage());
            }
        }

        public function countAll(): int
        {
            try {
                $sql = "SELECT COUNT(*) AS total FROM automobili";

                $stmt = $this->connection->prepare($sql);
                $stmt->execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                return (int)$row['total'];
            } catch (PDOException $e) {
                throw new PDOException("PDO COUNT automobili greška: " . $e->getMessage());
            }
        }

        public function getPaginated(int $limit, int $offset): array
        {
            try {
                $sql = "SELECT 
                    automobili.*,
                    CONCAT(vlasnici.ime, ' ', vlasnici.prezime) AS vlasnik
                FROM automobili
                INNER JOIN vlasnici ON automobili.vlasnikid = vlasnici.id
                ORDER BY automobili.id DESC
                LIMIT :limit OFFSET :offset";

                $stmt = $this->connection->prepare($sql);

                $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
                $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw new PDOException("PDO PAGINATION automobila greška: " . $e->getMessage());
            }
        }

        public function insert(Automobil $automobil): bool
        {
            try {
                $sql = "INSERT INTO automobili 
                    (naziv, godina, cijena, slika, vrsta, vlasnikid)
                VALUES 
                    (:naziv, :godina, :cijena, :slika, :vrsta, :vlasnikid)";

                $stmt = $this->connection->prepare($sql);

                $stmt->bindValue(":naziv", $automobil->naziv, PDO::PARAM_STR);
                $stmt->bindValue(":godina", $automobil->godina, PDO::PARAM_INT);
                $stmt->bindValue(":cijena", $automobil->cijena);

                if ($automobil->slika === null) {
                    $stmt->bindValue(":slika", null, PDO::PARAM_NULL);
                } else {
                    $stmt->bindValue(":slika", $automobil->slika, PDO::PARAM_STR);
                }

                $stmt->bindValue(":vrsta", $automobil->vrsta, PDO::PARAM_STR);
                $stmt->bindValue(":vlasnikid", $automobil->vlasnikid, PDO::PARAM_INT);

                return $stmt->execute();
            } catch (PDOException $e) {
                throw new PDOException("PDO INSERT automobil greška: " . $e->getMessage());
            }
        }

        public function getById(int $id): ?array
        {
            try {
                $sql = "SELECT * FROM automobili WHERE id = :id";

                $stmt = $this->connection->prepare($sql);

                $stmt->bindValue(":id", $id, PDO::PARAM_INT);

                $stmt->execute();

                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                return $result ?: null;
            } catch (PDOException $e) {
                throw new PDOException("PDO GET BY ID automobil greška: " . $e->getMessage());
            }
        }

        public function update(Automobil $automobil): bool
        {
            try {
                $sql = "UPDATE automobili
                SET 
                    naziv = :naziv,
                    godina = :godina,
                    cijena = :cijena,
                    slika = :slika,
                    vrsta = :vrsta,
                    vlasnikid = :vlasnikid
                WHERE id = :id";

                $stmt = $this->connection->prepare($sql);

                $stmt->bindValue(":naziv", $automobil->naziv, PDO::PARAM_STR);
                $stmt->bindValue(":godina", $automobil->godina, PDO::PARAM_INT);
                $stmt->bindValue(":cijena", $automobil->cijena);

                if ($automobil->slika === null) {
                    $stmt->bindValue(":slika", null, PDO::PARAM_NULL);
                } else {
                    $stmt->bindValue(":slika", $automobil->slika, PDO::PARAM_STR);
                }

                $stmt->bindValue(":vrsta", $automobil->vrsta, PDO::PARAM_STR);
                $stmt->bindValue(":vlasnikid", $automobil->vlasnikid, PDO::PARAM_INT);
                $stmt->bindValue(":id", $automobil->id, PDO::PARAM_INT);

                return $stmt->execute();
            } catch (PDOException $e) {
                throw new PDOException("PDO UPDATE automobila greška: " . $e->getMessage());
            }
        }

        public function delete(int $id): bool
        {
            try {
                $automobil = $this->getById($id);

                if (!$automobil) {
                    return false;
                }

                $sql = "DELETE FROM automobili WHERE id = :id";

                $stmt = $this->connection->prepare($sql);
                $stmt->bindValue(":id", $id, PDO::PARAM_INT);

                $deleted = $stmt->execute();

                if ($deleted && !empty($automobil["slika"])) {
                    $imagePath = __DIR__ . "/../../uploads/automobili/" . $automobil["slika"];

                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                return $deleted;
            } catch (PDOException $e) {
                throw new PDOException("PDO DELETE automobila greška: " . $e->getMessage());
            }
        }

        public function search(string $pojam): array
        {
            try {
                $sql = "SELECT 
                        automobili.*,
                        CONCAT(vlasnici.ime, ' ', vlasnici.prezime) AS vlasnik
                    FROM automobili
                    INNER JOIN vlasnici ON automobili.vlasnikid = vlasnici.id
                    WHERE automobili.naziv LIKE :pojam
                    OR automobili.godina LIKE :pojam
                    ORDER BY automobili.id DESC";

                $stmt = $this->connection->prepare($sql);

                $search = "%" . $pojam . "%";

                $stmt->bindValue(":pojam", $search, PDO::PARAM_STR);

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw new PDOException("PDO SEARCH automobil greška: " . $e->getMessage());
            }
        }

        public function getAutomobiliVlasnici(): array
        {
            try {
                $sql = "SELECT 
                    a.naziv AS automobil,
                    a.godina AS godina,
                    a.cijena AS cijena,
                    CONCAT(v.ime, ' ', v.prezime) AS vlasnik
                FROM automobili AS a
                INNER JOIN vlasnici AS v ON a.vlasnikid = v.id
                ORDER BY a.id DESC";

                $stmt = $this->connection->prepare($sql);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw new PDOException("PDO JOIN automobili-vlasnici greška: " . $e->getMessage());
            }
        }
    }