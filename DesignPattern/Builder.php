<?php

class User {
    public function __construct(
        private string $first_name,
        private string $last_name,
        private int $age,
        private ?string $email = null,
        private ?string $job = null
    ){}
}

class UserBuilder {
    private string $first_name;
    private string $last_name;
    private int $age;
    private ?string $email = null;
    private ?string $job = null;

    public function setFirstname(string $first_name) : self {$this->first_name = $first_name; return $this;}
    public function setLastname(string $last_name) : self {$this->last_name = $last_name; return $this;}
    public function setAge(int $age) : self {$this->age = $age; return $this;}
    public function setEmail(string $email) : self {$this->email = $email; return $this;}
    public function setJob(string $job) : self {$this->job = $job; return $this;}
    public function build() : User { return new User($this->first_name,$this->last_name,$this->age,$this->email,$this->job);}

}
