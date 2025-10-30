function control_campaign1() {
    const titre = document.getElementById('titre').value.trim();
    const amount = document.getElementById('amount').value.trim();
    const delai = document.getElementById('delai').value.trim();

    const titreField = document.getElementById('titre');
    const amountField = document.getElementById('amount');
    const delaiField = document.getElementById('delai');

    // Validation du titre : non vide
    if (titre.length === 0) {
        titreField.setAttribute("placeholder", "Erreur: Veuillez entrer un titre.");
        titreField.style.borderColor = "red"; // Bordure rouge
        return false;
    }

    // Validation du montant
    if (amount === "" || isNaN(amount) || Number(amount) <= 0) {
        amountField.setAttribute("placeholder", "Erreur: Veuillez entrer un montant valide.");
        amountField.style.borderColor = "red"; // Bordure rouge
        return false;
    }

    // Validation de la durée
    if (delai === "" || isNaN(delai) || Number(delai) <= 0) {
        delaiField.setAttribute("placeholder", "Erreur: Veuillez entrer une durée valide.");
        delaiField.style.borderColor = "red"; // Bordure rouge
        return false;
    }

    // Si tout est valide, soumettre le formulaire
    return true;
}


function control_campaign2() {
    const description = document.getElementById('Description').value.trim();
    const descriptionField = document.getElementById('Description'); // Récupérer le champ de texte

    // Si la description est trop courte, afficher le message d'erreur dans le placeholder
    if (description.length < 15) {
        descriptionField.setAttribute("placeholder", "Erreur: La description doit avoir au moins 15 caractères.");
        descriptionField.style.borderColor = "red"; 
        return false;
    }

    // Si la description est correcte, réinitialiser le placeholder
    descriptionField.setAttribute("placeholder", "Describe your campaign");
    descriptionField.style.borderColor = ""; 
    return true;
}