<?php
declare(strict_types=1);

namespace App\Managers;

use App\Interface\IMenu;
use App\Menu\GameMenu;
use App\Menu\MainMenu;
use App\Menu\ProfileMenu;
use App\Menu\SettingsMenu;

use App\Model\DTO\ComandsDTO;

class MenuManager
{
    private IMenu $currentMenu;
    private string $state;

    public function __construct()
    {
        $this->setState($_SESSION['menu'] ?? '/');
    }

    public function processCommand(string $input): ?array
    {
        $command = $this->parseCommand($input);
        if ($command == null) {
            return null;
        }
        return ["message" => "hi"];
    }

    private function parseCommand(string $input): ?array
    {
        $parts = preg_split('/\s+/', trim($input), -1, PREG_SPLIT_NO_EMPTY);

        if ($parts === []) {
            return null;
        }

        $command = strtolower(array_shift($parts));
        $allowed = $this->currentMenu->returnCommandsWithAgs();

        if (!array_key_exists($command, $allowed)) {
            return null;
        }

        if (count($parts) !== $allowed[$command]) {
            return null;
        }

        return ['command' => $command, 'args' => $parts];
    }

    public function getCommands(): ComandsDTO
    {
        $commands = $this->currentMenu->returnCommands();
        return new ComandsDTO($commands);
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