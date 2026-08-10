<?php
class user 
{
    private $username;

    public function setUsername($username)
    {
        $this->username = $username;
    }
    public function get_username()
    {
        return $this->username;
    }
}
class Admin extends user 
{
    public function expressYourRole()
    {
        return "Admin";
    }
    public function sayHello()
    {
        return "Hello admin,". parent::get_username() ."";
    }

}
$admin1=new Admin();
$admin1->setUsername("Ahmed");
echo $admin1->sayHello();
?>

