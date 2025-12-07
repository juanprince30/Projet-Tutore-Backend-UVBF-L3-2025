@extends('main.index')

@section('title', 'Accueil')

@section('content')

    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h2 class="h3 mb-5 text-black"><b>Connexion</b></h2>
          </div>
          <div class="col-md-6">
    
            <form action="{{ route('login') }}" method="post">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
               <div class="p-3 p-lg-5 border">
                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="c_email" class="text-black">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Entrer votre Mail" required>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="c_subject" class="text-black">Mot de passe <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Entrer votre mot de passe" required>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-lg-12">
                    <input type="submit" class="btn btn-primary btn-lg btn-block" value="Se Connecter">
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="col-md-6">
            <img src="{{ asset('doctor.jpg') }}" alt="image doctor" class="img-fluid w-100">
          </div>
          
        </div>
      </div>
    </div>
      
    </div>
@endsection