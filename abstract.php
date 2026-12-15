<?PHP
abstract class animal
{
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
    }
    abstract function Makesound();
    abstract function move();
    public function printName(){
        echo "\nthe name of my animal is:".$this->name."<br>";
    }
    protected function eat(){
        echo "animal is eating";
    }
}
abstract class dog extends animal
{
    public function Makesound()
    {
        echo $this->name . "\nsays woof <br>";
    }
    public function move()
    {
        echo "dog is walking <br>";
    }
    public function eating(){
        $this->eat();
    }
}
class cat extends animal
{
    public function Makesound()
    {
        echo $this->name . "\nsays meow <br>";
    }
     public function move()
    {
        echo "cat is walking <br>";
    }
}
$c = new cat("kitty");
// $d = new dog("\ntommy");
$c->Makesound();
// $d->Makesound();
$c->printName();
// $d->printName();
$c->move();
// $d->move();
// $d->eating();
