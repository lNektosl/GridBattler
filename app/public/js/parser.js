function validateCommand(command) {
    const parts = command.trim().toLowerCase().split(/\s+/);

    const commandName = parts[0];
    const args = parts.slice(1);

    return { commandName, args };
}

function readCommand() {
    const command = commandInput.value.trim();

    if (command === '') {
        addMessage('Please enter a command before submitting.', ERROR);
        return null;
    }

    commandInput.value = '';
    const parsedCommand = validateCommand(command);

    if (!parsedCommand) {
        return null;
    }
    updateCommandHistory(command);

    return parsedCommand;
}