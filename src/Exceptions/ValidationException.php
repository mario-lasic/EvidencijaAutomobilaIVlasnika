<?php

    namespace Exceptions;

    use Exception;

    class ValidationException extends Exception
    {
        public function __construct(private array $errors)
        {
            parent::__construct("Validacijska greška: ");
        }

        public function getErrors(): array
        {
            return $this->errors;
        }
    }