<?php
interface Command {
    public function execute() : void;
}

class SaveCommand implements Command {
    public function execute(): void
    {
        echo "Saving your data--->>>>>>>";
    }
}

class BTN {
    public function __construct(private Command $command){}
    public function clickSave() : void
    {
        $this->command->execute();
    } 
}