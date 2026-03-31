function calculateCost() {
    const weight = parseFloat(document.getElementById('weight').value);
    const distance = parseFloat(document.getElementById('distance').value);

    if (isNaN(weight) || isNaN(distance)) {
        alert("Please enter valid numbers for weight and distance.");
        return;
    }

    // Basic calculation formula
    const basePrice = 50;
    const weightPrice = weight * 10;
    const distancePrice = distance * 2;
    const totalCost = basePrice + weightPrice + distancePrice;

    document.getElementById('cost-result').textContent = `Estimated Cost: $${totalCost.toFixed(2)}`;
}

// Basic form validation for registration
document.addEventListener('DOMContentLoaded', function() {
    const regForm = document.getElementById('register-form');
    if (regForm) {
        regForm.addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                alert("Please enter a valid email address.");
            }
        });
    }
});
