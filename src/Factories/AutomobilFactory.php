<?php

    namespace Factories;

    use InvalidArgumentException;
    use Models\Automobil;

    class AutomobilFactory
    {
        public static function create(
            int     $id,
            string  $naziv,
            int     $godina,
            float   $cijena,
            int     $vlasnikid,
            ?string $slika = null,
            string  $vrsta = "Auto"
        ): Automobil
        {
            $vrsta = trim($vrsta);

            if ($vrsta === "") {
                $vrsta = "Auto";
            }

            if (strlen($vrsta) > 50) {
                throw new InvalidArgumentException("Vrsta automobila ne smije biti duža od 50 znakova.");
            }

            return new Automobil(
                $id,
                $naziv,
                $godina,
                $cijena,
                $vlasnikid,
                $slika,
                $vrsta
            );
        }
    }