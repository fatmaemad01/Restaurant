<style>
    .chef-item {
        height: 100%;
        display: flex;
        flex-direction: column;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        background: #fff;
        transition: transform 0.3s ease;
        position: relative;
    }

    .chef-item:hover {
        transform: translateY(-5px);
    }

    .chef-item .thumb {
        height: 450px;
        overflow: hidden;
        position: relative;
    }

    .chef-item .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<section class="section mx-5" id="chefs">
    <div class="container">
        <div class="row mx-5">
            <div class="col-lg-4 offset-lg-4 text-center">
                <div class="section-heading">
                    <h6>Our Chefs</h6>
                    <h2>We offer the best ingredients for you</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($chefs as $chef)
                <div class="col-lg-4 d-flex mb-4">
                    <div class="chef-item w-100">
                        <div class="thumb">
                            <div class="overlay"></div>
                            <ul class="social-icons m-0 p-0">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                            <img src="chefimage/{{ $chef->image }}" alt="Chef {{ $chef->name }}">
                        </div>
                        <div class="down-content">
                            <h4>{{ $chef->name }}</h4>
                            <span>{{ $chef->speciality }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>
</section>