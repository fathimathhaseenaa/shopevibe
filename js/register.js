document.getElementById("registerForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const firstName = document.getElementById("regFirstName").value;
    const lastName = document.getElementById("regLastName").value;
    const email = document.getElementById("regEmail").value;
    const password = document.getElementById("regPassword").value;
    const confirmPassword = document.getElementById("regConfirmPassword").value;

    if (password !== confirmPassword) return alert("Passwords do not match!");

    fetch('php/auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'register', firstName, lastName, email, password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("Registration successful! Please login.");
            window.location.href = "login.html";
        } else {
            alert(data.message);
        }
    });
});
