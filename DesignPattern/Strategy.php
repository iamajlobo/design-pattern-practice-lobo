<?php
interface PaymentStrategy {
    public function pay(float $amount) : void;
}

class CreditCard implements PaymentStrategy {
    public function pay(float $amount): void
    {
        echo "You paid {$amount} pesos using CreditCard<br>";
    }
}

class EWallet implements PaymentStrategy {
    public function pay(float $amount): void
    {
        echo "You paid {$amount} pesos using E-Wallet<br>";
    }
}

class Checkout {
    private PaymentStrategy $payment;

    public function setPaymentStrategy(PaymentStrategy $payment) : void
    {
        $this->payment = $payment;
    }

    public function makePayment(float $amount) : void
    {
        $this->payment->pay($amount);
    }
}