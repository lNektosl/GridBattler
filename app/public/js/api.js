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
        const text = await response.text();

        console.log("Actual output:", text);

        try {
            data = JSON.parse(text);
        } catch (error) {
            console.error("Invalid JSON response from server:", text);
            return;
        }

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