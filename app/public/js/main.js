
document.addEventListener('DOMContentLoaded', () => {
    console.log('Game status:', gameStatus);
    if (gameStatus == 'inProgress') {
        isGameOn = true;
    }
    console.log(isGameOn);
});

button.addEventListener('click', () => {
    addCommand();
});

commandInput.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        addCommand();
    }
});

commandInput.addEventListener('keydown', navigateCommandHistory);