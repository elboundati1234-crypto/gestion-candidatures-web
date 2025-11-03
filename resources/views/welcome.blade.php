<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Candidatures</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    <header>
    

      <h2 class="logo"><a href='/' class="logo">Candidature</a></h2>
        <nav class="navigation">
            <a href="#" class="nav-link" data-target="home">Home</a>
            <a href="#" class="nav-link" data-target="about">About</a>
            <a href="#" class="nav-link" data-target="services">Services</a>
            <a href="#" class="nav-link" data-target="contact">Contact</a>
        </nav>
        <div class="navigation">
            @if (Route::has('login'))
                <div>
                    @auth
                        @if (auth()->user()->usertype == 'admin')
                        <a href="{{ url('/admin/dashboard') }}" class="a.btn">Commencer</a>
                        @else
                        <a href="{{ url('/dashboard') }}" class="a.btn">Commencer</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="a.btn">Log in</a>
                    <!-- @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="a.btn">Register</a>
                        @endif  -->
                      
                    @endauth
                </div>
            @endif
           
        
    </header>

    <div class="container">
        
        <div id="home" class="section active">
        <h1>Bienvenue sur l'Application Web de préparation de Candidature</h1>
        <p>Cette application vous permet de créer, gérer et télécharger votre Candidature. Soumettez votre Candidature pour postuler à des offres d'emploi et suivez vos candidatures facilement.</p>
            
             

            </div>

        
        <div id="about" class="section">
        <h1>À Propos</h1>
            <p>Notre application web de préparation de Candidature est conçue pour aider les utilisateurs à créer et gérer leurs Candidature en ligne. Vous pouvez créer un Candidature professionnel en quelques minutes, le télécharger en format PDF et le soumettre aux employeurs potentiels.</p>
            <p>En utilisant notre application, vous pouvez suivre vos candidatures, mettre à jour vos informations à tout moment et accéder à votre Candidature où que vous soyez.</p>
        </div>
        
       
        <div id="services" class="section">
        <h1>Services</h1>
            <p>Notre application offre les services suivants:</p>
           
                <p>Création de Candidature en ligne.</p>
                <p>Téléchargement de Candidature en format PDF.</p>
                <p>Gestion et suivi des candidatures.</p>
                <p>Recommandations pour améliorer votre Candidature.</p>
            
        </div>
        
        <div id="contact" class="section">
        <h1>Contact</h1>
            <p>Pour plus d'informations, veuillez nous contacter à l'adresse suivante :</p>
            <p>Email : support@candidature.com</p>
            <p>Téléphone : +212 53 93 87 775</p>
        </div>
    </div>

    <script src="js/scriptindex.js"></script>
</body>
</html>