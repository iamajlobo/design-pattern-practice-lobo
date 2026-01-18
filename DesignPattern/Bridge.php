<?php

interface Device {
    public function volumeUp() : void;
    public function volumeDown() : void; 
}

class TV implements Device {
    private int $volume = 0;

    public function volumeUp(): void
    {
        if(!$this->volume < 0) return;
        $this->volume += 1;
    }

    public function volumeDown(): void
    {
        if(!$this->volume > 0) return;
        $this->volume -= 1;
    }

    public function getVolume(): void { echo "Current Volume: {$this->volume}<br>";}
}

class Remote {
    public function __construct(private Device $device){}
    public function up() : void {$this->device->volumeUp();}
    public function down() : void {$this->device->volumeDown();}
}