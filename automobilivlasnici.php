<?php

    require_once "bootstrap.php";

    use Repository\AutomobilRepository;

    $repository = new AutomobilRepository();

    $automobili = [];
    $error = "";

    try {
        $automobili = $repository->getAutomobiliVlasnici();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    require_once "header.php";

?>

    <main class="container">
        <h1>Automobili i vlasnici</h1>

        <p>
            Pregled automobila s pripadajućim vlasnicima kroz INNER JOIN.
        </p>

        <?php if ($error !== ""): ?>
            <div class="error-box">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="page-actions">
            <a class="btn-secondary" href="automobili.php">← Povratak na automobile</a>
        </div>

        <table class="table">
            <tr>
                <th>Automobil</th>
                <th>Godina</th>
                <th>Cijena</th>
                <th>Vlasnik</th>
            </tr>

            <?php if (empty($automobili)): ?>
                <tr>
                    <td colspan="4">Nema podataka za prikaz.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($automobili as $automobil): ?>
                    <tr>
                        <td>
                            <?= $automobil["automobil"] ?>
                        </td>

                        <td>
                            <?= (string)$automobil["godina"] ?>
                        </td>

                        <td>
                            <?= (float)$automobil["cijena"] ?> €
                        </td>

                        <td>
                            <?= $automobil["vlasnik"] ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </main>

<?php require_once "footer.php"; ?>