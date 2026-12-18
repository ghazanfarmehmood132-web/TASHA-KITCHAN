
function viw(productId) { 
    window.location.href = 'card_detail.html?id=' + productId; 
}

// Authentication Functions
function myFunction() { 
    const loginCard = document.getElementById('login-card'); 
    const registerCard = document.querySelector('.register-card'); 
    if (loginCard) loginCard.style.display = 'none'; 
    if (registerCard) registerCard.style.display = 'block'; 
}

function myFunctiont() { 
    const loginCard = document.getElementById('login-card'); 
    const registerCard = document.querySelector('.register-card'); 
    if (registerCard) registerCard.style.display = 'none'; 
    if (loginCard) loginCard.style.display = 'block'; 
}

function moveby() { 
    alert('Registration successful! Redirecting to home page...'); 
    window.location.href = 'categories.html'; 
}



