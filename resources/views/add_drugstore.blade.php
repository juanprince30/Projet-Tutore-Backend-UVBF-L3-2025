@extends('main.index')

@section('title', 'Accueil')

@section('content')

<div class="site-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h2 class="h3 mb-5 text-black">Ajouter une pharmacie</h2>
        </div>
        <div class="col-md-12">
  
          <form action="{{ route('drugstore.store') }}" method="post">
            @csrf
  
            <div class="p-3 p-lg-5 border">
              <div class="form-group row">
                <div class="col-md-6">
                  <label for="c_fname" class="text-black">Nom de la pharmacie <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="nom_drugstore" name="nom_drugstore" required>
                </div>
                <div class="col-md-6">
                  <label for="c_lname" class="text-black">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="email_drugstore" name="email_drugstore" required>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-6">
                  <label for="c_email" class="text-black">Addresse <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="addresse" name="addresse" placeholder="">
                </div>
                <div class="col-md-6">
                    <label for="c_email" class="text-black">Ville <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ville" name="ville" placeholder="">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-6">
                  <label for="c_email" class="text-black">localisation <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="localisation" name="localisation" placeholder="">
                </div>
                <div class="col-md-6">
                    <label for="c_email" class="text-black">telephone <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="telephone" name="telephone" placeholder="">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <label for="c_subject" class="text-black">Nom pharmacien <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <label for="c_subject" class="text-black">Prenom pharmacien <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="prenom" name="prenom">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <label for="c_subject" class="text-black">Email pharmacien <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="email" name="email">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <label for="c_subject" class="text-black">password pharmacien <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="password" name="password">
                </div>
              </div>
              
              <div class="form-group row">
                <div class="col-lg-12">
                  <input type="submit" class="btn btn-primary btn-lg btn-block" value="Ajouter Pharmacie">
                </div>
              </div>
            </div>
          </form>
        </div>
        
      </div>
    </div>
  </div>

@endsection