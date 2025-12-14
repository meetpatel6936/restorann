@extends('userpanel.usermaster')
@section('title', 'Our Menu - Restoran')

@section('hero')
    <div class="container-xxl py-5 bg-dark hero-header mb-5">
        <div class="container my-5 py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-3 text-white animated slideInLeft">Enjoy Our<br>Delicious Meal</h1>
                    <p class="text-white animated slideInLeft mb-4 pb-2">Seasonal ingredients, crafted by our master chefs. Book a table or order online in seconds.</p>
                    <a href="" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Book A Table</a>
                </div>
                <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                    <img class="img-fluid" src="img/hero.png" alt="">
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
<!-- Menu Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h5 class="section-title ff-secondary text-center text-primary fw-normal">Food Menu</h5>
            <h1 class="mb-5">Most Popular Items</h1>
        </div>
        <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.1s">
            <ul class="nav nav-pills d-inline-flex justify-content-center border-bottom mb-5">
                <li class="nav-item">
                    <a class="d-flex align-items-center text-start mx-3 ms-0 pb-3 active" data-bs-toggle="pill" href="#tab-1">
                        <i class="fa fa-coffee fa-2x text-primary"></i>
                        <div class="ps-3">
                            <small class="text-body">Popular</small>
                            <h6 class="mt-n1 mb-0">Breakfast</h6>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="d-flex align-items-center text-start mx-3 pb-3" data-bs-toggle="pill" href="#tab-2">
                        <i class="fa fa-hamburger fa-2x text-primary"></i>
                        <div class="ps-3">
                            <small class="text-body">Special</small>
                            <h6 class="mt-n1 mb-0">Lunch</h6>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="d-flex align-items-center text-start mx-3 me-0 pb-3" data-bs-toggle="pill" href="#tab-3">
                        <i class="fa fa-utensils fa-2x text-primary"></i>
                        <div class="ps-3">
                            <small class="text-body">Lovely</small>
                            <h6 class="mt-n1 mb-0">Dinner</h6>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <!-- Breakfast -->
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/idli-sambar.jpg" alt="Idli Sambar" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Idli Sambar</span>
                                        <span class="text-primary">₹120</span>
                                    </h5>
                                    <small class="fst-italic">Steamed rice cakes served with tangy sambar and coconut chutney.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/masala-dosa.jpg" alt="Masala Dosa" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Masala Dosa</span>
                                        <span class="text-primary">₹150</span>
                                    </h5>
                                    <small class="fst-italic">Crisp dosa filled with spiced potato, served with sambar and chutney.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/poha.jpg" alt="Poha" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Poha</span>
                                        <span class="text-primary">₹90</span>
                                    </h5>
                                    <small class="fst-italic">Flattened rice sautéed with onions, mustard seeds, peanuts, and lemon.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/aloo-paratha.jpg" alt="Aloo Paratha" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Aloo Paratha</span>
                                        <span class="text-primary">₹130</span>
                                    </h5>
                                    <small class="fst-italic">Stuffed whole-wheat paratha with spiced potatoes, served with curd and pickle.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/chole-bhature.jpg" alt="Chole Bhature" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Chole Bhature</span>
                                        <span class="text-primary">₹180</span>
                                    </h5>
                                    <small class="fst-italic">Spicy chickpeas with fried bhature, onions, and pickle.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/upma.jpg" alt="Upma" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Upma</span>
                                        <span class="text-primary">₹100</span>
                                    </h5>
                                    <small class="fst-italic">Semolina cooked with vegetables, curry leaves, and ghee.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/medu-vada.jpg" alt="Medu Vada" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Medu Vada</span>
                                        <span class="text-primary">₹120</span>
                                    </h5>
                                    <small class="fst-italic">Crispy lentil fritters served with sambar and coconut chutney.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/paneer-paratha.jpg" alt="Paneer Paratha" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Paneer Paratha</span>
                                        <span class="text-primary">₹150</span>
                                    </h5>
                                    <small class="fst-italic">Whole-wheat paratha stuffed with spiced paneer, served with curd.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lunch -->
                <div id="tab-2" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/veg-thali.jpg" alt="Veg Thali" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>North Indian Veg Thali</span>
                                        <span class="text-primary">₹260</span>
                                    </h5>
                                    <small class="fst-italic">Dal, seasonal sabzi, paneer curry, rice, roti, salad, raita, papad, pickle.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/dal-makhani.jpg" alt="Dal Makhani" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Dal Makhani</span>
                                        <span class="text-primary">₹190</span>
                                    </h5>
                                    <small class="fst-italic">Slow-cooked black lentils finished with butter and cream.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/paneer-butter-masala.jpg" alt="Paneer Butter Masala" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Paneer Butter Masala</span>
                                        <span class="text-primary">₹240</span>
                                    </h5>
                                    <small class="fst-italic">Cottage cheese in a rich tomato-butter gravy.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/jeera-rice.jpg" alt="Jeera Rice" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Jeera Rice</span>
                                        <span class="text-primary">₹140</span>
                                    </h5>
                                    <small class="fst-italic">Fragrant basmati tempered with cumin and ghee.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/bhindi-masala.jpg" alt="Bhindi Masala" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Bhindi Masala</span>
                                        <span class="text-primary">₹180</span>
                                    </h5>
                                    <small class="fst-italic">Stir-fried okra with onions, tomatoes, and spices.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/rajma-chawal.jpg" alt="Rajma Chawal" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Rajma Chawal</span>
                                        <span class="text-primary">₹210</span>
                                    </h5>
                                    <small class="fst-italic">Kidney bean curry served with steamed basmati rice.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/roti.jpg" alt="Tandoori Roti" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Tandoori Roti (2 pcs)</span>
                                        <span class="text-primary">₹60</span>
                                    </h5>
                                    <small class="fst-italic">Whole-wheat flatbread cooked in a tandoor.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/boondi-raita.jpg" alt="Boondi Raita" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Boondi Raita</span>
                                        <span class="text-primary">₹90</span>
                                    </h5>
                                    <small class="fst-italic">Chilled yogurt with spiced boondi and roasted cumin.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dinner -->
                <div id="tab-3" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/chicken-tikka-masala.jpg" alt="Chicken Tikka Masala" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Chicken Tikka Masala</span>
                                        <span class="text-primary">₹320</span>
                                    </h5>
                                    <small class="fst-italic">Grilled chicken tikka in a creamy spiced tomato gravy.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/butter-chicken.jpg" alt="Butter Chicken" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Butter Chicken</span>
                                        <span class="text-primary">₹340</span>
                                    </h5>
                                    <small class="fst-italic">Tender chicken in a velvety butter-tomato sauce.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/biryani.jpg" alt="Hyderabadi Biryani" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Hyderabadi Biryani (Chicken/Veg)</span>
                                        <span class="text-primary">₹300</span>
                                    </h5>
                                    <small class="fst-italic">Fragrant layered rice with spices, herbs, and saffron.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/malai-kofta.jpg" alt="Malai Kofta" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Malai Kofta</span>
                                        <span class="text-primary">₹280</span>
                                    </h5>
                                    <small class="fst-italic">Paneer-potato dumplings in a rich, creamy cashew gravy.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/palak-paneer.jpg" alt="Palak Paneer" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Palak Paneer</span>
                                        <span class="text-primary">₹260</span>
                                    </h5>
                                    <small class="fst-italic">Cottage cheese simmered in spiced spinach puree.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/naan.jpg" alt="Butter Naan" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Butter Naan (2 pcs)</span>
                                        <span class="text-primary">₹90</span>
                                    </h5>
                                    <small class="fst-italic">Soft leavened flatbread brushed with butter.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/tandoori-roti.jpg" alt="Tandoori Roti" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Tandoori Roti (2 pcs)</span>
                                        <span class="text-primary">₹70</span>
                                    </h5>
                                    <small class="fst-italic">Whole-wheat roti cooked in a clay oven.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid rounded" src="img/gulab-jamun.jpg" alt="Gulab Jamun" style="width: 80px;">
                                <div class="w-100 d-flex flex-column text-start ps-4">
                                    <h5 class="d-flex justify-content-between border-bottom pb-2">
                                        <span>Gulab Jamun (2 pcs)</span>
                                        <span class="text-primary">₹100</span>
                                    </h5>
                                    <small class="fst-italic">Deep-fried milk dumplings soaked in rose-cardamom syrup.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Dinner -->
            </div>
        </div>
    </div>
</div>
<!-- Menu End -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection
