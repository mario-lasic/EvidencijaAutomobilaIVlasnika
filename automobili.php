<?php

    require_once "bootstrap.php";

    use Repository\AutomobilRepository;

    $repository = new AutomobilRepository();

    $pojam = trim($_GET["pojam"] ?? "");

    $page = (int)($_GET["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    $limit = 5;
    $offset = ($page - 1) * $limit;

    $highlightId = $_SESSION["highlight_automobil_id"] ?? 0;
    unset($_SESSION["highlight_automobil_id"]);

    $error = "";

    try {
        if ($pojam !== "") {
            $automobili = $repository->search($pojam);
            $totalPages = 1;
        } else {
            $totalAutomobila = $repository->countAll();
            $totalPages = (int)ceil($totalAutomobila / $limit);

            if ($totalPages < 1) {
                $totalPages = 1;
            }

            if ($page > $totalPages) {
                $page = $totalPages;
                $offset = ($page - 1) * $limit;
            }

            $automobili = $repository->getPaginated($limit, $offset);
        }
    } catch (Exception $e) {
        $automobili = [];
        $totalPages = 1;
        $error = $e->getMessage();
    }

    require_once "header.php";

?>

    <main class="container">
        <h1>Automobili</h1>

        <?php if ($error !== ""): ?>
            <div class="error-box">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["created"])): ?>
            <div class="success-box">Automobil je uspješno dodan.</div>
        <?php endif; ?>

        <?php if (isset($_GET["updated"])): ?>
            <div class="success-box">Automobil je uspješno ažuriran.</div>
        <?php endif; ?>

        <?php if (isset($_GET["deleted"])): ?>
            <div class="success-box">Automobil je uspješno obrisan.</div>
        <?php endif; ?>

        <?php if (isset($_GET["delete_error"])): ?>
            <div class="error-box">
                Automobil nije moguće obrisati.
            </div>
        <?php endif; ?>

        <div class="page-actions">
            <a class="btn" href="automobil-form.php">Dodaj automobil</a>
            <a class="btn-secondary" href="automobili-export.php">Export JSON</a>
        </div>

        <form method="GET" action="automobili.php" class="search-form">
            <input
                type="text"
                name="pojam"
                placeholder="Pretraži po nazivu, godini ili vlasniku"
                value="<?= $pojam ?>"
            >

            <button type="submit">Pretraži</button>

            <?php if ($pojam !== ""): ?>
                <a class="btn-secondary" href="automobili.php">Reset</a>
            <?php endif; ?>
        </form>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Slika</th>
                <th>Naziv</th>
                <th>Vrsta</th>
                <th>Godina</th>
                <th>Cijena</th>
                <th>Vlasnik</th>
                <th>Akcije</th>
            </tr>

            <?php if (empty($automobili)): ?>
                <tr>
                    <td colspan="8">Nema automobila za prikaz.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($automobili as $automobil): ?>
                    <tr class="<?= ((int)$automobil["id"] === $highlightId) ? "updated-row" : "" ?>">
                        <td><?= $automobil["id"] ?></td>

                        <td>
                            <?php if (!empty($automobil["slika"])): ?>
                                <img
                                    src="uploads/automobili/<?= $automobil["slika"] ?>"
                                    alt="Slika automobila"
                                    class="car-image"
                                >
                            <?php else: ?>
                                Nema slike
                            <?php endif; ?>
                        </td>

                        <td><?= $automobil["naziv"] ?></td>
                        <td><?= $automobil["vrsta"] ?></td>
                        <td><?= $automobil["godina"] ?></td>
                        <td><?= number_format((float)$automobil["cijena"], 2, ",", ".") ?> €</td>
                        <td><?= $automobil["vlasnik"] ?></td>

                        <td>
                            <a href="automobil-form.php?id=<?= $automobil["id"] ?>&isEdit=1&page=<?= $page ?>">
                                Uredi
                            </a>

                            <a
                                href="automobil-delete.php?id=<?= $automobil["id"] ?>&page=<?= $page ?>"
                                onclick="return confirm('Jesi siguran da želiš obrisati automobil?')"
                            >
                                Obriši
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>

        <?php if ($pojam === ""): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a class="btn-secondary pagination-arrow" href="automobili.php?page=<?= $page - 1 ?>">←</a>
                <?php endif; ?>

                <span>Stranica <?= $page ?> od <?= $totalPages ?></span>

                <?php if ($page < $totalPages): ?>
                    <a class="btn-secondary pagination-arrow" href="automobili.php?page=<?= $page + 1 ?>">→</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

<?php require_once "footer.php"; ?>