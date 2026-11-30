<?php

namespace App\Controllers;

use App\Managers\GameManager;
use App\Model\Action;

class GameController
{
    private GameManager $gameManager;

    public function __construct(GameManager $gameManager)
    {
        $this->gameManager = $gameManager;
    }

    public function index($vars = [])
    {
        require __DIR__ . '/../Views/players.php';
    }

    public function gameStart()
    {
        $data = $_POST;

        $player1 = $data['player1'] ?? null;
        $player2 = $data['player2'] ?? null;

        $grid = $this->gameManager->startGame($player1, $player2);
        require __DIR__ . '/../Views/game.php';
    }

    public function processCommands()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->gameManager->processComands($data);


        $response = [
            'success' => true,
            'message' => 'Commands received successfully',
            'result' => $result
        ];

        echo json_encode($response);
    }
}
