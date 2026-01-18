<?php

interface ChatMediator {
    public function sendMessage(string $message, ChatUser $user);
}

class ChatRoom implements ChatMediator {
    private array $users = [];
    
    public function addUser(ChatUser  $user) : self
    {
        $this->users[] = $user;
        return $this;
    }


    public function sendMessage(string $message, ChatUser $sender)
    {
        foreach($this->users as $user){
            if($user !== $sender){
                $user->received($message);
            }
        }
    }
}

class ChatUser {

    public function __construct(
        private string $user_name,
        private ChatRoom $chatrooom
    ){}

    public function send(string $message)
    {
        $this->chatrooom->sendMessage($message,$this);
    }

    public function received(string $message)
    {
        echo "{$this->user_name} receives: {$message}<br>";
    }

}