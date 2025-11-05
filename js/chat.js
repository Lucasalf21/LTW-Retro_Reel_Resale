document.addEventListener('DOMContentLoaded', function() {
    function fetchMessages() {
        const chatContainer = document.getElementById('chatContainer');
        fetch('../../fetchMessages.action.php?chat_id=${chat_id}')
    .then(response => response.text())
            .then(data => {
                chatContainer.innerHTML = data;
            });
    }

    const messageForm = document.getElementById('messageForm');
    messageForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('../../sendMessage.action.php', {
            method: 'POST',
            body: formData
        }).then(response => {
            if (response.ok) {
                document.getElementById('messageContent').value = '';
                fetchMessages();
            }
        });
    });

    setInterval(fetchMessages, 5000);
});