<?php

require_once 'vendor/autoload.php';

use Lena\Zad8\BankAccount;
use Lena\Zad8\InvalidAmountException;
use Lena\Zad8\InsufficientFundsException;

try {
    $initialBalance = readline("Введите баланс: \n");
    $acc = new BankAccount($initialBalance);
    echo "Баланс составляет: "  . $acc->getBalance() . "\n";

    $dep = readline("Введите додеп: \n");
    $acc->deposit($dep);
    echo "Баланс составляет: " . $acc->getBalance() . "\n";

    $s = readline("Сумма снятия: \n");
    $acc->withdraw($s);
    echo "Баланс составляет: " . $acc->getBalance() . "\n";
} catch (InvalidAmountException $a) {
    echo "ощибка: " . $a->getMessage() . "\n";
} catch (InsufficientFundsException $a) {
    echo "ошибка: " . $a->getMessage() . "\n";
}
