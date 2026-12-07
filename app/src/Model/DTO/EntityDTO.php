<?php
declare(strict_types=1);

namespace App\Model\DTO;

class EntityDTO{
    public ?string $name;
    public string $type;
    public ?int $playerNum;

    public function __construct(?string $name, string $type, ?int $playerNum) 
    {
        $this->name = $name;
        $this->type = $type;
        $this->playerNum = $playerNum;
    }
}