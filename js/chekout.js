let currentUser = null;

document.addEventListener("DOMContentLoaded", function() {
    fetchCurrentUser();
    loadCheckoutItems();
    updateCheckoutSummary();
    initCheckoutForm();
});

function fetchCurrentUser() {
    fetch('php/get_user.php')
        .then(res => res.json())
        .then(data => {
            if (data.logged_in) {
                currentUser = data;
            } else {
                alert("Please login to proceed with checkout");
                window.location.href = "login.html";
            }
        });
}

// In initCheckoutForm
const orderData = {
    user_id: currentUser.user_id, // use logged-in user
    total_amount: totalAmount,
    shipping_address: shippingData,
    items: cart
};
