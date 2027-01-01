<?php

class Badge
{
    private $name;
    private $color;

    public function __construct(string $name, string $color = null)
    {
        $this->name = $name;
        $this->color = isset($color) ? $color : 'grey';
    }

    public function text()
    {
        if (strpos($this->name, 'VIP') === 0) {
            return 'Very important: ' . $this->name;
        } else {
            return $this->name . ' (' . $this->color . ')';
        }
    }
}
