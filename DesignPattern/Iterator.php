<?php
class UserCollection implements Iterator {
    private int $position = 0;

    public function __construct(private array $user){}
    public function current(): mixed
    {
        return $this->user[$this->position];
    }

    public function next(): void
    {
        $this->position++;
    }

    public function key(): mixed
    {
        return $this->position;
    }

    public function valid(): bool
    {
        return isset($this->user[$this->position]);
    }

    public function rewind(): void
    {
        $this->position = 0;
    }
}