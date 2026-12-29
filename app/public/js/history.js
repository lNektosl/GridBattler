const commandHistory = [];

function updateCommandHistory(command) {
    const index = commandHistory.indexOf(command);
 
    if (index !== -1) {
        commandHistory.splice(index, 1);
    }
 
    commandHistory.push(command);
 
    if (commandHistory.length > MAX_HISTORY) {
        commandHistory.shift();
    }
 
    historyIndex = -1;
}
 
function navigateCommandHistory(event) {
    if (event.key === 'ArrowUp') {
        event.preventDefault();
 
        if (commandHistory.length === 0) return;
 
        if (historyIndex === -1) {
            historyIndex = commandHistory.length - 1;
        } else if (historyIndex > 0) {
            historyIndex--;
        }
 
        commandInput.value = commandHistory[historyIndex];
    }
 
    if (event.key === 'ArrowDown') {
        event.preventDefault();
 
        if (historyIndex === -1) return;
 
        if (historyIndex < commandHistory.length - 1) {
            historyIndex++;
            commandInput.value = commandHistory[historyIndex];
        } else {
            historyIndex = -1;
            commandInput.value = '';
        }
    }
}
 