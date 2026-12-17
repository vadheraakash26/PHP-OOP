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
interface chargeable
{
    public function charge();
}
class phone implements chargeable
{
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
    public function charge()
    {
        echo $this->name. "\n charging <br>";
    }
}
class car extends vehicle implements chargeable
{
    public function start()
    {
        echo $this->name . "\ncar is getting started <br>";
    }
    #[Override]
    public function charge()
    {
        echo $this->name . "\n charging <br>";
    }
}
$c = new car("honda");
$p = new phone("samsung");
$c->start();
$c->charge();
$p->charge();
