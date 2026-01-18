<?php

interface FileSystem {
    public function getSize() : int;
}

class File implements FileSystem {
    public function __construct(private int $size){}

    public function getSize() : int
    {
        return $this->size;
    }
}

class Folder implements FileSystem {
    private array $items = [];

    public function add(FileSystem $item) : void
    {
        $this->items[] = $item;
    }

    public function getSize() : int
    {
        return array_sum(array_map(fn($size)=> $size->getSize(),$this->items));
    }
}