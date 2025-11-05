document.getElementById('pay_method').addEventListener('change', function() {
    var cardInfo = document.getElementById('card_info');
    var mbwayInfo = document.getElementById('mbway_info');
    var paypalInfo = document.getElementById('paypal_info');

    cardInfo.classList.add('hidden');
    mbwayInfo.classList.add('hidden');
    paypalInfo.classList.add('hidden');

    switch (this.value) {
        case 'Card':
            cardInfo.classList.remove('hidden');
            break;
        case 'MBWay':
            mbwayInfo.classList.remove('hidden');
            break;
        case 'PayPal':
            paypalInfo.classList.remove('hidden');
            break;
    }
});