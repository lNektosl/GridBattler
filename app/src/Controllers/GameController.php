<?php

namespace App\Controllers;

use App\Managers\GameManager;
use App\Model\Entity\Player;
use App\Model\Entity\Cover;

class GameController
{
    private GameManager $gameManager;

    public function __construct(GameManager $gameManager)
    {
        $this->gameManager = $gameManager;
    }

    public function index($vars = [])
    {
        if (isset($_SESSION['game'])) {
            unset($_SESSION['game']);
        }
        require __DIR__ . '/../Views/players.php';
    }

    public function gameStart()
    {
        $test1 = 'test1';
        $test2 = 'test2';
        $data = $_POST;
        $player1 = $data['player1'] ?? $test1; //CHANGe THIS TO NULL
        $player2 = $data['player2'] ?? $test2;

        foreach ([$player1, $player2] as $name) {
            if (!is_string($name) || !preg_match('/^[\p{L}\p{N} _-]{1,20}$/u', $name)) {
                http_response_code(400);
                exit('Name must be 1-20 letters, numbers, spaces, _ or -');
            }
        }

        $grid = $this->gameManager->startGame($player1, $player2);
        $gameStatus = $this->gameManager->getGameStatus()->value;
        require __DIR__ . '/../Views/terminal_game.php';
    }

    public function newGame()
    {
        header('Content-Type: application/json');

        $grid = $this->gameManager->startNewGame();
        $cells = [];

        foreach ($grid as $x => $column) {
            foreach ($column as $y => $tile) {
                $occupant = $tile->getOccupants()[0] ?? null;

                $cells[] = [
                    'x' => $x,
                    'y' => $y,
                    'type' => match (true) {
                        $occupant instanceof Player => 'player',
                        $occupant instanceof Cover => 'cover',
                        default => 'empty',
                    },
                    'playerNum' => $occupant instanceof Player ? $occupant->getPlayerNum() : null,
                ];
            }
        }

        echo json_encode(['success' => true, 'cells' => $cells]);
    }

    private function validateCommands(mixed $data): void
    {
        $commands = $data['commands'] ?? null;
        if (!is_array($commands) || count($commands) !== 10) {
            throw new \InvalidArgumentException('Expected 10 commands');
        }

        $perPlayer = ['player 1' => 0, 'player 2' => 0];

        foreach ($commands as $c) {
            $player = $c['player'] ?? null;
            $x = $c['target']['x'] ?? null;
            $y = $c['target']['y'] ?? null;

            $valid = in_array($player, ['player 1', 'player 2'], true)
                && match ($c['commandName'] ?? null) {
                    'wait' => true,
                    'move' => in_array($c['direction'] ?? null, ['u', 'd', 'l', 'r'], true),
                    'shoot' => is_int($x) && is_int($y) && $x >= 0 && $x < 6 && $y >= 0 && $y < 6,
                    default => false,
                };

            if (!$valid) {
                throw new \InvalidArgumentException('Invalid command');
            }
            $perPlayer[$player]++;
        }

        if ($perPlayer['player 1'] !== 5 || $perPlayer['player 2'] !== 5) {
            throw new \InvalidArgumentException('Each player needs 5 commands');
        }
    }

    public function processCommands()
    {
        header('Content-Type: application/json');

        try {
            if (!isset($_SESSION['game'])) {
                throw new \InvalidArgumentException('No active game');
            }

            $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            $this->validateCommands($data);

            $result = $this->gameManager->processComands($data);
            echo json_encode($result->toArray(), JSON_THROW_ON_ERROR);

        } catch (\InvalidArgumentException | \JsonException $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
        } catch (\Throwable $e) {
            error_log((string) $e);
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error']);
        }
    }
}
