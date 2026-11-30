<?php

declare(strict_types=1);

namespace App\Model\Entity;

class Cover extends Entity
{
    public function __construct(int $x, int $y)
    {
        parent::__construct();
        $this->setXY($x, $y);
    }
    public function toArray(): array
    {
        return [
            ...$this->baseToArray(),
            'type' => 'cover',
        ];
    }

    public static function fromArray(array $data): self
    {
        $cover = new self(
            $data['x'],
            $data['y']
        );

        $cover->restoreBaseData($data);

        return $cover;
    }
    public function __collision()
    {
        echo "Collision detected for cover.";
    }
}
