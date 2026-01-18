<?php

//Originator
class TextEditor {
    private string $content = '';
    
    public function write(string $text) : void
    {
        $this->content .= $text;
    }

    public function delete(int $length) : void
    {
        $this->content = substr($this->content,0,-$length);
    }

    public function getContent() : string
    {
        return $this->content;
    }

    public function save() : EditorMemento
    {
        return new EditorMemento($this->content);
    }

    public function restore(EditorMemento $memento) : void
    {
        $this->content = $memento->getState();
    }

}

//Memento
class EditorMemento {
    public function __construct(private string $content){}

    public function getState() : string
    {
        return $this->content;
    }
}

//Caretaker
class HistoryManager {
    private array $history  = [];

    public function save(EditorMemento $memento) : void
    {
        $this->history[] = $memento;
    }

    public function undo() : ?EditorMemento
    {
        return array_pop($this->history);
    }

}
