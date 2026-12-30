<?php
declare(strict_types=1);
namespace App\Model\DTO;

class MenuAnswerDTO{
    public bool $success;
    public bool $redirect;
    public string $output;

    public function __construct(bool $success, bool $redirect, string $output){
        $this->success = $success;
        $this->redirect = $redirect;
        $this->output = $output;
    }
}