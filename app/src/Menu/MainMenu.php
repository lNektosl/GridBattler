<?php
declare(strict_types=1);
namespace App\Menu;

use App\Interface\IMenu;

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

    public function processCommand(string $command): ?string
    {
        var_dump($command);
        return $command === 'back' ? '/' : null;
    }
}