<?php

class PlaceOrder {public function placeOrder() : void {echo "Your order have been processs<br>";}}
class Payment {public function processPayment() : void {echo "Payment Done<br>";}}
class Shipped {public function ship() : void {echo "Your order have been shipped<br>";}}

class Order {
    public function makeOrder() : mixed
    {
        return [
            (new PlaceOrder)->placeOrder(),
            (new Payment)->processPayment(),
            (new Shipped)->ship() 
        ];
    }
}