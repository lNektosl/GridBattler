<?php

declare(strict_types=1);

namespace App\Model\Entity;

class Player extends Entity
{
    private string $name;
    private ?int $endX = null;
    private ?int $endY = null;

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

    public function setEndXY(?int $x, ?int $y)
    {
        $this->endX = $x;
        $this->endY = $y;
    }

    public function toArray(): array
    {
        return [
            ...$this->baseToArray(),
            'type' => 'player',
            'name' => $this->name,
            'endX' => $this->endX,
            'endY' => $this->endY,
        ];
    }

    public static function fromArray(array $data): self
    {
        $player = new self($data['name']);

        $player->restoreBaseData($data);

        $player->setEndXY(
            $data['endX'],
            $data['endY']
        );

        return $player;
    }

    public function attemptToMove(string $direction)
    {
        #todo Some bug with movement
        switch ($direction) {
            case "u":
                $this->endY--;
                break;
            case "d":
                $this->endY++;
                break;
            case "r":
                $this->endX++;
                break;
            case "l":
                $this->endX--;
                break;
            default:
                throw new \Exception("Unknown direction");
        }
    }

    public function getEndCoordinate(): array
    {
        return [$this->endX, $this->endY];
    }

    public function declineMove()
    {
        $this->setEndXY($this->x, $this->y);
    }
    public function acceptMove()
    {
        $this->setXY($this->endX, $this->endY);
    }
    public function acceptMoveAndReturnCoordinates(): array
    {
        $this->setXY($this->endX, $this->endY);
        return [$this->endX, $this->endY];
    }
    public function __collision()
    {
        $this->destroyed = true;
    }
}
