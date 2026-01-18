<?php
interface Coffee {
    public function cost() : int;
    public function make() : void;
}

class BasicCoffee implements Coffee {
    private int $price = 20;
    public function cost(): int {return $this->price;}
    public function make(): void {echo "Basic Coffee : {$this->price} pesos<br>";}
}

class MilkDecorator implements Coffee {
    public function __construct(private Coffee $coffee){}
    public function cost() : int {return $this->coffee->cost() + 10;}
    public function make(): void {echo "Basic Coffee with extra milk: {$this->cost()} pesos<br>";}
}