<?php
    require_once "header.php";
?>

<main class="container">
    <section class="hero">
        <h1>Dobrodošli u aplikaciju Automobili i Vlasnici</h1>

        <p>
            Ova aplikacija omogućuje pregled, dodavanje, uređivanje i brisanje
            vlasnika automobila, automobila i transakcija.
        </p>

        <div class="cards">
            <div class="card">
                <h2>Vlasnici</h2>
                <p>Pregled svih vlasnika automobila.</p>
                <a href="vlasnici.php">Otvori vlasnike</a>
            </div>

            <div class="card">
                <h2>Automobili</h2>
                <p>Pregled svih automobila i njihovih vlasnika.</p>
                <a href="automobili.php">Otvori automobile</a>
            </div>

            <div class="card">
                <h2>Transakcije</h2>
                <p>Pregled transakcija vezanih uz automobile.</p>
                <a href="transakcije.php">Otvori transakcije</a>
            </div>
        </div>
    </section>
</main>

<?php require_once "footer.php"; ?>