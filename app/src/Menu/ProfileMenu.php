<?php
declare(strict_types=1);
namespace App\Menu;
use App\Interface\IMenu;
use App\Model\DTO\MenuAnswerDTO;
class ProfileMenu implements IMenu
{
    public function loadContent(): array
    {
        return [];
    }

    public function returnCommands(): array
    {
        return [
            'login' => 'login into your account',
            'register' => 'create new account',
            'back' => 'main menu'
        ];
    }

    public function returnCommandsWithAgs(): array
    {
        return [
            'login' => 0,
            'register' => 0,
            'back' => 0
        ];
    }

    public function processCommand(string $command, array $args): ?MenuAnswerDTO
    {
        return null;
    }
}