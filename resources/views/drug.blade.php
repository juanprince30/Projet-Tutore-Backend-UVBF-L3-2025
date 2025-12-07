@extends('main.index')

@section('title', 'Accueil')

@section('content')

<div class="site-section">
    <div class="container">
      <div class="row">
        <div class="title-section text-center col-6">
          <h2 class="text-uppercase">Listes des medicaments</h2>
        </div>
        <div class="col-6 d-flex justify-content-end" style="margin-bottom: 15px">
            <a href="{{ route('drug.add') }}"><button class="btn btn-info">Ajouter un medicament</button></a>
        </div>
      </div>

      <div class="row">
        @if(!empty($drugs_pharma) && $drugs_pharma->count() > 0)
           @foreach($drugs_pharma as $drug)
                <div class="col-sm-6 col-lg-4 text-center item">
                    @php
                        $stock_i = $stock_pharma->where('drug_id', $drug->id)->first();
                    @endphp
                    @if ($stock_i->quantite>0)
                        <span class="tag">En vente</span>
                    @else
                        <span class="tag_finish">Epuise</span>
                    @endif
                    
                    <div class="image-container">
                        <a href="{{ route('drug.show', $drug->id) }}"> 
                            <img src="{{ asset('storage/' . $drug->photo_drug) }}" alt="{{ $drug->nom_drug }}" class="img-fluid" style="width: 200px;height: 200px; object-fit: cover;">
                        </a>
                    </div>
                    <h3 class="text-dark">
                        <a href="{{ route('drug.show', $drug->id) }}">{{ $drug->nom_drug }}</a>
                    </h3>
                        @if($stock_i)
                            <p class="price">
                                <del>{{ $stock_i->prix_unitaire + 700 }} CFA</del> &mdash; {{ $stock_i->prix_unitaire }} CFA
                            </p>
                        @else
                            <p class="price">Prix non disponible</p>
                        @endif

                    </p>
                </div>
            @endforeach
            
        @endif
      </div>
  </div>

  
  <div class="site-section bg-light">
    <div class="container">
      <div class="row">
        <div class="title-section text-center col-12">
          <h2 class="text-uppercase">Tous les Medicaments</h2>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 block-3 products-wrap">
          <div class="nonloop-block-3 owl-carousel">

            @foreach($drugs as $drug)
                <div class="text-center item mb-4">
                    @php
                        $stock_j = $stock->where('drug_id', $drug->id)->first();
                    @endphp
                    @if ($stock_j)
                        @if ($stock_j->quantite>0)
                            <span class="tag">En vente</span>
                        @else
                            <span class="tag_finish">Epuise</span>
                        @endif
                    @endif
                    
                    <div class="image-container">
                        <a href="{{ route('drug.show', $drug->id) }}"> 
                            <img src="{{ asset('storage/' . $drug->photo_drug) }}" alt="{{ $drug->nom_drug }}" class="img-fluid" style="width: 200px;height: 200px; object-fit: cover;">
                        </a>
                    </div>
                    <h3 class="text-dark">
                        <a href="{{ route('drug.show', $drug->id) }}">{{ $drug->nom_drug }}</a>
                    </h3>
                        @if($stock_j)
                            <p class="price">
                                <del>{{ $stock_j->prix_unitaire + 700 }} CFA</del> &mdash; {{ $stock_j->prix_unitaire }} CFA
                            </p>
                        @else
                            <p class="price">Prix non disponible</p>
                        @endif

                    </p>
                </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

    
@endsection