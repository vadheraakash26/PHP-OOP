<?PHP
class Contact
{
    public $name;
    private $email;

    public function __construct($name, $email)
    {
        $this->name = $name;
        $this->email = $email;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email)
    {
        if (strpos($email, "@") === false) {
            echo "invalid email";
            return;
        }
        $this->email = $email;
    }
}
$c = new contact("aakash", "vadherakash26@gmail.com");
// echo $c->getEmail();
$c->setEmail("hello@gmail.com");
echo $c->getEmail();
