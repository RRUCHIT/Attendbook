function showMessage(message, type = 'info', duration = 3000) {
    const messageContainer = document.getElementById('message-container');
    if (!messageContainer) {
        console.error('Message container not found');
        return;
    }

    const messagePopup = document.createElement('div');
    messagePopup.classList.add('message-popup', type);
    messagePopup.textContent = message;

    messageContainer.appendChild(messagePopup);

    // Trigger reflow to enable transition
    void messagePopup.offsetWidth;

    messagePopup.classList.add('show');

    setTimeout(() => {
        messagePopup.classList.remove('show');
        messagePopup.addEventListener('transitionend', () => {
            messagePopup.remove();
        }, { once: true });
    }, duration);
}
