<?php
declare(strict_types=1);

namespace App\Managers;

use App\Interface\IMenu;
use App\Menu\GameMenu;
use App\Menu\MainMenu;
use App\Menu\ProfileMenu;
use App\Menu\SettingsMenu;

class MenuManager
{
    private IMenu $currentMenu;
    private string $state;

    public function __construct()
    {
        $this->setState($_SESSION['menu'] ?? '/');
    }

    private function setState(string $state): void
    {
        $this->currentMenu = match ($state) {
            '/profile' => new ProfileMenu(),
            '/settings' => new SettingsMenu(),
            '/game' => new GameMenu(),
            default => new MainMenu(),
        };
        $this->state = $state;
        $_SESSION['menu'] = $state;
    }
}