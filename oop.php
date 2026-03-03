<?php
// Object oriented programing
// کمک می کند که قابل استفاده مججد بسازیم 
// کد را خوانا تر نموده و قابل تغییر نماییم 
// Class(قالب برای اشیا)
class User
{
    public $username;
    public $emai;

    public function __construct($name, $email)
    {
        $this->username = $name;
        $this->email = $email;
    }

    public function post()
    {
        return "$this->username posted something";
    }

    public function addFriend()
    {
        return "$this->username added a Friend";
    }
}
$userOne = new User('Ali Ahmadi', 'aliahmadi@example.com');
echo $userOne->post() . "<hr>";
$userTwo = new User('Zahra Ahmadi', 'zahra@example.com');
echo $userTwo->post();
// echo $userOne->username . "<br>";
// echo $userOne->email . "<br>";
// echo $userOne->post() . "<br>";
// echo $userOne->addFriend();
// echo "<hr>";
// // USER TWO
// $userTwo = new User();
// $userTwo->username = "mohammadahmadi";
// $userTwo->email = "mohammadahmadi@example.com";
// echo $userTwo->username . "<br>";
// echo $userTwo->email . "<br>";
// echo $userTwo->post() . "<br>";
// echo $userTwo->addFriend();
