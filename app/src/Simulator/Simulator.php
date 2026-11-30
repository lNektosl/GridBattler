<?php
declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\Action;
use App\Model\Entity\Player;

class Simulator
{
    private Bullet $bullets;
    private ?ActionDTO $p1Action;
    private ?ActionDTO $p2Action;
    private array $grid;

    public function __construct(array $grid)        
    {
        $this->grid = $grid;
    }

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) !== count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i<count($p1Actions); $i++){
            $this->p1Action = $this->processAction($p1Actions[$i]);
            $this->p2Action = $this->processAction($p2Actions[$i]);


             if ($this->p1Action === null || $this->p2Action === null) {
            continue;
        }

            if($this->p1Action->to === $this->p2Action->to){
                $this->p1Action->destroyed = true;
                $this->p2Action->destroyed = true;
                $result[] = [
                    $this->p1Action,
                    $this->p2Action
                ];
            }
        }
        return $result;
    }

    private function wait(Action $action):ActionDTO{
        $player = $action->getPlayer();
        return new ActionDTO(
            $player,
            [[$player->getX()],[$player->getY()]],
            [[$player->getX()],[$player->getY()]],
            false
        );
    }

    private function processAction(Action $action): ?ActionDTO{
        switch ($action->getCommandName()){
            case "wait":
                return $this->wait($action);
            default:
                return null;        
        }
    }

    public function getGrid():array{
        return $this->grid;
    }
}
