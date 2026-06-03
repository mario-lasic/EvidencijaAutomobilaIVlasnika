<?php

    namespace Models;

    use Abstracts\BaseModel;

    class Vlasnik extends BaseModel {

        public function __construct(int $id, public string $ime, public string $prezime, public string $email, public bool $aktivan)
        {
            parent::__construct($id);
        }

        public function toArray(): array
        {
            return [
                'id' => $this->id,
                'ime' => $this->ime,
                'prezime' => $this->prezime,
                'email' => $this->email,
                'aktivan' => $this->aktivan
            ];
        }
    }