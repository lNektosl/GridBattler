<?php
declare(strict_types=1);
namespace App\Menu;

use App\Interface\IMenu;
use App\Model\DTO\MenuAnswerDTO;
use App\Model\Enum\MenuState;
class MainMenu implements IMenu
{
    public function loadContent(): array
    {
        return [];
    }

    public function returnCommands(): array
    {
        return [
            'settings' => 'setting menu',
            'profile' => 'profile menu',
            'game' => 'game menu',
            'back' => 'main menu'
        ];
    }

    public function returnCommandsWithAgs(): array
    {
        return [
            'settings' => 0,
            'profile' => 0,
            'game' => 0,
            'back' => 0
        ];
    }

    public function processCommand(string $command, array $args): ?MenuAnswerDTO
    {
        switch ($command) {
            case 'profile':
                return new MenuAnswerDTO(true, "entering profile", MenuState::PROFILE);
            default:
                return null;
        }
    }
}