const table = document.getElementById('gameTable');
 
const player1 = players.find(p => p.playerNum === 1);
const player2 = players.find(p => p.playerNum === 2);
 
let p1 = table.rows[player1.y + 1].cells[player1.x + 1];
let p2 = table.rows[player2.y + 1].cells[player2.x + 1];
 
let historyIndex = -1;
let events = [];
let simulationInterval;
 
const commandHistory = [];
const allCommands = [];
const destroyedArray = [];
 
p1.style.color = P1COLOR;
p2.style.color = P2COLOR;
 
const commandLabel = document.getElementById('commandLabel');
const commandInput = document.getElementById('command');
const output_container = document.getElementById('output')
const button = document.getElementById('submit');
let activePlayer = PLAYER1;
 
let commandEntered = 0;
let isGameOn = false
 
const finalPositions = {
    players: {},
    bullets: {}
};
 