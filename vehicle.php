<?php
abstract class vehicle
{
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
    abstract public function start();
}
class car extends vehicle
{
    #[Override]
    public function start()
    {
        echo $this->name . "\ncar is getting started <br>";
    }
}
class bike extends vehicle
{
    #[Override]
    public function start()
    {
        echo $this->name . "\nbike is getting started";
    }
}
$c = new car("honda");
$b = new bike("bullet");
$c->start();
$b->start();
