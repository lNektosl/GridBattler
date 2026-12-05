<?php

declare(strict_types=1);

namespace App\Model\Entity;

class Bullet extends Entity
{
    private int $endX;
    private int $endY;

    public function __construct(int $endX, int $endY,)
    {
        parent::__construct();
        $this->endX = $endX;
        $this->endY = $endY;
    }


    public function setEndXY(int $endX, int  $endY): void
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
        ];
    }

    public static function fromArray(array $data): self
    {
        $bullet = new self(
            $data['endX'],
            $data['endY']
        );

        $bullet->restoreBaseData($data);

        return $bullet;
    }

    public function __collision()
    {
        $this->destroyed = true;
    }
}
