<!DOCTYPE html>
<html lang="en">

<?php

use App\Model\Entity\Player;
use App\Model\Entity\Cover;
use App\Model\Entity\Bullet;
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/terminal.css">
</head>

<body>
    <div class="container-fluid content">
        <div class="topSection_container">
            <?php
            $players = [];
            $covers = [];
            ?>

            <table class="game-grid" id="gameTable">

                <thead>
                    <tr>
                        <th></th>

                        <?php for ($x = 1; $x <= count($grid); $x++): ?>
                            <th>
                                <?= $x ?>
                            </th>
                        <?php endfor; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php for ($y = 0; $y < count($grid[0]); $y++): ?>
                        <tr>
                            <th>
                                <?= chr(65 + $y) ?>
                            </th>

                            <?php for ($x = 0; $x < count($grid); $x++): ?>
                                <?php $tile = $grid[$x][$y]; ?>
                                <?php
                                $occupant = $tile->getOccupants()[0] ?? null;
                                ?>

                                <td class="tile <?= $occupant instanceof Cover ? 'cover' : '' ?>"
                                    <?= $occupant instanceof Bullet ? 'style="color: yellow;"' : '' ?>>

                                    <?php if ($occupant instanceof Player): ?>
                                        <?php
                                        $player = $occupant;

                                        $players[] = [
                                            'x' => $player->getX(),
                                            'y' => $player->getY(),
                                            'playerNum' => $player->getPlayerNum()
                                        ];
                                        ?>
                                        @

                                    <?php elseif ($occupant instanceof Cover): ?>
                                        #

                                    <?php elseif ($occupant instanceof Bullet): ?>
                                        +

                                    <?php else: ?>
                                        ~
                                    <?php endif; ?>

                                </td>

                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>

            </table>
        </div>

        <div class="output_container">
            <div class="output" id="output"></div>
        </div>

        <div id="CommandInput" class="input_container">
            <input
                class="input"
                name="command"
                id="command"
                placeholder="Enter command">

            <button id="submit">Submit</button>
        </div>
    </div>
</body>

<script>
    const players = <?= json_encode($players) ?>;
    const covers = <?= json_encode($covers) ?>;
    let gameStatus = <?= json_encode($gameStatus)?>
</script>

<script src="/js/config.js"></script>
<script src="/js/state.js"></script>
<script src="/js/messages.js"></script>
<script src="/js/history.js"></script>
<script src="/js/board.js"></script>
<script src="/js/render.js"></script>
<script src="/js/simulation.js"></script>
<script src="/js/api.js"></script>
<script src="/js/commands.js"></script>
<script src="/js/main.js"></script>

</html>