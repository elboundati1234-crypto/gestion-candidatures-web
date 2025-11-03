<!DOCTYPE html>
<html>
<head>
    <title>CV Professionnel</title>
    
    <link rel="stylesheet" href="{{ url('css/cv.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="{{ url('js/cv.js') }}"></script>
</head>
<body>
    @include('partials.menu5')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        <div class="container mt-5">
            <h2>{{ $condida->nom }} {{ $condida->prenom }}</h2>
            <button onclick="downloadPDF()" class="btn btn-primary">Télécharger en PDF</button>
            <br>
            <div class="section">
                <div class="section-title"><strong>Informations Personnelles</strong></div>
                <div class="section-content">
                    <p><strong>Nom:</strong> {{ $condida->nom }}</p>
                    <p><strong>Prénom:</strong> {{ $condida->prenom }}</p>
                    <p><strong>Date de Naissance:</strong> {{ $condida->datenaissence }}</p>
                    <p><strong>Email:</strong> {{ $condida->email }}</p>
                    <p><strong>Adresse:</strong> {{ $condida->adresse }}</p>
                    <p><strong>Téléphone:</strong> {{ $condida->tel }}</p>
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Diplômes</strong></div>
                <div class="section-content">
                    @foreach($diplomes as $diplome)
                        <p><strong>Titre:</strong> {{ $diplome->titre }}</p>
                        <p><strong>Établissement:</strong> {{ $diplome->etablissement }}</p>
                        <p><strong>Ville:</strong> {{ $diplome->ville }}</p>
                        <p><strong>Date de Début:</strong> {{ $diplome->date_debut }}</p>
                        <p><strong>Date de Fin:</strong> {{ $diplome->date_fin }}</p>
                        <p><strong>Mention:</strong> {{ $diplome->mention }}</p>
                        <p><strong>Note:</strong> {{ $diplome->note }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Langues</strong></div>
                <div class="section-content">
                    @foreach($langues as $langue)
                        <p><strong>{{ $langue->nom }} </strong></p>
                        <p><strong>Lire:</strong> {{ $langue->lire * 25 }}%</p>
                        <p><strong>Écrire:</strong> {{ $langue->ecrire * 25 }}%</p>
                        <p><strong>Parler:</strong> {{ $langue->parlez * 25 }}%</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Expériences Professionnelles</strong></div>
                <div class="section-content">
                    @foreach($professionnels as $professionnel)
                        <p><strong>Poste:</strong> {{ $professionnel->poste }}</p>
                        <p><strong>Description:</strong> {{ $professionnel->description }}</p>
                        <p><strong>Entreprise:</strong> {{ $professionnel->entreprise }}</p>
                        <p><strong>Ville:</strong> {{ $professionnel->ville }}</p>
                        <p><strong>Date de Début:</strong> {{ $professionnel->date_debut }}</p>
                        <p><strong>Date de Fin:</strong> {{ $professionnel->date_fin }}</p>
                        <p><strong>Motif de Sortie:</strong> {{ $professionnel->motif_sortie }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Personnalité</strong></div>
                <div class="section-content">
                    @foreach($personalities as $personality)
                        <p><strong>MBTI Type:</strong> {{ $personality->MBTItype }}</p>
                        <p><strong>Note:</strong> {{ $personality->note }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Compétences</strong></div>
                <div class="section-content">
                    @foreach($skills as $skill)
                        <p><strong>Compétence:</strong> {{ $skill->skill }}</p>
                        <p><strong>Description:</strong> {{ $skill->description }}</p>
                        <p><strong>Type:</strong> {{ $skill->type }}</p>
                        <p><strong>Niveau:</strong> {{ $skill->niveau }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Tests</strong></div>
                <div class="section-content">
                    @foreach($tests as $test)
                        <p><strong>Nom du Test:</strong> {{ $test->test }}</p>
                        <p><strong>Type:</strong> {{ $test->type }}</p>
                        <p><strong>Moyen:</strong> {{ $test->moyen }}</p>
                        <p><strong>Note:</strong> {{ $test->note }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <div class="section-title"><strong>Informations Supplémentaires</strong></div>
                <div class="section-content">
                    @foreach($extras as $extra)
                        <p><strong>Notes:</strong> {{ $extra->notes }}</p>
                        <hr>
                    @endforeach
                </div>
            </div>

          
            <div id="condidaData" style="display:none;">@json($condida)</div>
            <div id="diplomesData" style="display:none;">@json($diplomes)</div>
            <div id="languesData" style="display:none;">@json($langues)</div>
            <div id="professionnelsData" style="display:none;">@json($professionnels)</div>
            <div id="personalitiesData" style="display:none;">@json($personalities)</div>
            <div id="skillsData" style="display:none;">@json($skills)</div>
            <div id="testsData" style="display:none;">@json($tests)</div>
            <div id="extrasData" style="display:none;">@json($extras)</div>
        </div>
    </div>
</body>
</html>
