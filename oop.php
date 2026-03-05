<?php
// Object oriented programing
// کمک می کند که قابل استفاده مججد بسازیم 
// کد را خوانا تر نموده و قابل تغییر نماییم 
// Class(قالب برای اشیا)
class User
{
    public $username;
    private $email;
    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email)
    {
        if (strpos($email, '@') > -1) {
            $this->email = $email;
        }
    }
    public function __construct($name, $emailAddress)
    {
        $this->username = $name;
        $this->email = $emailAddress;
    }

    public function post()
    {
        return "$this->username posted something";
    }

    public function addFriend()
    {
        return "$this->email added a Friend";
    }
}
$user1 = new User('user1', 'user1@example.com');
$user2 = new User('user2', 'user2@example.com');
echo $user1->addFriend() . "<br>";
$user2->setEmail();
echo $user2->getEmail();
// $userOne = new User('Ali Ahmadi', 'aliahmadi@example.com');
// echo $userOne->post() . "<hr>";
// $userTwo = new User('Zahra Ahmadi', 'zahra@example.com');
// echo $userTwo->post();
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
