<?php
declare(strict_types=1);

namespace App\Managers;

use App\Interface\IMenu;
use App\Menu\GameMenu;
use App\Menu\MainMenu;
use App\Menu\ProfileMenu;
use App\Menu\SettingsMenu;

use App\Model\DTO\ComandsDTO;
use App\Model\DTO\MenuAnswerDTO;

class MenuManager
{
    private IMenu $currentMenu;
    private string $state;

    public function __construct()
    {
        $this->setState($_SESSION['menu'] ?? '/');
    }

    public function processCommand(string $command, array $args): ?MenuAnswerDTO
    {
        $allowed = $this->currentMenu->returnCommandsWithAgs();

        if (!array_key_exists($command, $allowed) || count($args) !== $allowed[$command]) {
            return null;
        }

        $result = $this->currentMenu->processCommand($command, $args);

        if($result->nextState){
            $this->setState($result->nextState);
        }
        return $result;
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