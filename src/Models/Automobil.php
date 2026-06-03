<?php

    namespace Models;

    use Abstracts\BaseModel;

    class Automobil extends BaseModel
    {
        public function __construct(
            int            $id,
            public string  $naziv,
            public int     $godina,
            public float   $cijena,
            public int     $vlasnikid,
            public ?string $slika = null,
            public string  $vrsta = "Auto"
        )
        {
            parent::__construct($id);
        }

        public function toArray(): array
        {
            return [
                'id' => $this->id,
                'naziv' => $this->naziv,
                'godina' => $this->godina,
                'cijena' => $this->cijena,
                'vlasnikid' => $this->vlasnikid,
                'slika' => $this->slika,
                'vrsta' => $this->vrsta
            ];
        }
    }