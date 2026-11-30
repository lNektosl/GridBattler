<?php

declare(strict_types=1);

namespace App\Model\Entity;

class Player extends Entity
{
    private string $name;
    private int $endX;
    private int $endY;

    public function __construct(string $name)
    {
        parent::__construct();
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function getEndX()
    {
        return $this->endX;
    }

    public function getEndY()
    {
        return $this->endY;
    }

    public function setEndXY(int $x, int $y)
    {
        $this->endX = $x;
        $this->endY = $y;
    }

    public function __collision()
    {
        echo "Collision detected for player: " . $this->name;
    }
}
