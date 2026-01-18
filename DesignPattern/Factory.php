<?php

interface Car {
    public function driving() : string;
}

class Toyota implements Car {
    public function driving(): string
    {
        return "I am Driving a Toyota";
    }
}

class Honda implements Car {
    public function driving(): string
    {
        return "I am Driving a Honda";
    }
}

class CarFactory {
    public function driveCar($type) : Car
    {
        return match($type){
            'toyota' => new Toyota(),
            'honda' => new Honda()
        };
    }
}