@extends('userpanel.usermaster')
@section('title', 'Contact Us - Restoran')
@section('hero')
<div class="container-xxl py-5 bg-dark hero-header mb-5">
  <div class="container text-center my-5 pt-5 pb-4">
    <h1 class="display-3 text-white mb-3 animated slideInDown">Contact</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center text-uppercase">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item text-white active">Contact</li>
      </ol>
    </nav>
  </div>
</div>
@endsection

@section('content')

<!-- Contact Info -->
<div class="container-fluid pt-5">
    <div class="container">
        <div class="section-title">
            <h4 class="text-primary text-uppercase" style="letter-spacing: 5px;">Contact Us</h4>
            <h1 class="display-4">Feel Free To Contact</h1>
        </div>

        {{-- Show Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Show Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row px-3 pb-2">
            <div class="col-sm-4 text-center mb-3">
                <i class="fa fa-2x fa-map-marker-alt mb-3 text-primary"></i>
                <h4 class="font-weight-bold">Address</h4>
                <p>14 , lotus Mall , Bardoli</p>
            </div>
            <div class="col-sm-4 text-center mb-3">
                <i class="fa fa-2x fa-phone-alt mb-3 text-primary"></i>
                <h4 class="font-weight-bold">Phone</h4>
                <p>+91 9313220801</p>
            </div>
            <div class="col-sm-4 text-center mb-3">
                <i class="far fa-2x fa-envelope mb-3 text-primary"></i>
                <h4 class="font-weight-bold">Email</h4>
                <p>Restoran123@gmail.com</p>
            </div>
        </div>

        <!-- Map and Form -->
        
            <div class="col-md-6 pb-5">
              <iframe style="width:100%;height:443px" frameborder="0" loading="lazy" allowfullscreen src="https://www.google.com/maps?q=LOTUS+MALL%2C+Shivaji+Chowk%2C+Bardoli%2C+Gujarat+394601&z=16&output=embed"></iframe>
                    
            </div>
            
        

    </div>
</div>
 @endsection
