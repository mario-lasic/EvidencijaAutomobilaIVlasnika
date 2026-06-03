<?php

    require_once "bootstrap.php";

    use Repository\VlasnikRepository;

    $repository = new VlasnikRepository();

    $pojam = trim($_GET["pojam"] ?? "");

    $page = (int)($_GET["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    $limit = 5;
    $offset = ($page - 1) * $limit;

    $highlightId = $_SESSION["highlight_vlasnik_id"] ?? 0;
    unset($_SESSION["highlight_vlasnik_id"]);

    $error = "";

    try {
        if ($pojam !== "") {
            $vlasnici = $repository->search($pojam);
            $totalPages = 1;
        } else {
            $totalVlasnika = $repository->countAll();
            $totalPages = (int)ceil($totalVlasnika / $limit);

            if ($totalPages < 1) {
                $totalPages = 1;
            }

            if ($page > $totalPages) {
                $page = $totalPages;
                $offset = ($page - 1) * $limit;
            }

            $vlasnici = $repository->getPaginated($limit, $offset);
        }
    } catch (Exception $e) {
        $vlasnici = [];
        $totalPages = 1;
        $error = $e->getMessage();
    }

    require_once "header.php";

?>

    <main class="container">
        <h1>Vlasnici</h1>

        <?php if ($error !== ""): ?>
            <div class="error-box">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["created"])): ?>
            <div class="success-box">Vlasnik je uspješno dodan.</div>
        <?php endif; ?>

        <?php if (isset($_GET["updated"])): ?>
            <div class="success-box">Vlasnik je uspješno ažuriran.</div>
        <?php endif; ?>

        <?php if (isset($_GET["deleted"])): ?>
            <div class="success-box">Vlasnik je uspješno obrisan.</div>
        <?php endif; ?>

        <?php if (isset($_GET["delete_error"])): ?>
            <div class="error-box">
                Vlasnika nije moguće obrisati ako ima povezane automobile.
            </div>
        <?php endif; ?>

        <div class="page-actions">
            <a class="btn" href="vlasnik-form.php">Dodaj vlasnika</a>
        </div>

        <form method="GET" action="vlasnici.php" class="search-form">
            <input
                    type="text"
                    name="pojam"
                    placeholder="Pretraži po imenu, prezimenu ili emailu"
                    value="<?= $pojam ?>"
            >

            <button type="submit">Pretraži</button>

            <?php if ($pojam !== ""): ?>
                <a class="btn-secondary" href="vlasnici.php">Reset</a>
            <?php endif; ?>
        </form>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Prezime</th>
                <th>Email</th>
                <th>Aktivan</th>
                <th>Akcije</th>
            </tr>

            <?php if (empty($vlasnici)): ?>
                <tr>
                    <td colspan="6">Nema vlasnika za prikaz.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($vlasnici as $vlasnik): ?>
                    <tr class="<?= ((int)$vlasnik["id"] === $highlightId) ? "updated-row" : "" ?>">
                        <td><?= $vlasnik["id"] ?></td>
                        <td><?= $vlasnik["ime"] ?></td>
                        <td><?= $vlasnik["prezime"] ?></td>
                        <td><?= $vlasnik["email"] ?></td>
                        <td><?= ((int)$vlasnik["aktivan"] === 1) ? "Da" : "Ne" ?></td>
                        <td>
                            <a href="vlasnik-form.php?id=<?= $vlasnik["id"] ?>&isEdit=1&page=<?= $page ?>">
                                Uredi
                            </a>

                            <a
                                    href="vlasnik-delete.php?id=<?= $vlasnik["id"] ?>&page=<?= $page ?>"
                                    onclick="return confirm('Jesi siguran da želiš obrisati vlasnika?')"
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
                    <a class="btn-secondary pagination-arrow" href="vlasnici.php?page=<?= $page - 1 ?>">←</a>
                <?php endif; ?>

                <span>Stranica <?= $page ?> od <?= $totalPages ?></span>

                <?php if ($page < $totalPages): ?>
                    <a class="btn-secondary pagination-arrow" href="vlasnici.php?page=<?= $page + 1 ?>">→</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

<?php require_once "footer.php"; ?>