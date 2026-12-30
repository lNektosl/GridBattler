<?php
declare(strict_types=1);
namespace App\Menu;
use App\Interface\IMenu;
use App\Model\DTO\MenuAnswerDTO;
class SettingsMenu implements IMenu
{

    public function loadContent(): array
    {
        return [];
    }

    public function returnCommands(): array
    {
        return ['back' => 'main menu'];
    }

    public function returnCommandsWithAgs(): array
    {
        return [
            'back' => 0
        ];
    }

    public function processCommand(string $command, array $args): ?MenuAnswerDTO
    {
        return null;
    }
}