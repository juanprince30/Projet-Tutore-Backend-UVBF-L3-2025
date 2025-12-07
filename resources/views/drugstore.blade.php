@extends('main.index')

@section('title', 'Accueil')

@section('content')


<div class="site-section bg-primary">
    <div class="container">
      <div class="row">
        <div class="col-6">
          <h2 class="text-white mb-4">Listes des pharmarcies</h2>
        </div>
        <div class="col-6 d-flex justify-content-end" style="margin-bottom: 15px">
            <a href="{{ route('drugstore.add') }}"><button class="btn btn-info">Ajouter une pharmacie</button></a>
        </div>
        <br>
        
        @foreach($drugstores as $drugstore)
            <div class="col-lg-4">
                <div class="p-4 bg-white mb-3 rounded">
                <span class="d-block text-black h6 text-uppercase">{{ $drugstore->nom_drugstore }}</span>
                <p class="mb-0">{{ $drugstore->addresse }}, {{ $drugstore->ville }}</p>
                <p class="mb-0">{{ $drugstore->email_drugstore }}, {{ $drugstore->telephone }}</p>
                <p class="mb-0"><a href="https://www.google.com/maps?q={{ $drugstore->localisation }}" target="_blank">
                    Voir la localisation sur Google Maps
                </a></p>
                <form action="{{ route('drugstore.destroy', $drugstore->id) }}" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette pharmacie ?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Supprimer</button>
                </form>
                </div>
            </div>
        @endforeach


      </div>
    </div>
    
  </div>


<div class="container my-5">
    <h2 class="text-dark">Carte des Pharmacies</h2>
    <div id="map"></div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Coordonnées initiales (centrées sur Burkina Faso par exemple)
        const map = L.map('map').setView([12.3714, -1.5197], 6);
    
        // Ajout de la carte OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
    
        // Données des pharmacies envoyées depuis Laravel
        const pharmacies = @json($drugstores);
    
        pharmacies.forEach(pharmacy => {
            if (pharmacy.localisation) {
                const coords = pharmacy.localisation.split(',').map(coord => parseFloat(coord.trim()));
                if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
                    const marker = L.marker([coords[0], coords[1]]).addTo(map);
                    marker.bindPopup(`<strong>${pharmacy.nom_drugstore}</strong><br>${pharmacy.addresse ?? ''}`);
                }
            }
        });
    </script>
    

  @endsection