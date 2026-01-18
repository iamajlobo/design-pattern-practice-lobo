<?php

interface Image {
    public function display() : void;
}

class RealImage implements Image {
    public function __construct(){$this->load();}
    public function display() : void {echo "Showing Image<br>";}
    public function load() : void {echo "Loading From RealImage....<br>";}
}

class ProxyImage implements Image {
    public ?RealImage $real_image = null;

    public function display(): void
    {
        if($this->real_image === null){
            $this->real_image = new RealImage();
        }
        $this->real_image->display();
    }
}

