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