<?php
// 
// abstract class Animal{
//     public function sound(){
//         echo "Animal Can Make Sound";
//     }
//     abstract public function move();
// }
// class Cat extends Animal{
//     public function move(){
//         echo "Cat moving with 4 legs";
//     }
// }
// class Bird extends Animal{
//     public function move(){
//         echo "Bird moving with feather";
//     }
// }
// interface Shape{
//     public function Area();
//     public function ShapeType();
// }
// class Circle implements Shape{
//     public function Area(){
//     echo 3.14 * 5 * 5;
//     }
//     public function ShapeType(){
//         echo "The shape of a is rounded";
//     }
// }
// ========================================
// class User{
//     public $name;
//     protected $email;
//     public function __construct($name, $email){
//         $this->name = $name;
//         $this->email = $email;
//     } 
//     public function getName(){
//         echo ucfirst($this->name);
//     }
//     public function __destruct(){
//         echo "<h1>$this->name has been removed</h1>";
//     }
//     public function __clone(){
//         echo "One user copied" ;
//     }
// }
// $user1 = new User("mohammad", "mohammad@example.com");
// $user1->getName();
// $user1 = new User("ali","ali@example.com");
// echo $user1->name;
// $user2 = clone $user1;
// =============================
// Abstruction => abstruct کلی سازی
// Hide implementation and only show the functionality
// ====================================================
// ====================================================
// ====================================================
// Object oriented programing
// کمک می کند که قابل استفاده مججد بسازیم 
// کد را خوانا تر نموده و قابل تغییر نماییم 
// Class(قالب برای اشیا)
// class User
// {
//     public $username;
//     private $email;
//     public function getEmail()
//     {
//         return $this->email;
//     }
    
//     public function setEmail($email)
//     {
//         if (strpos($email, '@') > -1) {
//             $this->email = $email;
//         }
//     }

//     public function __construct($name, $emailAddress)
//     {
//         $this->username = $name;
//         $this->email = $emailAddress;
//     }

//     public function post()
//     {
//         return "$this->username posted something";
//     }

//     public function addFriend()
//     {
//         return "$this->email added a Friend";
//     }
// }
// $user1 = new User('user1', 'user1@example.com');
// $user2 = new User('user2', 'user2@example.com');
// echo $user1->addFriend() . "<br>";
// $user2->setEmail();
// echo $user2->getEmail();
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
// =====================================================================