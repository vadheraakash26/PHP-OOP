<?PHP
class user
{
    public $name;
    public $email;

    public function __construct($name, $email)
    {
        $this->name = $name;
        $this->email = $email;
    }
}
class Admin extends user
{
    public $level;
    public function __construct($name, $email, $level)
    {
        parent::__construct($name, $email);
        $this->level = $level;
    }
}
$a = new Admin("Aaaksh\n", "dusaj25@gmail.com", 2);
echo $a->level;
