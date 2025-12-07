<!DOCTYPE html>
<html lang="fr">

<head>
  <title>MaPharma</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="icon" type="image/png" href="{{ asset('logo_pur.png') }}">
  <link href="https://fonts.googleapis.com/css?family=Rubik:400,700|Crimson+Text:400,400i" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('pharma/fonts/icomoon/style.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


  <link rel="stylesheet" href="{{ asset('pharma/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('pharma/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('pharma/css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('pharma/css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('pharma/css/owl.theme.default.min.css') }}">


  <link rel="stylesheet" href="{{ asset('pharma/css/aos.css') }}">

  <link rel="stylesheet" href="{{ asset('pharma/css/style.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

</head>

<body>

  <div class="site-wrap">


    <div class="site-navbar py-2">

      <div class="search-wrap">
        <div class="container">
          <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>
          <form action="#" method="post">
            <input type="text" class="form-control" placeholder="Search keyword and hit enter...">
          </form>
        </div>
      </div>

      <div class="container">
        <div class="d-flex align-items-center justify-content-between">
          <div class="logo">
            <div class="site-logo">
                <a href="{{ route('main') }}" class="js-logo-clone">
                    <img src="{{ asset('logo_pur.png') }}" alt="Logo MaPharma" style="height: 70px; margin-right: 8px;">
                    MaPharma
                </a>
            </div>
          </div>
          <div class="main-nav d-none d-lg-block">
            <nav class="site-navigation text-right text-md-center" role="navigation">
              <ul class="site-menu js-clone-nav d-none d-lg-block">
                <li class="active"><a href="{{ route('main') }}">Home</a></li>
                
                @auth 
                    @if (Auth::user()->role === 'admin')
                        <li><a href="{{ route('drugstore.index') }}">Pharmacie</a></li>
                    @else
                      <li><a href="{{ route ('drug.index') }}">Medicaments</a></li>
                      <li><a href="{{ route('reservation.index') }}">Commandes</a></li>
                    @endif
                    <li>
                        <form action="{{route('logout')}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="confirm('Etes vous sure de vouloir vous deconnecter?')">
                                Déconnecter
                            </button>
                        </form>
                    </li>

                @endauth  
                @guest
                    <li><a href="{{ route('login.form') }}"><button class="btn btn-primary">Connexion</button></a></li>
                @endguest
              </ul>
            </nav>
          </div>
          <div class="icons">
            
            <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none"><span
                class="icon-menu"></span></a>
          </div>
        </div>
      </div>
    </div>

    @if (session('success'))
        <div id="alert" class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div id="alert" class="alert alert-danger">{{ session('error') }}</div>
    @else
        
    @endif

    @yield('content')


    <footer class="site-footer">
        <div class="container">
          <div class="row">
            <div class="col-md-6 col-lg-3 mb-4 mb-lg-0">
  
              <div class="block-7">
                <h3 class="footer-heading mb-4">About Us</h3>
                <p>Je suis un jeune qui developpe une solution pour le Projet Tutore 2025 UVBF</p>
              </div>
  
            </div>
            <div class="col-lg-3 mx-auto mb-5 mb-lg-0">
              <h3 class="footer-heading mb-4">Liens Rapides</h3>
              <ul class="list-unstyled">
              </ul>
            </div>
  
            <div class="col-md-6 col-lg-3">
              <div class="block-5 mb-5">
                <h3 class="footer-heading mb-4">Fiches de Contacts</h3>
                <ul class="list-unstyled">
                  <li class="address">Bonheur ville, Ouagadougou, Burkina Faso</li>
                  <li class="phone"><a href="tel://23923929210">+226 50505050</a></li>
                  <li class="email">mapharma@gmail.com</li>
                </ul>
              </div>
  
  
            </div>
          </div>
        </div>
      </footer>
    </div>
  
    <script src="{{ asset('pharma/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('pharma/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('pharma/js/popper.min.js') }}"></script>
    <script src="{{ asset('pharma/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('pharma/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('pharma/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('pharma/js/aos.js') }}"></script>
  
    <script src="{{ asset('pharma/js/main.js') }}"></script>
  
    <script>
        // Attendre que le DOM soit chargé
        document.addEventListener('DOMContentLoaded', function () {
            const alertBox = document.getElementById('alert');
            if (alertBox) {
                // Masquer l'alerte après 5 secondes
                setTimeout(() => {
                    alertBox.style.transition = "opacity 0.5s ease";
                    alertBox.style.opacity = 0;
                    setTimeout(() => alertBox.remove(), 500); // Supprimer du DOM après fondu
                }, 5000);
            }
        });
    </script>
  </body>
  
  </html>

