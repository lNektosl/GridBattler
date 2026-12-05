<?php

declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\DTO\EntityDTO;
use App\Model\DTO\EntityType;
use App\Model\Action;
use App\Model\Entity\Cover;
use App\Model\Entity\Entity;
use App\Model\Entity\Player;
use App\Model\Tile;

class Simulator
{
    private Bullet $bullets;
    private ?ActionDTO $p1Action;
    private ?ActionDTO $p2Action;
    private Player $player1;
    private Player $player2;
    private array $grid;

    public function __construct(array $grid, Player $player1, Player $player2)
    {
        $this->grid = $grid;
        $this->player1 = $player1;
        $this->player2 = $player2;
    }

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) !== count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i < count($p1Actions); $i++) {
            $this->calculateEndCoordinates($p1Actions[$i]);
            $this->calculateEndCoordinates($p2Actions[$i]);


            $this->p1Action = $this->processAction($p1Actions[$i], 1);
            $this->p2Action = $this->processAction($p2Actions[$i], 2);


            if ($this->p1Action === null || $this->p2Action === null) {
                continue;
            }
            if ($this->player1->getCoordinate() === $this->player2->getCoordinate()) {
                $this->p1Action->destroyed = true;
                $this->p2Action->destroyed = true;

                $this->player1->__collision();
                $this->player2->__collision();
            }
            $result[] = [
                $this->p1Action,
                $this->p2Action
            ];
            if ($this->p1Action->destroyed || $this->p2Action->destroyed) {
                break;
            }
        }
        return $result;
    }

    private function calculateEndCoordinates(Action $action): void
    {
        $player = $action->getPlayer();

        $player->setEndXY($player->getX(), $player->getY());

        if ($action->getCommandName() === "move") {
            $direction = strtolower($action->getDirection());
            $player->attemptToMove($direction);
        }
    }

    private function wait(Action $action, int $playerNum): ActionDTO
    {
        $player = $action->getPlayer();
        return $this->buildActionDTOFromPlayer($player, $playerNum, $player->getCoordinate(), $player->getCoordinate(), false);
    }

    private function movePlayer(Action $action, int $playerNum): ActionDTO
    {
        $player = $action->getPlayer();
        $from = $player->getCoordinate();
        $currentTile = $this->grid[$player->getX()][$player->getY()];

        if (
            !isset($this->grid[$player->getEndX()]) ||
            !isset($this->grid[$player->getEndX()][$player->getEndY()])
        ) {
            $player->declineMove();
            return $this->wait($action, $playerNum);
        }
        $nextTile = $this->grid[$player->getEndX()][$player->getEndY()];
        if ($nextTile->isOccupied()) {
            $occupants = $nextTile->getOccupants();
            foreach ($occupants as $occupant) {
                if ($occupant instanceof Cover) {
                    $player->declineMove();
                    return $this->wait($action, $playerNum);
                }
                if ($occupant instanceof Bullet) {
                    $player->__collision();
                    $occupant->__collision();
                    return $this->buildActionDTOFromPlayer(
                        $player,
                        $playerNum,
                        $from,
                        $player->acceptMoveAndReturnCoordinates(),
                        true
                    );
                }
                if ($occupant instanceof Player) {
                    if ($this->player1->getEndCoordinate() === $this->player2->getEndCoordinate()) {
                        $player->__collision();
                        $occupant->__collision();
                        return $this->buildActionDTOFromPlayer(
                            $player,
                            $playerNum,
                            $from,
                            $player->acceptMoveAndReturnCoordinates(),
                            true
                        );
                    }

                }
            }
        }
        $currentTile->clearOccupant([$player]);
        $nextTile->setOccupant($player);

        return $this->buildActionDTOFromPlayer(
            $player,
            $playerNum,
            $from,
            $player->acceptMoveAndReturnCoordinates(),
            false
        );
    }

    private function buildActionDTOFromPlayer(Player $player, int $playerNum, array $from, array $to, bool $destroyed): ActionDTO
    {

        $entity = new EntityDTO(
            $player->getName(),
            EntityType::Player->value,
            $playerNum
        );
        return new ActionDTO(
            $entity,
            $from,
            $to,
            $destroyed
        );
    }

    private function processAction(Action $action, int $playerNum): ?ActionDTO
    {
        switch ($action->getCommandName()) {
            case "wait":
                return $this->wait($action, $playerNum);
            case "move":
                return $this->movePlayer($action, $playerNum);
            default:
                return null;
        }
    }

    public function getGrid(): array
    {
        return $this->grid;
    }
}
