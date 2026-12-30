<?php
declare(strict_types=1);
namespace App\Model\DTO;

use App\Model\Enum\MenuState;

class MenuAnswerDTO
{
    public bool $success;
    public string $output;
    public ?string $nextState;


    public function __construct(bool $success, string $output, ?MenuState $nextState)
    {
        $this->success = $success;
        $this->output = $output;
        $this->nextState = $nextState?->value;
    }
}