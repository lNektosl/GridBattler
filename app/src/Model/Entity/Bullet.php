<?php

declare(strict_types=1);

namespace App\Model\Entity;

class Bullet extends Entity
{
    private int $endX;
    private int $endY;

    private int $startX;
    private int $startY;

    public function __construct(int $startX, int $startY, int $endX, int $endY)
    {
        parent::__construct();
        $this->startX = $startX;
        $this->startY = $startY;
        $this->x = $startX;
        $this->y = $startY;
        $this->endX = $endX;
        $this->endY = $endY;
    }


    public function setEndXY(int $endX, int $endY): void
    {
        $this->endX = $endX;
        $this->endY = $endY;
    }

    public function getEndX(): int
    {
        return $this->endX;
    }

    public function getEndY(): int
    {
        return $this->endY;
    }

    public function toArray(): array
    {
        return [
            ...$this->baseToArray(),
            'type' => 'bullet',
            'endX' => $this->endX,
            'endY' => $this->endY,
            'startX' => $this->startX,
            'startY' => $this->startY
        ];
    }

    public static function fromArray(array $data): self
    {
        $bullet = new self(
            $data['startX'],
            $data['startY'],
            $data['endX'],
            $data['endY']
        );

        $bullet->restoreBaseData($data);

        return $bullet;
    }

    //Bresenham's 4-connected line algorithm 
    public function move(): void
    {
        $dx = abs($this->endX - $this->startX);
        $dy = abs($this->endY - $this->startY);

        $sx = $this->endX <=> $this->startX;
        $sy = $this->endY <=> $this->startY;

        if ($this->x === $this->endX && $this->y === $this->endY) {
            return;
        }

        $f = ($this->x - $this->endX) * $sx * $dy
            - ($this->y - $this->endY) * $sy * $dx;

        $fx = $f + $dy;
        $fy = $f - $dx;

        if ($this->x === $this->endX) {
            $this->y += $sy;
        } elseif ($this->y === $this->endY) {
            $this->x += $sx;
        } elseif (abs($fx) < abs($fy)) {
            $this->x += $sx;
        } else {
            $this->y += $sy;
        }

        if ($this->x === $this->endX && $this->y === $this->endY) {
            $this->endX += $dx * $sx;
            $this->endY += $dy * $sy;
        }
    }

    public function __collision()
    {
        $this->destroyed = true;
    }
}
