// const table = document.getElementById('gameTable');

// const player1 = players.find(p => p.playerNum === 1);
// const player2 = players.find(p => p.playerNum === 2);

// let p1 = table.rows[player1.y + 1].cells[player1.x + 1];
// let p2 = table.rows[player2.y + 1].cells[player2.x + 1];

// let historyIndex = -1;
// let events = [];
// let simulationInterval;

// const commandHistory = [];
// const allCommands = [];
// const MAX_HISTORY = 10;
// const PLAYER1 = 'player 1';
// const PLAYER2 = 'player 2';
// const P1COLOR = 'red';
// const P2COLOR = 'green';

// const ERROR = "error";
// const INFO = "info";
// const SUCCESS = "success";
// const COMMANDS_LIMMIT = 5;
// const destroyedArray = [];

// const gameCommands = [
//     'up',
//     'down',
//     'left',
//     'right',
//     'wait',
//     'shoot'
// ];

// p1.style.color = P1COLOR;
// p2.style.color = P2COLOR;

// const commandLabel = document.getElementById('commandLabel');
// const commandInput = document.getElementById('command');
// const output_container = document.getElementById('output')
// const button = document.getElementById('submit');
// let activePlayer = PLAYER1;

// let commandEntered = 0;
// let isGameOn = false

// document.addEventListener('DOMContentLoaded', () => {
//     console.log('Game status:', gameStatus);
//     if (gameStatus == 'inProgress') {
//         isGameOn = true;
//     }
//     console.log(isGameOn);
// });

// const finalPositions = {
//     players: {},
//     bullets: {}
// };


// button.addEventListener('click', () => {
//     addCommand();
// });

// commandInput.addEventListener('keydown', (event) => {
//     if (event.key === 'Enter') {
//         event.preventDefault();
//         addCommand();
//     }
// });

// commandInput.addEventListener('keydown', navigateCommandHistory);

// function addCommand() {
//     const command = commandInput.value.trim();

//     if (command === '') {
//         addMessage('Please enter a command before submitting.', ERROR);
//         return;
//     }

//     commandInput.value = '';
//     const parsedCommand = validateCommand(command);

//     if (!parsedCommand) {
//         return;
//     }
//     updateCommandHistory(command);
//     let json;
//     if (gameCommands.includes(parsedCommand.commandName)) {
//         if (isGameOn) {
//             json = executeGameCommand(parsedCommand.commandName, parsedCommand.args);
//         } else {
//             addMessage("Game is over", ERROR);
//         }
//     } else {
//         executeMenuCommand(parsedCommand.commandName, parsedCommand.args);
//     }
//     if (!json) {
//         return;
//     }
//     commandEntered++;
//     allCommands.push(json);
//     addMessage("Command accepted.", SUCCESS);
//     addMessage(`Commands left ${COMMANDS_LIMMIT - commandEntered}`, INFO);
//     if (commandEntered === COMMANDS_LIMMIT) {
//         commandEntered = 0;
//         if (activePlayer === PLAYER1) {
//             activePlayer = PLAYER2;
//             addMessage("Player 2's turn", INFO);
//         } else {
//             activePlayer = PLAYER1;
//             addMessage("Player 1's turn", INFO);
//             sendCommandsToServer(allCommands);
//         }
//     }
// }

// function validateCommand(command) {
//     const parts = command.trim().toLowerCase().split(/\s+/);

//     const commandName = parts[0];
//     const args = parts.slice(1);

//     return { commandName, args };
// }
// function executeGameCommand(commandName, args) {
//     switch (commandName) {
//         case 'up':
//         case 'down':
//         case 'left':
//         case 'right': {
//             const directions = {
//                 up: 'u',
//                 down: 'd',
//                 left: 'l',
//                 right: 'r'
//             };

//             if (args.length !== 0) {
//                 addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
//                 return;
//             }

//             return createJSON('move', [directions[commandName]]);
//         }

//         case 'shoot': {
//             let x;
//             let y;

//             const coordinate = args.join('');

