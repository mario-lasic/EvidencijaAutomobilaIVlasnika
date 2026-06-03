<?php

    require_once "bootstrap.php";

    use Exceptions\ValidationException;
    use Factories\AutomobilFactory;
    use Repository\AutomobilRepository;
    use Repository\VlasnikRepository;

    $automobilRepository = new AutomobilRepository();
    $vlasnikRepository = new VlasnikRepository();

    $errors = [];

    $id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
    $isEdit = ($_GET["isEdit"] ?? $_POST["isEdit"] ?? "0") === "1";

    $page = (int)($_GET["page"] ?? $_POST["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    if ($isEdit && $id <= 0) {
        header("Location: automobili.php");
        exit;
    }

    $old = [
            "id" => $id,
            "naziv" => "",
            "godina" => "",
            "cijena" => "",
            "vlasnikid" => "",
            "slika" => null,
            "vrsta" => "Auto"
    ];

    function validateAutomobil(array $data): void
    {
        $errors = [];

        if (trim($data["naziv"] ?? "") === "") {
            $errors[] = "Naziv automobila je obavezan.";
        }

        if ((int)($data["godina"] ?? 0) <= 1900) {
            $errors[] = "Godina mora biti veća od 1900.";
        }

        if ((float)($data["cijena"] ?? 0) <= 0) {
            $errors[] = "Cijena mora biti veća od 0.";
        }

        if ((int)($data["vlasnikid"] ?? 0) <= 0) {
            $errors[] = "Vlasnik je obavezan.";
        }

        if (trim($data["vrsta"] ?? "") === "") {
            $errors[] = "Vrsta automobila je obavezna.";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    function uploadSlika(?array $file, ?string $staraSlika = null): ?string
    {
        if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
            return $staraSlika;
        }

        if ($file["error"] !== UPLOAD_ERR_OK) {
            throw new Exception("Greška kod uploada slike.");
        }

        $dozvoljeneEkstenzije = ["jpg", "jpeg", "png", "webp"];
        $ekstenzija = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        if (!in_array($ekstenzija, $dozvoljeneEkstenzije, true)) {
            throw new Exception("Dozvoljene slike su: jpg, jpeg, png i webp.");
        }

        if ($file["size"] > 2 * 1024 * 1024) {
            throw new Exception("Slika ne smije biti veća od 2 MB.");
        }

        $uploadDir = __DIR__ . "/uploads/automobili/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $novaSlika = uniqid("auto_", true) . "." . $ekstenzija;
        $putanja = $uploadDir . $novaSlika;

        if (!move_uploaded_file($file["tmp_name"], $putanja)) {
            throw new Exception("Slika nije spremljena.");
        }

        if ($staraSlika) {
            $staraPutanja = $uploadDir . $staraSlika;

            if (file_exists($staraPutanja)) {
                unlink($staraPutanja);
            }
        }

        return $novaSlika;
    }

    try {
        $vlasnici = $vlasnikRepository->getAll();
    } catch (Exception $e) {
        $vlasnici = [];
        $errors[] = $e->getMessage();
    }

    if ($isEdit && $_SERVER["REQUEST_METHOD"] !== "POST") {
        try {
            $automobil = $automobilRepository->getById($id);

            if (!$automobil) {
                header("Location: automobili.php");
                exit;
            }

            $old = [
                    "id" => $automobil["id"],
                    "naziv" => $automobil["naziv"],
                    "godina" => $automobil["godina"],
                    "cijena" => $automobil["cijena"],
                    "vlasnikid" => $automobil["vlasnikid"],
                    "slika" => $automobil["slika"],
                    "vrsta" => $automobil["vrsta"]
            ];
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $old = [
                "id" => (int)($_POST["id"] ?? 0),
                "naziv" => $_POST["naziv"] ?? "",
                "godina" => $_POST["godina"] ?? "",
                "cijena" => $_POST["cijena"] ?? "",
                "vlasnikid" => $_POST["vlasnikid"] ?? "",
                "slika" => $_POST["stara_slika"] ?? null,
                "vrsta" => $_POST["vrsta"] ?? "Limuzina"
        ];

        $isEdit = ($_POST["isEdit"] ?? "0") === "1";

        $page = (int)($_POST["page"] ?? 1);

        if ($page < 1) {
            $page = 1;
        }

        try {
            validateAutomobil($old);

            $slika = uploadSlika($_FILES["slika"] ?? null, $old["slika"]);

            $automobil = AutomobilFactory::create(
                    (int)$old["id"],
                    trim($old["naziv"]),
                    (int)$old["godina"],
                    (float)$old["cijena"],
                    (int)$old["vlasnikid"],
                    $slika,
                    trim($old["vrsta"])
            );

            if ($isEdit) {
                $automobilRepository->update($automobil);

                $_SESSION["highlight_automobil_id"] = (int)$old["id"];

                header("Location: automobili.php?page=" . $page . "&updated=1");
                exit;
            }

            $automobilRepository->insert($automobil);

            header("Location: automobili.php?created=1");
            exit;
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    require_once "header.php";

?>

    <main class="container">
        <h1><?= $isEdit ? "Uredi automobil" : "Dodaj automobil" ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="automobil-form.php" class="form" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $old["id"] ?>">
            <input type="hidden" name="isEdit" value="<?= $isEdit ? "1" : "0" ?>">
            <input type="hidden" name="stara_slika" value="<?= $old["slika"] ?>">

            <?php if ($isEdit): ?>
                <input type="hidden" name="page" value="<?= $page ?>">
            <?php endif; ?>

            <label for="naziv">Naziv automobila</label>
            <input
                    type="text"
                    id="naziv"
                    name="naziv"
                    value="<?= $old["naziv"] ?>"
            >

            <label for="godina">Godina</label>
            <input
                    type="number"
                    id="godina"
                    name="godina"
                    value="<?= $old["godina"] ?>"
            >

            <label for="cijena">Cijena</label>
            <input
                    type="number"
                    step="0.01"
                    id="cijena"
                    name="cijena"
                    value="<?= $old["cijena"] ?>"
            >

            <label for="vrsta">Vrsta automobila</label>
            <select id="vrsta" name="vrsta">
                <option value="">Odaberi vrstu automobila</option>

                <option value="SUV" <?= $old["vrsta"] === "SUV" ? "selected" : "" ?>>
                    SUV
                </option>

                <option value="Limuzina" <?= $old["vrsta"] === "Limuzina" ? "selected" : "" ?>>
                    Limuzina
                </option>

                <option value="Karavan" <?= $old["vrsta"] === "Karavan" ? "selected" : "" ?>>
                    Karavan
                </option>

                <option value="Coupe" <?= $old["vrsta"] === "Coupe" ? "selected" : "" ?>>
                    Coupe
                </option>

                <option value="Hatchback" <?= $old["vrsta"] === "Hatchback" ? "selected" : "" ?>>
                    Hatchback
                </option>

                <option value="Cabrio" <?= $old["vrsta"] === "Cabrio" ? "selected" : "" ?>>
                    Cabrio
                </option>

                <option value="Pickup" <?= $old["vrsta"] === "Pickup" ? "selected" : "" ?>>
                    Pickup
                </option>

                <option value="Monovolumen" <?= $old["vrsta"] === "Monovolumen" ? "selected" : "" ?>>
                    Monovolumen
                </option>
            </select>

            <label for="vlasnikid">Vlasnik</label>
            <select id="vlasnikid" name="vlasnikid">
                <option value="">Odaberi vlasnika</option>

                <?php foreach ($vlasnici as $vlasnik): ?>
                    <option
                            value="<?= $vlasnik["id"] ?>"
                            <?= ((int)$old["vlasnikid"] === (int)$vlasnik["id"]) ? "selected" : "" ?>
                    >
                        <?= $vlasnik["ime"] . " " . $vlasnik["prezime"] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="slika">Slika automobila</label>
            <input
                    type="file"
                    id="slika"
                    name="slika"
                    accept="image/png, image/jpeg, image/jpg, image/webp"
            >

            <?php if ($isEdit && !empty($old["slika"])): ?>
                <div class="current-image">
                    <p>Trenutna slika:</p>
                    <img
                            src="uploads/automobili/<?= $old["slika"] ?>"
                            alt="Slika automobila"
                            class="car-image"
                    >
                </div>
            <?php endif; ?>

            <button type="submit">
                <?= $isEdit ? "Spremi izmjene" : "Spremi automobil" ?>
            </button>

            <a class="btn-secondary" href="automobili.php<?= $isEdit ? '?page=' . $page : '' ?>">
                Odustani
            </a>
        </form>
    </main>

<?php require_once "footer.php"; ?>