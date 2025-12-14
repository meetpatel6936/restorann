@extends('userpanel.usermaster')

@section('title', 'Welcome - Restoran')

@section('hero')
<div class="container-xxl py-5 bg-dark hero-header mb-5">
  <div class="container my-5 py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 text-center text-lg-start">
        <h1 class="display-3 text-white animated slideInLeft">Fresh • Fast • Flavorful</h1>
        <p class="text-white animated slideInLeft mb-4 pb-2">
          Seasonal ingredients, crafted by our master chefs. Book a table or order online in seconds.
        </p>
        <a href="{{ url('booking') }}" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Book A Table</a>
        <a href="{{ url('menu') }}" class="btn btn-outline-light py-sm-3 px-sm-5 animated slideInLeft">View Menu</a>
      </div>
      <div class="col-lg-6 text-center text-lg-end overflow-hidden">
        <img class="img-fluid" src="{{ asset('img/hero.png') }}" alt="Hero">
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')

{{-- Highlights / Services --}}
<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-3 col-sm-6">
        <div class="service-item rounded pt-3 h-100">
          <div class="p-4 text-center">
            <i class="fa fa-3x fa-user-tie text-primary mb-3"></i>
            <h5>Master Chefs</h5>
            <p class="mb-0">Expert chefs creating signature dishes daily.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="service-item rounded pt-3 h-100">
          <div class="p-4 text-center">
            <i class="fa fa-3x fa-utensils text-primary mb-3"></i>
            <h5>Quality Food</h5>
            <p class="mb-0">Locally sourced ingredients, prepared fresh.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="service-item rounded pt-3 h-100">
          <div class="p-4 text-center">
            <i class="fa fa-3x fa-cart-plus text-primary mb-3"></i>
            <h5>Online Order</h5>
            <p class="mb-0">Order ahead for pickup or delivery.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="service-item rounded pt-3 h-100">
          <div class="p-4 text-center">
            <i class="fa fa-3x fa-headset text-primary mb-3"></i>
            <h5>24/7 Support</h5>
            <p class="mb-0">We’re here to help anytime.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Popular Menu Preview --}}
@php
  $popular = [
    ['name' => 'Butter Chicken', 'price' => 329, 'img' => 'butter-chicken.jpg'],
    ['name' => 'Paneer Butter Masala', 'price' => 279, 'img' => 'paneer-butter-masala.jpg'],
    ['name' => 'Masala Dosa', 'price' => 169, 'img' => 'masala-dosa.jpg'],
    ['name' => 'Biryani', 'price' => 299, 'img' => 'biryani.jpg'],
    ['name' => 'Chole Bhature', 'price' => 189, 'img' => 'chole-bhature.jpg'],
    ['name' => 'Gulab Jamun (2 pcs)', 'price' => 99, 'img' => 'gulab-jamun.jpg'],
  ];
@endphp

<div class="container-xxl py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h5 class="section-title ff-secondary text-center text-primary fw-normal">Food Menu</h5>
      <h1 class="mb-3">Popular Picks</h1>
      <p class="text-muted mb-0">A quick look at guest favorites.</p>
    </div>

    <div class="row g-4">
      @foreach ($popular as $i => $item)
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm h-100">
          <img class="flex-shrink-0 img-fluid rounded" src="{{ asset('img/'.$item['img']) }}" alt="{{ $item['name'] }}" style="width: 80px;" loading="lazy">
          <div class="w-100 d-flex flex-column text-start ps-3">
            <h5 class="d-flex justify-content-between border-bottom pb-2 mb-2">
              <span>{{ $item['name'] }}</span>
              <span class="text-primary">₹ {{ $item['price'] }}</span>
            </h5>
            <small class="fst-italic text-muted">Fresh, flavorful, and prepared to order.</small>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-4">
      <a href="{{ url('menu') }}" class="btn btn-primary px-4">See Full Menu</a>
    </div>
  </div>
