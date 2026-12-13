// DigiDocs — main.js

// Sélection de type de document
document.querySelectorAll('.doc-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.doc-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        const input = document.getElementById('type_document_id');
        if (input) input.value = card.dataset.id;
        // Afficher les pièces requises
        const pieces = card.dataset.pieces ? JSON.parse(card.dataset.pieces) : [];
        const piecesDiv = document.getElementById('pieces-requises');
        if (piecesDiv && pieces.length) {
            piecesDiv.innerHTML = '<h4 style="margin-bottom:.8rem;color:var(--navy)">Pièces à fournir :</h4><ul style="padding-left:1.2rem">' +
                pieces.map(p => `<li style="margin-bottom:.4rem;color:var(--gray-700);font-size:.9rem">${p}</li>`).join('') + '</ul>';
            piecesDiv.style.display = 'block';
        }
    });
});

// Auto-hide alerts
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transition = '.5s';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
});

// Confirm dangerous actions
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
});