//             const match = coordinate.match(/^([a-zA-Z])(\d+)$|^(\d+)([a-zA-Z])$/);

//             if (!match) {
//                 addMessage('Invalid shoot coordinates. Example: shoot A1', ERROR);
//                 return;
//             }

//             const letter = match[1] || match[4];
//             const number = match[2] || match[3];

//             y = letter.toUpperCase().charCodeAt(0) - 65;
//             x = parseInt(number, 10) - 1;

//             if (x === undefined || y === undefined) {
//                 addMessage('X or Y undefined', ERROR);
//                 return;
//             }

//             if (x < 0 || x >= table.rows.length - 1 || y < 0 || y >= table.rows[0].cells.length - 1) {
//                 addMessage('Shoot coordinates out of bounds:', ERROR);
//                 return;
//             }

//             return createJSON(commandName, [x, y]);
//         }

//         case 'wait': {
//             if (args.length !== 0) {
//                 addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
//                 return;
//             }

//             return createJSON(commandName, []);
//         }

//         default:
//             addMessage(`Unknown command: ${commandName}`, ERROR);
//     }
// }

// function executeMenuCommand(commandName, args) {
//     switch (commandName) {
//         case 'help': {
//             if (args.length !== 0) {
//                 addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
//                 return;
//             }

//             addMessage('Available commands:', INFO);
//             addMessage('up - Move up', INFO);
//             addMessage('down - Move down', INFO);
//             addMessage('left - Move left', INFO);
//             addMessage('right - Move right', INFO);
//             addMessage('shoot A1 - Shoot at the specified coordinates', INFO);
//             addMessage('wait - Wait for the next turn', INFO);
//             addMessage('help - Show this help message', INFO);

//             break;
//         }
//         case 'clear':{
//             clearMessages();
//             break;
//         }
//         default:
//             addMessage(`Unknown command: ${commandName}`, ERROR);
//     }
// }

// function createJSON(commandName, args) {
//     const json = {
//         player: activePlayer,
//         commandName: commandName,
//         direction: args.length === 1 ? args[0] : null,
//         target: args.length === 2 ? { x: args[0], y: args[1] } : null
//     };
//     return json;
// }

// function updateCommandHistory(command) {
//     const index = commandHistory.indexOf(command);

//     if (index !== -1) {
//         commandHistory.splice(index, 1);
//     }

//     commandHistory.push(command);

//     if (commandHistory.length > MAX_HISTORY) {
//         commandHistory.shift();
//     }

//     historyIndex = -1;
// }

// function navigateCommandHistory(event) {
//     if (event.key === 'ArrowUp') {
//         event.preventDefault();

//         if (commandHistory.length === 0) return;

//         if (historyIndex === -1) {
//             historyIndex = commandHistory.length - 1;
//         } else if (historyIndex > 0) {
//             historyIndex--;
//         }

//         commandInput.value = commandHistory[historyIndex];
//     }

//     if (event.key === 'ArrowDown') {
//         event.preventDefault();

//         if (historyIndex === -1) return;

//         if (historyIndex < commandHistory.length - 1) {
//             historyIndex++;
//             commandInput.value = commandHistory[historyIndex];
//         } else {
//             historyIndex = -1;
//             commandInput.value = '';
//         }
//     }
// }

// async function sendCommandsToServer(commands) {
//     const simulationMessage = startSimulation();
//     try {
//         const response = await fetch('/api/commands', {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json'
//             },
//             body: JSON.stringify({
//                 commands: commands
//             })
//         });
//         const text = await response.text();

//         console.log("Actual output:", text);

//         let data;

//         try {
//             data = JSON.parse(text);
//         } catch (error) {
//             console.error("Invalid JSON response from server:", text);
//             return;
//         }

//         if (!response.ok) {
//             throw new Error(data.message);
//         }
//         commands.length = 0;
//         await renderResult(data);
//     } catch (error) {
//         console.error('Error sending commands:', error);
//     }
//     finally {
//         stopSimulation(simulationMessage);
//     }
// }

// async function renderResult(data) {
//     events = data.actions.flat();



