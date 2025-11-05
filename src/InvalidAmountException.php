<?php

namespace Lena\Zad8;

use Exception;

class InvalidAmountException extends Exception
{
    public function __construct(string $message = "Недопустимая сумма")
    {
        parent::__construct($message);
    }
}
