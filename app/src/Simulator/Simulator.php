<?php

declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\DTO\EntityDTO;
use App\Model\Enum\EntityType;
use App\Model\Action;
use App\Model\Entity\Cover;
use App\Model\Entity\Entity;
use App\Model\Entity\Player;
use App\Model\Tile;

class Simulator
{
    private array $bullets;
    private Player $player1;
    private Player $player2;
    private array $grid;

    public function __construct(array $grid, Player $player1, Player $player2, array $bullets)
    {
        $this->bullets = $bullets;
        $this->grid = $grid;
        $this->player1 = $player1;
        $this->player2 = $player2;
        $this->bullets = $bullets;
    }

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) !== count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i < count($p1Actions); $i++) {
            $fromP1 = $this->player1->getCoordinate();
            $fromP2 = $this->player2->getCoordinate();
            $this->calculateEndCoordinates($p1Actions[$i]);
            $this->calculateEndCoordinates($p2Actions[$i]);

            $this->validateAction($p1Actions[$i]);
            $this->validateAction($p2Actions[$i]);

            $this->executeAction($p1Actions[$i], $result);
            $this->executeAction($p2Actions[$i], $result);

            $this->checkCollision($this->player1);
            $this->checkCollision($this->player2);

            $bulletActions = $this->simulateBullets();

            $this->checkCollision($this->player1);
            $this->checkCollision($this->player2);

            $p1Action = $this->buildActionDTOFromPlayer($this->player1, 1, $fromP1);
            $p2Action = $this->buildActionDTOFromPlayer($this->player2, 2, $fromP2);

            $result[] = array_merge(
                [$p1Action, $p2Action],
                $bulletActions
            );

            if ($this->player1->isDestroyed() || $this->player2->isDestroyed()) {
                break;
            }
        }
        return $result;
    }

    private function simulateBullets(): array
    {
        $result = [];

        foreach ($this->bullets as $key => $bullet) {
            $from = $bullet->getCoordinate();
            if ($bullet->isDestroyed()) {
                $this->grid[$bullet->getX()][$bullet->getY()]->clearOccupant([$bullet]);
                $result[] = $this->buildActionDTOFromBullet($bullet, $from);
                unset($this->bullets[$key]);
                continue;
            }

            $startTile = $this->grid[$bullet->getX()][$bullet->getY()];
            $startTile->clearOccupant([$bullet]);

            $bullet->move();

            if (
                !isset($this->grid[$bullet->getX()]) ||
                !isset($this->grid[$bullet->getX()][$bullet->getY()])
            ) {
                $bullet->setXY($from[0], $from[1]);
                $bullet->__collision();
                $result[] = $this->buildActionDTOFromBullet($bullet, $from);
                unset($this->bullets[$key]);
                continue;
            }

            $tile = $this->grid[$bullet->getX()][$bullet->getY()];

            if ($this->checkCollisionWithCover($tile)) {
                $bullet->setXY($from[0], $from[1]);
                $bullet->__collision();
                $result[] = $this->buildActionDTOFromBullet($bullet, $from);
                unset($this->bullets[$key]);
                continue;
            }

            $tile->addOccupant($bullet);

            $this->checkCollision($bullet);

            $result[] = $this->buildActionDTOFromBullet($bullet, $from);

            if ($bullet->isDestroyed()) {
                unset($this->bullets[$key]);
            }
        }

        $this->bullets = array_values($this->bullets);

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

    private function validateAction(Action $action): void
    {
        $player = $action->getPlayer();

        if (
            !isset($this->grid[$player->getEndX()]) ||
            !isset($this->grid[$player->getEndX()][$player->getEndY()])
        ) {
            $player->declineMove();
            return;
        }

        $nextTile = $this->grid[$player->getEndX()][$player->getEndY()];
        $occupants = $nextTile->getOccupants();
        foreach ($occupants as $occupant) {
            if ($occupant instanceof Cover) {
                $player->declineMove();
                return;
            }
        }
    }

    private function executeAction(Action $action, array &$result): void
    {
        switch ($action->getCommandName()) {
            case "wait":
                break;
            case "move":
                $this->movePlayer($action);
                break;
            case "shoot":
                $this->shoot($action, $result);
                break;
            default:
                return;
        }
    }

    private function shoot(Action $action, array &$result): void
    {
        $bullet = new Bullet(
            $action->getPlayer()->getX(),
            $action->getPlayer()->getY(),
            $action->getTarget()['x'],
            $action->getTarget()['y']
        );
        $bullet->move();
        if (!isset($this->grid[$bullet->getX()][$bullet->getY()])) {
            return;
        }
        $tile = $this->grid[$bullet->getX()][$bullet->getY()];
        if ($this->checkCollisionWithCover($tile)) {
            return;
        }
        $actions = $this->buildActionDTOFromBullet($bullet, $bullet->getCoordinate());
        $tile->addOccupant($bullet);
        $this->bullets[] = $bullet;
        $result[] = $actions;
    }

    private function checkCollision(Entity $entity): void
    {
        $tile = $this->grid[$entity->getX()][$entity->getY()];

        foreach ($tile->getOccupants() as $occupant) {
            if ($occupant === $entity) {
                continue;
            }

            if ($occupant instanceof Bullet) {
                $entity->__collision();
                $occupant->__collision();
            }

            if ($occupant instanceof Player) {
                $entity->__collision();
                $occupant->__collision();
            }
        }
    }

    private function buildActionDTOFromBullet(Bullet $bullet, array $from): ActionDTO
    {
        $entity = new EntityDTO(
            'bullet',
            EntityType::Bullet->value,
            null
        );
        return new ActionDTO(
            $entity,
            $from,
            $bullet->getCoordinate(),
            $bullet->isDestroyed()
        );
    }

    private function checkCollisionWithCover(Tile $tile): bool
    {
        foreach ($tile->getOccupants() as $occupant) {
            if ($occupant instanceof Cover) {
                return true;
            }
        }
        return false;
    }



    private function movePlayer(Action $action): void
    {
        $player = $action->getPlayer();
        $tile = $this->grid[$player->getX()][$player->getY()];
        $nextTile = $this->grid[$player->getEndX()][$player->getEndY()];
        $player->acceptMove();
        $tile->clearOccupant([$player]);
        $nextTile->addOccupant($player);
    }

    private function buildActionDTOFromPlayer(Player $player, int $playerNum, array $from): ActionDTO
    {

        $entity = new EntityDTO(
            $player->getName(),
            EntityType::Player->value,
            $playerNum
        );
        return new ActionDTO(
            $entity,
            $from,
            $player->getCoordinate(),
            $player->isDestroyed(),
        );
    }

    public function getGrid(): array
    {
        return $this->grid;
    }
}