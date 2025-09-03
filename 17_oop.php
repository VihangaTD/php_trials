<?php
class User{
    //properties are attributes that belong to a class

    // Access Modifiers: public, private, protected
    // public - can be accessed from anywhere
    // private - can only be accessed from inside the class
    // protected - can only be accessed from inside the class and by inheriting classes
    public $name;
    public $email;
    public $password;

    //A constructor is a method that runs when an object is createed
    public function __construct($name,$email,$password){
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    //Method is a function that belongs to a class
    function set_name($name){
        $this->name = $name;
    }

    function get_name(){
       return $this->name;
    }
}

//Instatiate a user object
$user1 = new User('Brad','brad@gamail.com','1123');
$user2 = new User('John','jhn@gmai.com','534');

echo $user1-> name;
echo $user2-> password;

// // $user1->name = 'Brad';
// $user1->set_name('Brad');
// $user2->set_name('John');

// // var_dump($user2);

// echo $user1-> get_name();


//Inheritence

class Employee extends User{
    public $title;
    public function __construct($name,$email,$password,$title){
        parent::__construct($name,$email,$password);
        $this-> title = $title;
    }
    public function get_title(){
        return $this->title;
    }
}

$employee1 = new Employee('Sara','sdsfsf','sdsefse','manager');
echo $employee1->get_title();