</div>

{{-- About / Story --}}
<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6 text-start">
            <img class="img-fluid rounded w-100" src="{{ asset('img/about-1.jpg') }}" alt="About 1" loading="lazy">
          </div>
          <div class="col-6 text-start">
            <img class="img-fluid rounded w-75" src="{{ asset('img/about-2.jpg') }}" alt="About 2" style="margin-top: 25%;" loading="lazy">
          </div>
          <div class="col-6 text-end">
            <img class="img-fluid rounded w-75" src="{{ asset('img/gulab-jamun.jpg') }}" alt="About 3" loading="lazy">
          </div>
          <div class="col-6 text-end">
            <img class="img-fluid rounded w-100" src="{{ asset('img/masala-dosa.jpg') }}" alt="About 4" loading="lazy">
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <h5 class="section-title ff-secondary text-start text-primary fw-normal">About Us</h5>
        <h1 class="mb-3">Crafted With Care</h1>
        <p class="mb-3">We combine tradition with innovation to deliver an unforgettable dining experience.</p>
        <div class="row g-4 mb-4">
          <div class="col-sm-6">
            <div class="d-flex align-items-center border-start border-5 border-primary px-3">
              <h1 class="flex-shrink-0 display-5 text-primary mb-0">15</h1>
              <div class="ps-3">
                <p class="mb-0">Years of</p>
                <h6 class="text-uppercase mb-0">Experience</h6>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-center border-start border-5 border-primary px-3">
              <h1 class="flex-shrink-0 display-5 text-primary mb-0">50</h1>
              <div class="ps-3">
                <p class="mb-0">Popular</p>
                <h6 class="text-uppercase mb-0">Master Chefs</h6>
              </div>
            </div>
          </div>
        </div>
        <a class="btn btn-primary py-3 px-5 mt-2" href="{{ url('about') }}">Learn More</a>
      </div>
    </div>
  </div>
</div>

{{-- Reservation CTA --}}
<div class="container-xxl py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Reservation</h5>
        <h1 class="mb-3">Book A Table In Seconds</h1>
        <p class="text-muted">Pick your preferred time and party size—confirmation is instant.</p>
      </div>
      <div class="col-lg-5 text-lg-end">
        <a href="{{ url('booking') }}" class="btn btn-primary btn-lg px-4">Book Now</a>
      </div>
    </div>
  </div>
</div>

{{-- Testimonials (Indian guest names) --}}
<div class="container-xxl py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h5 class="section-title ff-secondary text-center text-primary fw-normal">Testimonials</h5>
      <h1 class="mb-3">What Guests Say</h1>
    </div>

    @php
      $guests = [
        ['name'=>'Aarav Mehta','city'=>'Mumbai','img'=>'testimonial-1.jpg'],
        ['name'=>'Diya Nair','city'=>'Kochi','img'=>'testimonial-2.jpg'],
        ['name'=>'Vihaan Sharma','city'=>'Jaipur','img'=>'testimonial-3.jpg'],
      ];
    @endphp

    <div class="row g-4">
      @foreach($guests as $g)
        <div class="col-lg-4">
          <div class="p-4 bg-white rounded shadow-sm h-100">
            <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
            <p class="mb-4">“Amazing food and wonderful service. Will definitely come again!”</p>
            <div class="d-flex align-items-center">
              <img
                class="img-fluid flex-shrink-0 rounded-circle"
                src="{{ asset('img/'.$g['img']) }}"
                style="width:50px;height:50px;"
                alt="{{ $g['name'] }}"
                loading="lazy">
              <div class="ps-3">
                <h6 class="mb-0">{{ $g['name'] }}</h6>
                <small class="text-muted">{{ $g['city'] }}</small>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  /* Small UX/perf tweaks */
  .service-item{ border:1px solid #eee; transition: transform .2s ease; }
  .service-item:hover{ transform: translateY(-3px); }
</style>
@endpush
