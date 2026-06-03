<?php

    require_once "bootstrap.php";

    use Exceptions\ValidationException;
    use Models\Vlasnik;
    use Repository\VlasnikRepository;

    $repository = new VlasnikRepository();

    $errors = [];

    $id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
    $isEdit = ($_GET["isEdit"] ?? $_POST["isEdit"] ?? "0") === "1";

    $page = (int)($_GET["page"] ?? $_POST["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    if ($isEdit && $id <= 0) {
        header("Location: vlasnici.php");
        exit;
    }

    $old = [
        "id" => $id,
        "ime" => "",
        "prezime" => "",
        "email" => "",
        "aktivan" => "1"
    ];

    function validateVlasnik(array $data): void
    {
        $errors = [];

        if (trim($data["ime"] ?? "") === "") {
            $errors[] = "Ime je obavezno.";
        }

        if (trim($data["prezime"] ?? "") === "") {
            $errors[] = "Prezime je obavezno.";
        }

        if (trim($data["email"] ?? "") === "") {
            $errors[] = "Email je obavezan.";
        } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email nije validan.";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    if ($isEdit && $_SERVER["REQUEST_METHOD"] !== "POST") {
        try {
            $vlasnik = $repository->getById($id);

            if (!$vlasnik) {
                header("Location: vlasnici.php");
                exit;
            }

            $old = [
                "id" => $vlasnik["id"],
                "ime" => $vlasnik["ime"],
                "prezime" => $vlasnik["prezime"],
                "email" => $vlasnik["email"],
                "aktivan" => (string)$vlasnik["aktivan"]
            ];
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $old = [
                "id" => (int)($_POST["id"] ?? 0),
                "ime" => $_POST["ime"] ?? "",
                "prezime" => $_POST["prezime"] ?? "",
                "email" => $_POST["email"] ?? "",
                "aktivan" => isset($_POST["aktivan"]) ? "1" : "0"
        ];

        $isEdit = ($_POST["isEdit"] ?? "0") === "1";

        $page = (int)($_POST["page"] ?? 1);

        if ($page < 1) {
            $page = 1;
        }

        try {
            validateVlasnik($old);

            $vlasnik = new Vlasnik(
                    (int)$old["id"],
                    trim($old["ime"]),
                    trim($old["prezime"]),
                    trim($old["email"]),
                    $old["aktivan"] === "1"
            );

            if ($isEdit) {
                $repository->update($vlasnik);

                $_SESSION["highlight_vlasnik_id"] = (int)$old["id"];

                header("Location: vlasnici.php?page=" . $page . "&updated=1");
                exit;
            }

            $repository->insert($vlasnik);

            header("Location: vlasnici.php?created=1");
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
        <h1><?= $isEdit ? "Uredi vlasnika" : "Dodaj vlasnika" ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="vlasnik-form.php" class="form">
            <input type="hidden" name="id" value="<?= $old["id"] ?>">
            <input type="hidden" name="isEdit" value="<?= $isEdit ? "1" : "0" ?>">

            <?php if ($isEdit): ?>
                <input type="hidden" name="page" value="<?= $page ?>">
            <?php endif; ?>

            <label for="ime">Ime</label>
            <input
                type="text"
                id="ime"
                name="ime"
                value="<?= $old["ime"] ?>"
            >

            <label for="prezime">Prezime</label>
            <input
                type="text"
                id="prezime"
                name="prezime"
                value="<?= $old["prezime"] ?>"
            >

            <label for="email">Email</label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?= $old["email"] ?>"
            >

            <label class="checkbox-label">
                <input
                    type="checkbox"
                    name="aktivan"
                    value="1"
                    <?= $old["aktivan"] === "1" ? "checked" : "" ?>
                >
                Aktivan
            </label>

            <button type="submit">
                <?= $isEdit ? "Spremi izmjene" : "Spremi vlasnika" ?>
            </button>

            <a class="btn-secondary" href="vlasnici.php<?= $isEdit ? '?page=' . $page : '' ?>">
                Odustani
            </a>
        </form>
    </main>

<?php require_once "footer.php"; ?>