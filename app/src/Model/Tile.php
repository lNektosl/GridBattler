<?php
declare(strict_types=1);
namespace App\Model;

use App\Model\Entity\Entity;
use App\Model\Entity\Bullet;
use App\Model\Entity\Player;
use App\Model\Entity\Cover;

class Tile
{
    private array $occupants = [];

    public function __construct(?Entity $occupant = null)
    {
        if ($occupant !== null) {
            $this->occupants[] = $occupant;
        }
    }

    public function isOccupied(): bool
    {
        return !empty($this->occupants);
    }

    public function setOccupant(?Entity $entity): void
    {
        $this->occupants = $entity === null ? [] : [$entity];
    }

    public function addOccupant(Entity $entity): void
    {
        $this->occupants[] = $entity;
    }

    public function clearOccupant(array $remove): void
    {
        $this->occupants = array_values(
            array_filter(
                $this->occupants,
                fn(Entity $occupant) => !in_array($occupant, $remove, true)
            )
        );
    }

    public function getOccupants(): array
    {
        return $this->occupants;
    }

    public function toArray(): array
    {
        return [
            'occupant' => array_map(
                fn(Entity $entity) => $entity->toArray(),
                $this->occupants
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
