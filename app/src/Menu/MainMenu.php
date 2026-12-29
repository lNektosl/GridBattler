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
            'settings'=>'setting menu',
            'profile' => 'profile menu',
            'game' => 'game menu',
            'back' => 'main menu'];
    }

    public function processCommand(string $command): ?string
    {
        return $command === 'back' ? '/' : null;
    }
}