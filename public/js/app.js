// Confirmation avant suppression (utilisée par les formulaires des vues)
function confirmDelete() {
    return confirm('Voulez-vous vraiment supprimer cet enregistrement ?');
}

// Recherche : ajoutée sur les pages de liste (patients, medecins, etc.)
const page = window.location.pathname.replace(/\/$/, '').split('/').pop();
const listes = ['patients', 'medecins', 'analyses', 'demandes', 'prelevements', 'resultats', 'factures'];
const tableau = document.querySelector('.contenu table');

if (listes.includes(page) && tableau) {
    const champ = document.createElement('input');
    champ.type = 'search';
    champ.className = 'form-control recherche';
    champ.placeholder = 'Rechercher dans la liste';
    champ.setAttribute('aria-label', champ.placeholder);
    (tableau.closest('.card') || tableau.parentElement).before(champ);

    champ.addEventListener('input', () => {
        const texte = champ.value.toLowerCase();
        tableau.querySelectorAll('tbody tr').forEach((ligne) => {
            ligne.hidden = !ligne.textContent.toLowerCase().includes(texte);
        });
    });
}
