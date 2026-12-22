// SPDX-License-Identifier: AGPL-3.0-or-later
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('btnEtendue').addEventListener('click', function () {
        document.getElementById('modeExtended').disabled = false;
        document.getElementById('searchForm').submit();
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        // Gérer les changements de filtre
        filterForm.addEventListener('change', function (e) {
            e.preventDefault();
            submitFilterForm(filterForm);
        });
        
        // Gérer la soumission manuelle (bouton "Appliquer")
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitFilterForm(filterForm);
        });
    }
    
    function submitFilterForm(form) {
        const formData = new FormData(form);
        const tempForm = document.createElement('form');
        tempForm.method = 'get';
        tempForm.action = form.action;
        tempForm.style.display = 'none';
        
        // Ajouter uniquement les champs avec des valeurs non vides
        for (const [key, value] of formData.entries()) {
            if (value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                tempForm.appendChild(input);
            }
        }
        
        // Soumettre le formulaire temporaire
        document.body.appendChild(tempForm);
        tempForm.submit();
        document.body.removeChild(tempForm);
    }
});

export {};