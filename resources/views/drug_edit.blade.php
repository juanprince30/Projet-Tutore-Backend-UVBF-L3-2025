@extends('main.index')

@section('title', 'Accueil')

@section('content')

<form action="{{ route('drug.update', $drug->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row" style="margin-top: 5%">
        <div class="col-md-6 mb-5 mb-md-0">
          <h2 class="h3 mb-3 text-black">Ajouter Medicament</h2>
          <div class="p-3 p-lg-5 border">
            <div class="form-group row">
              <div class="col-md-12">
                <label for="c_fname" class="text-black">Nom Medicament <span class="text-danger">*</span></label>
                <input type="text" class="form-control" value="{{ $drug->nom_drug }}" id="nom_drug" name="nom_drug" placeholder="Nom du medicament" required>
              </div>
            </div>
    
            <div class="form-group row">
                <div class="col-md-12">
                    <label for="c_lname" class="text-black">Code Barre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" value="{{ $drug->code_barre }}" id="code_barre" name="code_barre" placeholder="Code Barre du medicament" required>
                </div>
            </div>
    
            <div class="form-group row">
              <div class="col-md-12">
                <label for="c_address" class="text-black">Image du Medicament <span class="text-danger">*</span></label>
                <input type="file" class="form-control" value="{{ $drug->image_drug }}" id="photo_drug" name="photo_drug" placeholder="Image du medicament">
              </div>
            </div>
    
            <div class="form-group">
              <label for="c_order_notes" class="text-black">Description</label>
              <textarea name="description" id="description" cols="30" rows="5" class="form-control">{{ $drug->description }}</textarea>
            </div>
    
          </div>
        </div>
        <div class="col-md-6">
    
          <div class="row mb-5">
            <div class="col-md-12">
              <h2 class="h3 mb-3 text-black">Stock</h2>
              <div class="p-3 p-lg-5 border">
                <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_address" class="text-black">Quantite <span class="text-danger">*</span></label>
                      <input type="number" class="form-control" value="{{ $stock->quantite }}" id="quantite" name="quantite" placeholder="Quantite" required>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                      <label for="c_address" class="text-black">Prix unitaire <span class="text-danger">*</span></label>
                      <input type="number" class="form-control" value="{{ $stock->prix_unitaire }}" id="prix_unitaire" name="prix_unitaire" placeholder="Prix unitaire" required>
                    </div>
                  </div>
    
                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Enregistrer</button>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    
</form>

@endsection