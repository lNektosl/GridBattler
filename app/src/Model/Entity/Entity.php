<?php

declare(strict_types=1);

namespace App\Model\Entity;

abstract class Entity
{
    protected string $id;
    protected int $x;
    protected int $y;
    protected bool $destroyed;

    public function __construct()
    {
        $this->id = uniqid();
        $this->destroyed = false;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setXY(int $x, int $y): void
    {
        $this->x = $x;
        $this->y = $y;
    }
    public function getX(): int
    {
        return $this->x;
    }

    public function getCoordinate():array{
        return [$this->x, $this->y];
    } 

    public function getY(): int
    {
        return $this->y;
    }

    public function baseToArray(): array
    {
        return [
            'id' => $this->id,
            'x' => $this->x,
            'y' => $this->y,
            'destroyed' => $this->destroyed,
        ];
    }


    public function restoreBaseData(array $data): void
    {
        $this->id = $data['id'];
        $this->setXY($data['x'], $data['y']);
        $this->destroyed = $data['destroyed'] ?? false;
    }

    abstract public function toArray(): array;

    abstract public function __collision();

    public function isDestroyed(): bool
    {
        return $this->destroyed;
    }
}
