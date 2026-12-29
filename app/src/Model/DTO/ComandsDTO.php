<?php
declare(strict_types=1);
namespace App\Model\DTO;

class ComandsDTO
{
    public array $commands;


    public function __construct(array $commands){
        $this->commands = $commands;
    }
}