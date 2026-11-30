<?php
declare(strict_types=1);
namespace App\Model;

use App\Model\Entity\Entity;
use App\Model\Entity\Bullet;
use App\Model\Entity\Player;
use App\Model\Entity\Cover;

class Tile
{
    private array $occupant = [];

    public function __construct(?Entity $occupant = null)
    {
        if ($occupant !== null) {
            $this->occupant[] = $occupant;
        }
    }

    public function isOccupied(): bool
    {
        return !empty($this->occupant);
    }

    public function setOccupant(?Entity $entity): void
    {
        $this->occupant = $entity === null ? [] : [$entity];
    }

    public function getOccupants(): array
    {
        return $this->occupant;
    }

    public function toArray(): array
    {
        return [
            'occupant' => array_map(
                fn(Entity $entity) => $entity->toArray(),
                $this->occupant
            )
        ];
    }

    public static function fromArray(array $data): self
    {
        $entityData = $data['occupant'][0] ?? null;

        if ($entityData === null) {
            return new self();
        }

        $entity = match ($entityData['type']) {
            'player' => Player::fromArray($entityData),
            'bullet' => Bullet::fromArray($entityData),
            'cover' => Cover::fromArray($entityData),
            default => throw new \InvalidArgumentException(
                'Unknown entity type: ' . $entityData['type']
            )
        };

        return new self($entity);
    }
}
