function startSimulation() {
    commandInput.disabled = true;
    button.disabled = true;
    finalPositions.players = {};
    finalPositions.bullets = {};

    const message = addMessage('Simulating[          ]', INFO);

    let count = 0;
    const maxDots = 10;

    simulationInterval = setInterval(() => {
        count = (count + 1) % (maxDots + 1);

        message.textContent =
            `Simulating[${'.'.repeat(count)}${' '.repeat(maxDots - count)}]`;

    }, 200);

    return message;
}

function stopSimulation(message) {
    clearInterval(simulationInterval);
    renderFinalPositions();
    message.remove();

    commandInput.disabled = false;
    button.disabled = false;

    commandInput.focus();
}