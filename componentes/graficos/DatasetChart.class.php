<?php

class DatasetChart implements JsonSerializable{

    private $title;
    private $data;
    private $color = '#FF0000';
    

    public function jsonSerialize(){
        return [
            'label' => $this->title,
            'data' => $this->data,
            'borderColor' => $this->color,
            'backgroundColor' => $this->color,
            'barPercentage' => 1,
            'categoryPercentage' => 0.9,
        ];
    }

    public function data($data){
        $this->data = $data;
    }

    /**
     * Get the value of title
     */ 
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set the value of title
     *
     * @return  self
     */ 
    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Get the value of color
     */ 
    public function getcolor()
    {
        return $this->color;
    }

    /**
     * Set the value of color
     *
     * @return  self
     */ 
    public function setcolor($color)
    {
        $this->color = $color;

        return $this;
    }
}