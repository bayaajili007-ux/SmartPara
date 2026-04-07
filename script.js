// Initialise les icônes Lucide
lucide.createIcons();

function attemptLogin() {
    const user = document.getElementById('username').value;
    const pass = document.getElementById('password').value;
    const errorMsg = document.getElementById('login-error');

    let formData = new FormData();
    formData.append('user', user);
    formData.append('pass', pass);

    // Appel à l'API PHP
    fetch('api/auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            window.location.reload(); // Actualise pour charger le dashboard
        } else {
            errorMsg.style.display = 'block';
        }
    });
}

function switchTab(tabId, element) {
    // Gère l'apparence du menu
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    element.classList.add('active');

    // Change le titre et le contenu (simulation)
    const titles = { crm: 'Gestion Clients', ventes: 'Flux des Ventes', stock: 'Inventaire' };
    document.getElementById('page-title').innerText = titles[tabId];
    
    // Ici vous pourriez faire un fetch() pour charger les données réelles
    document.getElementById('content-dynamic').innerHTML = `<p>Chargement des données pour ${titles[tabId]}...</p>`;
}