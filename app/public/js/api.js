async function sendCommandsToServer(commands) {
    const simulationMessage = startSimulation();
    let data;
    try {
        const response = await fetch('/api/commands', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                commands: commands
            })
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message);
        }
        commands.length = 0;
        await renderResult(data);
    } catch (error) {
        console.error('Error sending commands:', error);
    }
    finally {
        stopSimulation(simulationMessage, data);
    }
}


async function restartGame() {
    try {
        const response = await fetch('/api/new', { method: 'GET' });
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || `HTTP ${response.status}`);
        }

        renderBoard(data.cells);

        allCommands.length = 0;
        commandEntered = 0;
        activePlayer = PLAYER1;
        isGameOn = true;

        clearMessages();
        addMessage("New game. Player 1's turn", INFO);
    } catch (error) {
        console.error('Error starting new game:', error);
        addMessage('Could not start a new game', ERROR);
    }
}