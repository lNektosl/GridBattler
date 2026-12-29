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
        $motd = "It's a message of today";
        require __DIR__ . '/../Views/players.php';
    }

}