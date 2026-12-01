<!DOCTYPE html>
<html lang="en">

<?php
use App\Model\Entity\Player;
use App\Model\Entity\Cover;
use App\Model\Tile;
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
            <?php $players = []; ?>
            <table class="game-grid" id="gameTable">

                <thead>
                    <tr>
                        <th></th>
                        <?php for ($x = 1; $x <= count($grid[0]); $x++): ?>
                            <th>
                                <?= $x ?>
                            </th>
                        <?php endfor; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($grid as $y => $row): ?>
                        <tr>
                            <th>
                                <?= chr(65 + $y) ?>
                            </th>
                            <?php foreach ($row as $tile): ?>
                                <td class="tile">
                                    <?php if (($tile->getOccupants()[0] ?? null) instanceof Player): {
                                        $players[] = [
                                            'x' => $tile->getOccupants()[0]->getX(),
                                            'y' => $tile->getOccupants()[0]->getY()
                                        ];
                                    } ?>
                                        @
                                    <?php elseif (($tile->getOccupants()[0] ?? null) instanceof Cover): ?>
                                        #
                                    <?php else: ?>
                                        ~
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="output_container">
            <div class="output" id="output"></div>
        </div>
        <div id="CommandInput" class="input_container">
            <textarea class="input" name="command" id="command" placeholder="Enter command"></textarea>
            <button id="submit">Submit</button>
        </div>
    </div>
</body>

<script>
    const players = <?= json_encode($players) ?>;
</script>
<script src="/js/script.js"></script>

</html>