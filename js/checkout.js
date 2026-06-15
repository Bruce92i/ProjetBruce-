document.addEventListener('DOMContentLoaded', function () {
    const payButton = document.querySelector(".payButton");

    payButton.addEventListener("click", () => {
        const fullName = document.querySelector("input[placeholder='Bruce Muamba']").value;
        const phone = document.querySelector("input[placeholder='+243 817545807']").value;
        const address = document.querySelector("input[placeholder='Limeté 7ème rue']").value;
        const email = "burcece@gmail.com";

        const cart = [{
            id_march: choosenProduct.id,
            quantity: 1,
            pu: choosenProduct.price
        }];

        const totalAmount = cart.reduce((total, item) => total + (item.quantity * item.pu), 0)*2800;

        const orderData = {
            nom_client: fullName,
            telephone: phone,
            email: email,
            adresse: address,
            cart: cart,
            amount: totalAmount
        };

        
        fetch('http://localhost/ProjetBruce/backend/api/payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.payment_url) {
                window.location.href = data.payment_url;
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error 2:', error);
        });
    });
});