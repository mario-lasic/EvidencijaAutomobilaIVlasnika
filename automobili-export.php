<?php

    require_once "bootstrap.php";

    use Repository\AutomobilRepository;

    $repository = new AutomobilRepository();

    $error = "";
    $filePath = "";
    $fileUrl = "";

    try {
        $automobili = $repository->getAll();

        $exportData = [];

        foreach ($automobili as $automobil) {
            $exportData[] = [
                "id" => (int)$automobil["id"],
                "naziv" => $automobil["naziv"],
                "vrsta" => $automobil["vrsta"],
                "godina" => (int)$automobil["godina"],
                "cijena" => (float)$automobil["cijena"],
                "slika" => $automobil["slika"],
                "vlasnik_id" => (int)$automobil["vlasnikid"],
                "vlasnik" => $automobil["vlasnik"]
            ];
        }

        $json = json_encode(
            $exportData,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        if ($json === false) {
            throw new Exception("Greška kod pretvaranja podataka u JSON.");
        }

        $exportDir = __DIR__ . "/exports";

        if (!is_dir($exportDir)) {
            mkdir($exportDir, 0777, true);
        }

        $fileName = "automobili-" . date("Y-m-d-H-i-s") . ".json";
        $filePath = $exportDir . "/" . $fileName;
        $fileUrl = "exports/" . $fileName;

        file_put_contents($filePath, $json);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    require_once "header.php";

?>

    <main class="container">
        <h1>Export automobila u JSON</h1>

        <?php if ($error !== ""): ?>
            <div class="error-box">
                <?= $error ?>
            </div>
        <?php else: ?>
            <p>JSON datoteka je uspješno kreirana.</p>

            <p>
                <a class="btn" href="<?= $fileUrl ?>" download>
                    Preuzmi JSON
                </a>
            </p>
        <?php endif; ?>

        <p>
            <a class="btn-secondary" href="automobili.php">← Povratak na automobile</a>
        </p>
    </main>

<?php require_once "footer.php"; ?>