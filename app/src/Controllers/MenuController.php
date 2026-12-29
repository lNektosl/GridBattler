<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Managers\MenuManager;

class MenuController
{
    private MenuManager $menuManager;

    public function __construct(MenuManager $menuManager)
    {
        $this->menuManager = $menuManager;
    }

    public function index($vars = [])
    {
        $page = $vars['page'] ?? '';
        $state = '/' . trim($page, '/');

        if (in_array($state, ['/', '/profile', '/settings','/game'], true)) {
            $_SESSION['menu'] = $state;
        } else {
            $_SESSION['menu'] = '/';
        }
        $motd = "It's a message of today";
        require __DIR__ . '/../Views/terminal_menu.php';
    }

    public function getCommands(){
        $commands = $this->menuManager->getCommands();
        echo json_encode($commands);
    }
}