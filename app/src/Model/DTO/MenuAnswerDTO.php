<?php
declare(strict_types=1);
namespace App\Model\DTO;

class MenuAnswerDTO{
    public bool $succes;
    public string $output;

    public function __construct(bool $succes, string $output){
        $this->succes = $succes;
        $this->output = $output;
    }
}