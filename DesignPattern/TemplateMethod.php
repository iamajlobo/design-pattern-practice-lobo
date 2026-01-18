<?php
abstract class DataProccessor {
    public function process() : void
    {
        $this->readData();
        $this->proccessData();
        $this->saveData();
    }

    abstract protected function readData();
    abstract protected function proccessData();

    protected function saveData() : void
    {
        echo "Saving Data _>>>>>>>>><br>";
    }
}

class PDF extends DataProccessor {
    protected function readData()
    {
        echo "Reading data>>>>>>> <br>";
    }

    protected function proccessData()
    {
        echo "Processing data >>>>>>>><br>";
    }

}