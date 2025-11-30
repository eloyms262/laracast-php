<?php
class Task
{
    public $description;
    public $completed = false;

    public function __construct($description = null)
    {
        if ($description !== null) {
            $this->description = $description;
        }
    }

    public function complete(): void
    {
        $this->completed = true;
    }

    public function isComplete()
    {
        return $this->completed;
    }

    public function getDescription()
    {
        return $this->description;
    }
}

?>