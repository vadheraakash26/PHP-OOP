<?php
interface payable
{
    public function pay($amount);
}
interface printable
{
    public function printinfo();
}
class customer implements payable, printable
{
    public function pay($amount)
    {
        echo "paid\n" . $amount . "<br>";
    }

    public function printinfo()
    {
        echo "customer info ";
    }
}
$c = new customer();
$c->pay(500);
$c->printinfo();
