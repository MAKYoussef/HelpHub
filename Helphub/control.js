function alpha(ch) {
    test=true; 
    ch=ch.toUpperCase();
    for (let i = 0; i < ch.length; i++) {
        if (ch.charAt(i)<"A" || ch.charAt(i)>"Z") {
            test=false;
        }  
    }
    return test;
}

function chiffre(ch) {
    test=true;
    for (let i = 0; i < ch.length; i++) {
        if (ch.charAt(i)<"0" || ch.charAt(i)>"9") {
            test=false;
        }
        
    }
    return test;
}

function valideEmail(ch) {
    test=true;
    p1=ch.indexOf("@");
    p2=ch.indexOf(".");
    if (p1 == -1 || p2 == -1 || p1>p2) {
        test=false;
    }
    return test;
}

function alpha_numerique(ch) {
    ch = ch.toUpperCase();
    for (let i = 0; i < ch.length; i++) {
        let c = ch.charAt(i);
        if (!(c >= "A" && c <= "Z") && !(c >= "0" && c <= "9")) {
            return false;
        }
    }
    return true;
}



function showError(id, message) {
    const input = document.getElementById(id);
    const errorSpan = document.getElementById("error-" + id);
    if (errorSpan) errorSpan.textContent = message;
    input.style.borderColor = "red";
}


function clearErrors() {
    const ids = [
        "nom", "prenom", "cin", "mail", "nom_association",
        "adress_association", "matricule_fiscal", "pseudo", "mdp"
    ];
    ids.forEach(id => {
        const input = document.getElementById(id);
        const errorSpan = document.getElementById("error-" + id);
        if (errorSpan) errorSpan.textContent = "";
        input.style.borderColor = "";
    });
}




function control_donateur_sign_in() {
    var nom=document.getElementById('nom').value;
    var prenom=document.getElementById('prenom').value;
    var cin=document.getElementById('cin').value;
    var mail=document.getElementById('mail').value;
    var pseudo=document.getElementById('pseudo').value;
    var mdp=document.getElementById('mdp').value;

    if (!alpha(nom)) {
        document.getElementById('nom').setAttribute("placeholder", "Erreur: Nom invalide");
        document.getElementById('nom').style.borderColor = "red";
        return false;
    }

    if (!alpha(prenom)) {
        document.getElementById('prenom').setAttribute("placeholder", "Erreur: Prénom invalide");
        document.getElementById('prenom').style.borderColor = "red";
        return false;
    }

    if (!chiffre(cin)) {
        alert("verifier votre cin");
        return false;
    }

    if (!valideEmail(mail)) {
        document.getElementById('cin').setAttribute("placeholder", "Erreur: CIN invalide");
        document.getElementById('cin').style.borderColor = "red";
        return false;
    }

    if (!alpha(pseudo)) {
        document.getElementById('pseudo').setAttribute("placeholder", "Erreur: Pseudo invalide");
        document.getElementById('pseudo').style.borderColor = "red";
        return false;
    }

    if (mdp.length < 6) {
        document.getElementById('mdp').setAttribute("placeholder", "Erreur: Le mot de passe doit contenir au moins 6 caractères");
        document.getElementById('mdp').style.borderColor = "red";
        return false;
    }    

    return true;
    
}


function control_responsable_sign_in() {
    clearErrors();

    const nom = document.getElementById('nom').value.trim();
    const prenom = document.getElementById('prenom').value.trim();
    const cin = document.getElementById('cin').value.trim();
    const mail = document.getElementById('mail').value.trim();
    const nom_association = document.getElementById('nom_association').value.trim();
    const adress_association = document.getElementById('adress_association').value.trim();
    const matricule_fiscal = document.getElementById('matricule_fiscal').value.trim();
    const pseudo = document.getElementById('pseudo').value.trim();
    const mdp = document.getElementById('mdp').value;

    if (!alpha(nom)) {
        showError('nom', 'Erreur : Nom invalide');
        return false;
    }

    if (!alpha(prenom)) {
        showError('prenom', 'Erreur : Prénom invalide');
        return false;
    }

    if (!chiffre(cin)) {
        showError('cin', 'Erreur : CIN invalide');
        return false;
    }

    if (!valideMail(mail)) {
        showError('mail', 'Erreur : Email invalide');
        return false;
    }

    if (!alpha(nom_association)) {
        showError('nom_association', "Erreur : Nom d'association invalide");
        return false;
    }

    if (!alpha(adress_association)) {
        showError('adress_association', "Erreur : Adresse invalide");
        return false;
    }

    if (!alpha_numerique(matricule_fiscal)) {
        showError('matricule_fiscal', "Erreur : Matricule fiscal invalide");
        return false;
    }

    if (!alpha_numerique(pseudo)) {
        showError('pseudo', "Erreur : Pseudo invalide");
        return false;
    }

    if (mdp.length < 6) {
        showError('mdp', "Erreur : Le mot de passe doit contenir au moins 6 caractères");
        return false;
    }

    return true; 
}


function control_donateur_log_in() {
    var pseudo=document.getElementById('pseudo').value;
    var mdp=document.getElementById('mdp').value;

    if (pseudo == "") {
        document.getElementById('pseudo').setAttribute("placeholder", "Pseudo invalide");
        document.getElementById('pseudo').style.color = "red";
        return false;
    }

    if (mdp.length < 6) {
        document.getElementById('mdp').setAttribute("placeholder", "Le mot de passe doit contenir au moins 6 caractères");
        document.getElementById('mdp').style.color = "red";
        return false;
    }

    return true;
    
}



function control_responsable_log_in() {
    var pseudo=document.getElementById('pseudo').value;
    var mdp=document.getElementById('mdp').value;

    if (pseudo == "") {
        document.getElementById('pseudo').setAttribute("placeholder", "Pseudo invalide");
        document.getElementById('pseudo').style.color = "red";
        return false;
    }

    if (mdp.length < 6) {
        document.getElementById('mdp').setAttribute("placeholder", "Le mot de passe doit contenir au moins 6 caractères");
        document.getElementById('mdp').style.color = "red";
        return false;
    }
    return true;
    
}


document.getElementById("file-upload").addEventListener("change", function () {
    const fileName = this.files[0]?.name || "📁 Choose a file";
    document.getElementById("file-label").textContent = "📁 " + fileName;
});


