<?php
interface Observer {
    public function update(float $price) : void;
}

class SMSNotification implements Observer {
    public function update(float $price): void
    {
        echo "SMS: New Prices is {$price}<br>";
    }
}

class EmailNotification implements Observer {
    public function update(float $price): void
    {
        echo "Email: New Prices is {$price}<br>";
    }
}

interface Subject {
    public function attach(Observer $observer) : void;
    public function dettach(Observer $observer) : void;
    public function notify() : void;
}

class Product implements Subject {
    private array $observer = [];
    public function __construct(
        private float $price
    ){}

    public function attach(Observer $observer): void
    {
        $this->observer[] = $observer;
    }

    public function dettach(Observer $observer): void
    {
        $this->observer = array_filter($this->observer, fn($obs) => $obs !== $observer);
    }

    public function notify(): void
    {
        foreach($this->observer as $obs){
            $obs->update($this->price);
        }
    }

    public function setNewPrice(float $new_price) : void
    {
        $this->price = $new_price;
        $this->notify();
    }
}

