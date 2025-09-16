<?php

class Person {
    public $name;
    public $age;

    #example of different visibility levels
    public $weight;
    protected $race;
    private $ssn;

    #static variables
    private static $species = "Homo sapiens";    

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce() {
        return "Hello, my name is {$this->name} and I am {$this->age} years old.";
    }

    # example method to demonstrate child class using partent methods
    public function age() {
        return $this->age;
    }

}

$person = new Person("John", 30);
echo $person->introduce(); # Hello, my name is John and I am 30 years old.

#inheritence

class People extends Person {
    public $occupation;

    public function __construct($name, $age, $occupation) {
        parent::__construct($name, $age);
        $this->occupation = $occupation;
    }

    public function introduce() {
        return parent::introduce() . " I work as a {$this->occupation}.";
    }
}

# example usage
$people = new People("Jane", 28, "Designer");
echo $people->introduce();  #  I work as a Designer.  overwrites the introduce method of the parent class
echo $people->age(); # 28  uses the age method from the parent class

#gettings static variables
echo $people::species;

?>