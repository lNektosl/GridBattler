<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Managers\MenuManager;
use App\Model\DTO\MenuAnswerDTO;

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

        if (in_array($state, ['/', '/profile', '/settings', '/game'], true)) {
            $_SESSION['menu'] = $state;
        } else {
            $_SESSION['menu'] = '/';
        }
        $motd = "It's a message of today";
        require __DIR__ . '/../Views/terminal_menu.php';
    }

    public function getCommands()
    {
        $commands = $this->menuManager->getCommands();
        echo json_encode($commands);
    }

    public function processCommand()
    {
        header('Content-Type: application/json');

        try {
            $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            $input = $data['сommand'] ?? null;

            if (!is_string($input)) {
                http_response_code(400);
                echo json_encode(new MenuAnswerDTO(false, "No command"));
                return;
            }

            $output = $this->menuManager->processCommand($input);

            if ($output === null) {
                http_response_code(400);
                echo json_encode(new MenuAnswerDTO(false, 'Invalid command'));
                return;
            }

            echo json_encode(new MenuAnswerDTO(false, $output));

        } catch (\JsonException $e) {
            http_response_code(400);
            echo json_encode(new MenuAnswerDTO(false, 'Invalid JSON'));
        }
    }
}