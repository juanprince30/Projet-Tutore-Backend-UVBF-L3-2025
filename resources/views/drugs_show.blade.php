@extends('main.index')

@section('title', 'Accueil')

@section('content')

<div class="site-section">
    <div class="container">
      <div class="row">
        <div class="col-md-5 mr-auto">
          <div class="border text-center">
            <img src="{{ asset('storage/' . $drug->photo_drug) }}" alt="Image" class="img-fluid p-5">
          </div>
        </div>
        <div class="col-md-6">
          <h2 class="text-black">{{ $drug->nom_drug}}</h2>
          <p>{{ $drug->code_barre}}</p>
          <p>{{ $drug->description}}</p>
          

          <p><del>{{ $stock->prix_unitaire + 700 }} CFA</del> &mdash; <strong>{{ $stock->prix_unitaire }} CFA</strong></p>

          
          
          <div class="mb-5">
            <div class="input-group mb-3" style="max-width: 220px;">
              <input type="text" class="form-control text-center" value="{{ $stock->quantite }}" placeholder=""
                aria-label="Example text with button addon" aria-describedby="button-addon1" readonly>
            </div>

            @if (Auth::check() && Auth::user()->role === 'pharmacien')
                @php
                    $user_id = Auth::user()->id;
                    $drugstore = \App\Models\DrugStore::where('user_id', $user_id)->first();
                @endphp

                @if ($drugstore && $drugstore->id === $stock->drugstore_id)
                    <p>
                        <a href="{{ route('drug.edit', $drug->id) }}" class="buy-now btn btn-sm height-auto px-4 py-3 btn-primary">
                            Modifier
                        </a>
                    </p>
                @endif
            @endif

          </div>
        </div>
      </div>
    </div>
  </div>


    
@endsection