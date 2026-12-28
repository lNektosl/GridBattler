<?php

declare(strict_types=1);

namespace App\Managers;

use App\Model\DTO\EntityDTO;
use App\Model\Enum\EntityType;
use App\Model\Enum\GameStatus;
use App\Services\GridService;
use App\Model\Entity\Player;
use App\Model\Action;
use App\Model\Entity\Bullet;
use App\Simulator\Simulator;
use App\Model\DTO\GameAnswerDTO;
use RuntimeException;

class GameManager
{
    private Player $p1;
    private Player $p2;
    private GridService $gridService;
    private Simulator $simulator;
    private GameStatus $gameStatus;
    private ?EntityDTO $winner;

    public function __construct(GridService $gridService)
    {
        $this->gridService = $gridService;
    }

    public function startGame(string $p1Name, string $p2Name): array
    {
        if (
            isset($_SESSION['game']) &&
            $_SESSION['game']['gameStatus'] === GameStatus::InProgress->value
        ) {
            $this->recoverGame($_SESSION['game']);
            return $this->simulator->getGrid();
        }
        $this->p1 = new Player($p1Name, 1);
        $this->p2 = new Player($p2Name, 2);
        return $this->createGame();
    }

    public function startNewGame(): array
    {
        if (!isset($_SESSION['game']['p1'], $_SESSION['game']['p2'])) {
            throw new RuntimeException('No players for a new game');
        }
        $game = $_SESSION['game'];
        $this->p1 = Player::fromArray($game['p1']);
        $this->p2 = Player::fromArray($game['p2']);
        $this->p1->revive();
        $this->p2->revive();
        return $this->createGame();
    }

    private function createGame()
    {
        $bullets = [];
        $grid = $this->gridService->createNewGrid(6, 6);
        $this->gridService->placePlayers($grid, $this->p1, $this->p2);
        $this->simulator = new Simulator($grid, $this->p1, $this->p2, $bullets);
        $this->gameStatus = GameStatus::InProgress;
        $this->winner = null;
        $this->saveGameState();
        return $grid;
    }

    public function processComands(array $data): GameAnswerDTO
    {
        $game = $_SESSION['game'];
        $this->gameStatus = GameStatus::from($game['gameStatus']);
        $this->winner = isset($game['winner'])
            ? EntityDTO::fromArray($game['winner'])
            : null;

        if ($this->gameStatus === GameStatus::Draw) {
            return new GameAnswerDTO(
                [],
                null,
                true
            );
        }
        if ($this->gameStatus === GameStatus::Win) {
            return new GameAnswerDTO(
                [],
                $this->winner,
                false
            );
        }
        $this->recoverGame($game);
        $result = [];
        $commands = $data['commands'] ?? [];
        $tie = false;

        $p1Actions = [];
        $p2Actions = [];

        foreach ($commands as $command) {
            $player = match ($command['player']) {
                'player 1' => $this->p1,
                'player 2' => $this->p2,
                default => throw new \InvalidArgumentException('Unknown player')
            };

            $action = Action::constructFromArray($command, $player);

            if ($player === $this->p1) {
                $p1Actions[] = $action;
            } else {
                $p2Actions[] = $action;
            }
        }
        $result = $this->simulator->simulate($p1Actions, $p2Actions);

        if ($this->p1->isDestroyed() && $this->p2->isDestroyed()) {
            $tie = true;
            $this->winner = null;
            $this->gameStatus = GameStatus::Draw;
        } elseif ($this->p1->isDestroyed()) {
            $this->winner = new EntityDTO(
                $this->p2->getName(),
                EntityType::Player->value,
                2
            );
            $this->gameStatus = GameStatus::Win;
        } elseif ($this->p2->isDestroyed()) {
            $this->winner = new EntityDTO(
                $this->p1->getName(),
                EntityType::Player->value,
                1
            );
            $this->gameStatus = GameStatus::Win;
        }


        $this->saveGameState();

        return new GameAnswerDTO($result, $this->winner, $tie);
    }

    private function saveGameState(): void
    {
        $_SESSION['game'] = [
            'gameStatus' => $this->gameStatus->value,
            'winner' => $this->winner?->toArray(),
            'grid' => $this->gridService->gridToArray(
                $this->simulator->getGrid()
            ),
            'p1' => $this->p1->toArray(),
            'p2' => $this->p2->toArray()
        ];
    }

    public function getGameStatus(): GameStatus
    {
        return $this->gameStatus;
    }

    private function recoverGame(array $game): void
    {
        $grid = $this->gridService->gridFromArray($game['grid']);

        $this->gameStatus = GameStatus::from($game['gameStatus']);
        $this->winner = isset($game['winner'])
            ? EntityDTO::fromArray($game['winner'])
            : null;

        if (!isset($game['p1'], $game['p2'])) {
            throw new RuntimeException("No Players?");
        }
        $this->p1 = Player::fromArray($game['p1']);
        $this->p2 = Player::fromArray($game['p2']);

        $bullets = [];

        foreach ($grid as $row) {
            foreach ($row as $tile) {
                $occupant = $tile->getOccupants()[0] ?? null;

                if ($occupant instanceof Bullet) {
                    $bullets[] = $occupant;
                    continue;
                }

                if ($occupant instanceof Player) {
                    $player = match ($occupant->getId()) {
                        $this->p1->getId() => $this->p1,
                        $this->p2->getId() => $this->p2,
                    };

                    $tile->clearOccupant([$occupant]);
                    $tile->addOccupant($player);
                    continue;
                }
            }
        }


        $this->simulator = new Simulator($grid, $this->p1, $this->p2, $bullets);
    }
}
