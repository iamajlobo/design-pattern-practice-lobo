<?php
interface Visitor {
    public function visitCircle(Circle $circle) : void;
    public function visitSquare(Square $square) : void;
}

interface Shape {
    public function accept(Visitor $visitor) : void;
}

class Circle implements Shape {
    public function accept(Visitor $visitor): void
    {
        $visitor->visitCircle($this);
    }
}

class Square implements Shape {
    public function accept(Visitor $visitor): void
    {
        $visitor->visitSquare($this);
    }
}

class AreaCalculator implements Visitor {
    public function visitCircle(Circle $circle): void
    {
        echo "Calculating area of a Circle<br>";
    }

    public function visitSquare(Square $square): void
    {
        echo "Calculating area of a Square<br>";
    }
}