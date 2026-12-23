<?php
declare(strict_types=1);

namespace App\Model\DTO;

class EntityDTO
{
    public ?string $name;
    public string $type;
    public ?int $playerNum;

    public function __construct(?string $name, string $type, ?int $playerNum)
    {
        $this->name = $name;
        $this->type = $type;
        $this->playerNum = $playerNum;
    }

    public function toArray(): array
    {
        return [
            "name" => $this->name,
            "type" => $this->type,
            "playerNum" => $this->playerNum
        ];
    }

    public static function fromArray(array $data): EntityDTO
    {
        return new self(
            $data['name'],
            $data['type'],
            $data['playerNum']
        );
    }
}