//     for (let i = 0; i < events.length; i++) {
//         const e = events[i];
//         const nextEvent = events[i + 1];
//         const type = e.target.type;


//         if (type == 'player') {
//             renderPlayers(e);
//         }
//         if (type == 'bullet') {
//             renderBullets(e);
//         }
//         await sleep(500);


//         if (data.winner) {
//             console.log(data.winner);
//             isGameOn = false;
//         }

//         if (data.tie) {
//             isGameOn = false;
//             console.log("Draw!");
//         }
//     }
//     removeDestroyed();
// }
// function renderPlayers(e) {
//     const playerNum = e.target.playerNum;
//     const from = e.from;
//     const to = e.to;
//     const destroyed = e.destroyed;

//     clearTile(from[0], from[1]);

//     if (!destroyed) {
//         movePlayer(to[0], to[1], playerNum);

//         finalPositions.players[playerNum] = {
//             x: to[0],
//             y: to[1]
//         };
//     } else {
//         delete finalPositions.players[playerNum];
//     }
// }

// function renderBullets(e) {
//     const from = e.from;
//     const to = e.to;
//     const destroyed = e.destroyed;

//     clearTile(from[0], from[1]);

//     if (!destroyed) {
//         moveBullet(to[0], to[1]);

//         finalPositions.bullets[e.target.id] = {
//             x: to[0],
//             y: to[1]
//         };
//     } else {
//         delete finalPositions.bullets[e.target.id];
//     }
// }

// function renderFinalPositions() {
//     for (let y = 0; y < table.rows.length - 1; y++) {
//         for (let x = 0; x < table.rows[0].cells.length - 1; x++) {

//             const cell = table.rows[y + 1].cells[x + 1];

//             if (cell.classList.contains('cover')) {
//                 continue;
//             }

//             clearTile(x, y);
//         }
//     }

//     for (const [num, pos] of Object.entries(finalPositions.players)) {
//         movePlayer(pos.x, pos.y, Number(num));
//     }

//     for (const bullet of Object.values(finalPositions.bullets)) {
//         moveBullet(bullet.x, bullet.y);
//     }
// }

// function moveBullet(x, y) {
//     const cell = table.rows[y + 1].cells[x + 1];

//     cell.textContent = '+';
//     cell.style.color = 'yellow';
// }
// function sleep(ms) {
//     return new Promise(resolve => setTimeout(resolve, ms));
// }

// function clearTile(x, y) {
//     const cell = table.rows[y + 1].cells[x + 1];

//     cell.textContent = '~';
//     cell.style.color = 'white';
// }

// function movePlayer(x, y, num) {
//     const cell = table.rows[y + 1].cells[x + 1];

//     cell.textContent = '@';
//     cell.style.color = num === 1 ? P1COLOR : P2COLOR;
// }

// function removeDestroyed() {
//     for (const [x, y] of destroyedArray) {
//         clearTile(x, y);
//     }

//     destroyedArray.length = 0;
// }

// function addMessage(message, type) {
//     const line = document.createElement('div');

//     line.classList.add('output-message', `output-${type}`);
//     line.textContent = `[${type.toUpperCase()}] ${message}`;

//     output.appendChild(line);

//     output.scrollTop = output.scrollHeight;

//     return line;
// }

// function clearMessages(){
//     output.replaceChildren();
// }

// function startSimulation() {
//     commandInput.disabled = true;
//     button.disabled = true;
//     finalPositions.players = {};
//     finalPositions.bullets = {};

//     const message = addMessage('Simulating[          ]', INFO);

//     let count = 0;
//     const maxDots = 10;

//     simulationInterval = setInterval(() => {
//         count = (count + 1) % (maxDots + 1);

//         message.textContent =
//             `Simulating[${'.'.repeat(count)}${' '.repeat(maxDots - count)}]`;

//     }, 200);

//     return message;
// }

// function stopSimulation(message) {
//     clearInterval(simulationInterval);
//     renderFinalPositions();
//     message.remove();

//     commandInput.disabled = false;
//     button.disabled = false;

//     commandInput.focus();
// }