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

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) != count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i<count($p1Actions); $i++){
            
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

    public function processAction(Action $action): ?ActionDTO{
        switch ($action->getCommandName()){
            case "wait":
                return $this->wait($action);
            default:
                return null;        
        }
    }
}
