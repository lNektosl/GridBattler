<?php

namespace App\Model\DTO;

use App\Model\DTO\EntityDTO;

class GameAnswerDTO
{
    public array $actions;
    public ?EntityDTO $winner;
    public bool $tie;

    public function __construct(array $actions, ?EntityDTO $winner, bool $tie)
    {
        $this->actions = $actions;
        $this->winner = $winner;
        $this->tie = $tie;

    }

    public function toArray(): array
    {
        return [
            'actions' => $this->actions,
            'winner' => $this->winner,
            'tie' => $this->tie,
        ];
    }

}