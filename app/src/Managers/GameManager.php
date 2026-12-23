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
            $this->winner=null;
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
            'p1Id' => $this->p1->getId(),
            'p2Id' => $this->p2->getId()
        ];
    }

    public function getGameStatus():GameStatus{
        return $this->gameStatus;
    }

    private function recoverGame(array $game): void
    {
        $grid = $this->gridService->gridFromArray($game['grid']);

        $this->gameStatus = GameStatus::from($game['gameStatus']);
        $this->winner = isset($game['winner'])
            ? EntityDTO::fromArray($game['winner'])
            : null;


        $playerHolder = null;
        $playerHolder2 = null;
        $bullets = [];

        foreach ($grid as $row) {
            foreach ($row as $tile) {
                $occupant = $tile->getOccupants()[0] ?? null;

                if ($occupant instanceof Bullet) {
                    $bullets[] = $occupant;
                    continue;
                }

                if (!$occupant instanceof Player) {
                    continue;
                }

                if ($occupant->getId() === $game['p1Id']) {
                    $playerHolder = $occupant;
                }

                if ($occupant->getId() === $game['p2Id']) {
                    $playerHolder2 = $occupant;
                }
            }
        }
        if ($playerHolder === null || $playerHolder2 === null) {
            throw new RuntimeException("No Players?");
        }

        $this->p1 = $playerHolder;
        $this->p2 = $playerHolder2;


        $this->simulator = new Simulator($grid, $this->p1, $this->p2, $bullets);
    }
}
