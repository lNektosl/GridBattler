function addCommand() {
    const command = commandInput.value.trim();

    if (command === '') {
        addMessage('Please enter a command before submitting.', ERROR);
        return;
    }

    commandInput.value = '';
    const parsedCommand = validateCommand(command);

    if (!parsedCommand) {
        return;
    }
    updateCommandHistory(command);
    let json;
    if (gameCommands.includes(parsedCommand.commandName)) {
        if (isGameOn) {
            json = executeGameCommand(parsedCommand.commandName, parsedCommand.args);
        } else {
            addMessage("Game is over", ERROR);
        }
    } else {
        executeMenuCommand(parsedCommand.commandName, parsedCommand.args);
    }
    if (!json) {
        return;
    }
    commandEntered++;
    allCommands.push(json);
    addMessage("Command accepted.", SUCCESS);
    addMessage(`Commands left ${COMMANDS_LIMMIT - commandEntered}`, INFO);
    if (commandEntered === COMMANDS_LIMMIT) {
        commandEntered = 0;
        if (activePlayer === PLAYER1) {
            activePlayer = PLAYER2;
            addMessage("Player 2's turn", INFO);
        } else {
            activePlayer = PLAYER1;
            addMessage("Player 1's turn", INFO);
            sendCommandsToServer(allCommands);
        }
    }
}

function validateCommand(command) {
    const parts = command.trim().toLowerCase().split(/\s+/);

    const commandName = parts[0];
    const args = parts.slice(1);

    return { commandName, args };
}
function executeGameCommand(commandName, args) {
    switch (commandName) {
        case 'up':
        case 'down':
        case 'left':
        case 'right': {
            const directions = {
                up: 'u',
                down: 'd',
                left: 'l',
                right: 'r'
            };

            if (args.length !== 0) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }

            return createJSON('move', [directions[commandName]]);
        }

        case 'shoot': {
            let x;
            let y;

            const coordinate = args.join('');

            const match = coordinate.match(/^([a-zA-Z])(\d+)$|^(\d+)([a-zA-Z])$/);

            if (!match) {
                addMessage('Invalid shoot coordinates. Example: shoot A1', ERROR);
                return;
            }

            const letter = match[1] || match[4];
            const number = match[2] || match[3];

            y = letter.toUpperCase().charCodeAt(0) - 65;
            x = parseInt(number, 10) - 1;

            if (x === undefined || y === undefined) {
                addMessage('X or Y undefined', ERROR);
                return;
            }

            if (x < 0 || x >= table.rows.length - 1 || y < 0 || y >= table.rows[0].cells.length - 1) {
                addMessage('Shoot coordinates out of bounds:', ERROR);
                return;
            }

            return createJSON(commandName, [x, y]);
        }

        case 'wait': {
            if (args.length !== 0) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }

            return createJSON(commandName, []);
        }

        default:
            addMessage(`Unknown command: ${commandName}`, ERROR);
    }
}

function executeMenuCommand(commandName, args) {
    switch (commandName) {
        case 'help': {
            if (args.length !== 0) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }

            addMessage('Available commands:', INFO);
            addMessage('up - Move up', INFO);
            addMessage('down - Move down', INFO);
            addMessage('left - Move left', INFO);
            addMessage('right - Move right', INFO);
            addMessage('shoot A1 - Shoot at the specified coordinates', INFO);
            addMessage('wait - Wait for the next turn', INFO);
            addMessage('help - Show this help message', INFO);
            addMessage('clear - Clear the chat', INFO);
            addMessage('newgame - Starts a new game', INFO);

            break;
        }
        case 'clear':{
            clearMessages();
            break;
        }
        case 'newgame':{
            restartGame();
            break
        }
        default:
            addMessage(`Unknown command: ${commandName}`, ERROR);
    }
}

function createJSON(commandName, args) {
    const json = {
        player: activePlayer,
        commandName: commandName,
        direction: args.length === 1 ? args[0] : null,
        target: args.length === 2 ? { x: args[0], y: args[1] } : null
    };
    return json;
}