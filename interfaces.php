<?php 



// interface
interface Animal {
    public function makeSound (): string;
}


// class that implement Animal interface 
class Dog implements Animal {
    public function makeSound (): string  {
        return "Wolf";
    }
}



// object 
$spike = new Dog();
spike.makeSound();






// interface
interface Flyable {
    public function fly();
}

// interface
interface Swimmable {
    public function swim();
}

// class that implement 2 interfaces (Flyable, Swimmable) 
class Duck implements Flyable, Swimmable {
    public function fly() {
        return "Flying";
    }

    public function swim() {
        return "Swimming";
    }
}
?> 




