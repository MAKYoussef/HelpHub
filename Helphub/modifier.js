function enableEditing() {
    const infoDivs = document.querySelectorAll('#basic-info .info-grid > div');

    infoDivs.forEach(div => {
        const p = div.querySelector('p');
        if (!p) return; 

        const input = document.createElement('input');
        input.type = 'text';
        input.value = p.textContent.trim();
        input.dataset.original = p.textContent.trim();
        input.classList.add('editable-input');
        div.replaceChild(input, p);
    });

    const button = document.querySelector('.edit-btn');
    button.textContent = 'Save';
    button.removeEventListener('click', enableEditing);
    button.addEventListener('click', saveChanges);
}

function saveChanges() {
    const infoDivs = document.querySelectorAll('#basic-info .info-grid > div');
    const updatedData = {};

    infoDivs.forEach(div => {
        const label = div.querySelector('strong')?.textContent.trim();
        const input = div.querySelector('input');
        if (!input || !label) return;

        const value = input.value.trim();
        const original = input.dataset.original.trim();

        // Vérifie si le champ a été modifié
        if (value !== original) {
            switch (label) {
                case "Nom":
                    updatedData.nom = value;
                    break;
                case "Prénom":
                    updatedData.prenom = value;
                    break;
                case "Email":
                    updatedData.email = value;
                    break;
                case "Nom de l'association":
                    updatedData.nom_association = value; 
                    break;
                case "Adresse de l'association":
                    updatedData.adresse_association = value;
                    break;
            }
        }

        
        const p = document.createElement('p');
        p.textContent = value;
        div.replaceChild(p, input);
    });

    if (Object.keys(updatedData).length === 0) {
        alert("Aucune modification détectée.");
    } else {
        fetch('update_profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(updatedData)
        })
        .then(response => response.text())
        .then(data => {
            alert(data);
        })
        .catch(error => {
            alert("Erreur lors de l’envoi : " + error.message);
        });
    }

    const button = document.querySelector('.edit-btn');
    button.textContent = 'Edit Profile';
    button.removeEventListener('click', saveChanges);
    button.addEventListener('click', enableEditing);
}

document.addEventListener('DOMContentLoaded', () => {
    const editBtn = document.querySelector('.edit-btn');
    if (editBtn) {
        editBtn.addEventListener('click', enableEditing);
    }
});
