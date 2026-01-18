<?php
interface Button {public function render() : string;} 
interface Checkbox {public function render() : string;}

class DarkButton implements Button {
    public function render(): string {return "This is DarkButton";}
}

class DarkCheckbox implements Checkbox {
    public function render() : string {return "This is DarkCheckbox";}
}

class LightButton implements Button {
    public function render(): string {return "This is LightButton";}
}

class LightCheckbox implements Checkbox {
    public function render(): string {return "This is Light Checkbox";}
}

interface UIFactory {
    public function renderButton() : Button;
    public function renderCheckbox() : Checkbox;
}

class DarkUIFactory implements UIFactory {
    public function renderButton() : Button {return new DarkButton();}
    public function renderCheckbox(): Checkbox {return new DarkCheckbox();}
}

class LightUIFactory implements UIFactory {
    public function renderButton(): Button {return new LightButton();}
    public function renderCheckbox(): Checkbox {return new LightCheckbox();}
}
