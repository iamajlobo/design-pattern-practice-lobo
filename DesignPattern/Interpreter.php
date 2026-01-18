<?php

interface Expression {
    public function interpret();
}

class NumberExpression implements Expression {
    public function __construct(private int $number){}
    public function interpret() : int {return $this->number;}
}

class AddExpression implements Expression {
    
    public function __construct(private NumberExpression $left, private NumberExpression $right){}
    public function interpret() : int {return $this->left->interpret() + $this->right->interpret();}
}