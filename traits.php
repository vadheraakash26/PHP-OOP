<?PHP
trait  Logger
{
    public function log($message)
    {
        echo "LOG " . $message . "<br>";
    }
}
class Dog
{
    use Logger;
}
class car
{
    use Logger;
}
$d = new Dog();
$d->log("bhau bhau");
$c = new car();
$c->log("hmmm");
