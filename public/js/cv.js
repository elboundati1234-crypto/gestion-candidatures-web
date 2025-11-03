function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const fontSize = 10;
    doc.setFontSize(fontSize);

    const condida = JSON.parse(document.getElementById('condidaData').textContent);
    const diplomes = JSON.parse(document.getElementById('diplomesData').textContent);
    const langues = JSON.parse(document.getElementById('languesData').textContent);
    const professionnels = JSON.parse(document.getElementById('professionnelsData').textContent);
    const personalities = JSON.parse(document.getElementById('personalitiesData').textContent);
    const skills = JSON.parse(document.getElementById('skillsData').textContent);
    const tests = JSON.parse(document.getElementById('testsData').textContent);
    const extras = JSON.parse(document.getElementById('extrasData').textContent);

    
    function addSectionTitle(title, y) {
        doc.setFontSize(12);
        doc.setFont("helvetica", "bold");
        doc.text(title, 10, y);
        doc.setFontSize(fontSize);
        doc.setFont("helvetica", "normal");
        return y + 10;
    }

  
    function addTextLine(text, x, y) {
        doc.text(text, x, y);
        return y + 5;
    }

   
    let y = 20;
    doc.rect(160, 10, 30, 30); 
    doc.setFontSize(16);
    doc.setFont("helvetica", "bold");
    doc.text(`${condida.nom} ${condida.prenom}`, 10, y);
    doc.setFontSize(fontSize);
    y += 10;
    y = addTextLine(`Adresse: ${condida.adresse}`, 10, y);
    y = addTextLine(`Email: ${condida.email}    Téléphone: ${condida.tel}`, 10, y);
    y = addTextLine(`Date de Naissance: ${condida.datenaissence}`, 10, y);
    y += 10;

    
    y = addSectionTitle("Diplômes", y);
    diplomes.forEach(diplome => {
        y = addTextLine(`Titre: ${diplome.titre}`, 10, y);
        y = addTextLine(`Établissement: ${diplome.etablissement}    Ville: ${diplome.ville}`, 10, y);
        y = addTextLine(`Date de Début: ${diplome.date_debut}    Date de Fin: ${diplome.date_fin}`, 10, y);
        y = addTextLine(`Mention: ${diplome.mention}    Note: ${diplome.note}`, 10, y);
        y += 5;
    });

    
    y = addSectionTitle("Langues", y);
    langues.forEach(langue => {
        y = addTextLine(`${langue.nom} : Lire: ${langue.lire * 25}%    Écrire: ${langue.ecrire * 25}%    Parler: ${langue.parlez * 25}%`, 10, y);
        y += 5;
    });

   
    y = addSectionTitle("Expériences Professionnelles", y);
    professionnels.forEach(professionnel => {
        y = addTextLine(`Poste: ${professionnel.poste}    Entreprise: ${professionnel.entreprise}`, 10, y);
        y = addTextLine(`Ville: ${professionnel.ville}    Description: ${professionnel.description}`, 10, y);
        y = addTextLine(`Date de Début: ${professionnel.date_debut}    Date de Fin: ${professionnel.date_fin}`, 10, y);
        y = addTextLine(`Motif de Sortie: ${professionnel.motif_sortie}`, 10, y);
        y += 5;
    });

   
    y = addSectionTitle("Personnalité", y);
    personalities.forEach(personality => {
        y = addTextLine(`MBTI Type: ${personality.MBTItype}    Note: ${personality.note}`, 10, y);
        y += 5;
    });

    
    y = addSectionTitle("Compétences", y);
    skills.forEach(skill => {
        y = addTextLine(`Compétence: ${skill.skill}    Type: ${skill.type}`, 10, y);
        y = addTextLine(`Description: ${skill.description}    Niveau: ${skill.niveau}`, 10, y);
        y += 5;
    });

    
    y = addSectionTitle("Tests", y);
    tests.forEach(test => {
        y = addTextLine(`Nom du Test: ${test.test}    Type: ${test.type}`, 10, y);
        y = addTextLine(`Moyen: ${test.moyen}    Note: ${test.note}`, 10, y);
        y += 5;
    });

    
    y = addSectionTitle("Informations Supplémentaires", y);
    extras.forEach(extra => {
        y = addTextLine(`Notes: ${extra.notes}`, 10, y);
        y += 5;
    });

    doc.save(`CV_${condida.nom}_${condida.prenom}.pdf`);
}
