<?php
class BankAccount
{

    private $balance;
    public function __construct($balance)
    {
        $this->balance = $balance;
    }
    public function deposit($deposit)
    {
        if ($deposit<0) {
            echo "negative number";
        }else {
            $this->balance += $deposit;
            echo "successfull deposit<br>";
        }
    }
    public function withdraw($withdraw)
    {
        if ($withdraw > $this->balance) {
            echo "limit exceed<br>";
        } elseif ($withdraw<0) {
            echo "negative number";
        }else {
            $this->balance -= $withdraw;
            echo "successfull withdraw <br>";
        }
    }
    public function getBalance()
    {
        echo $this->balance;
    }
}
$b = new BankAccount(100);
$b->deposit(200);
$b->withdraw(300);
$b->getBalance();
