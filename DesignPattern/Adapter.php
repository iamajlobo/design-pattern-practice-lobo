<?php
//Treat this as a ThirdParty
class ThirdParty {
    public function makePayment(float $amount) : void {echo "You successfully paid {$amount} pesos";}
}

class PaymentAdapter {
    public ThirdParty $third_party;
    public function __construct(){$this->third_party = new ThirdParty();}
}

class GcashAdapter extends PaymentAdapter {
    public function pay(float $amount) : void {$this->third_party->makePayment($amount);}
}

class MayaAdapter extends PaymentAdapter {
    public function pay(float $amount) : void {$this->third_party->makePayment($amount);}
}