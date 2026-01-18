<?php
interface TrafficLightState {
    public function next(TrafficLight $light) : void;
    public function color() : string;
}

class RedLight implements TrafficLightState {
    public function next(TrafficLight $light): void
    {
        $light->setState(new Green());
    }

    public function color(): string
    {
        return "Red";
    }
}

class Yellow implements TrafficLightState {
    public function next(TrafficLight $light): void
    {
        $light->setState(new RedLight());
    }

    public function color(): string
    {
        return "Yellow";
    }
}

class Green implements TrafficLightState {
    public function next(TrafficLight $light): void
    {
        $light->setState(new Yellow());
    }

    public function color(): string
    {
        return "Green";
    }
}

class TrafficLight {
    private TrafficLightState $state;
    public function __construct()
    {
        $this->state = new RedLight();
    }

    public function setState(TrafficLightState $new_state) : void
    {
        $this->state = $new_state;
    }

    public function next() : void
    {
        $this->state->next($this);
    }

    public function show() : void
    {
        echo "Current Light {$this->state->color()}<br>";
    }
}