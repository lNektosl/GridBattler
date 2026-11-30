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

    

    public function __collision()
    {
        echo "Collision detected for player: " . $this->name;
    }
}
