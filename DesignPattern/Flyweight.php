<?php

class Characters {
    public function __construct(private string $chars){}
}

class CharactersFactory {
    private static array $characters = [];

    public static function get(string $char){
        if(!isset(self::$characters[$char])){
            self::$characters[$char] = new Characters($char);
        }
        return self::$characters[$char];
    }
}