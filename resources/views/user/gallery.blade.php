@section('header')
@include('user.header')
@show

<main class="main">

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Galerij</h2>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row gy-4">
                @foreach($galleries as $gallery)
                <div class="col-lg-4 col-md-6 portfolio-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="portfolio-img-wrapper" style="overflow:hidden; border-radius:8px;">
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid portfolio-img" alt="{{ $gallery->name }}">
                    </div>
                    <div class="portfolio-info mt-2 text-center">
                        <h4>{{ $gallery->name }}</h4>
                        <a href="{{ asset('storage/' . $gallery->image) }}" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="{{ $gallery->name }}">
                            <i class="bi bi-plus"></i>
                        </a>
                    </div>
                </div><!-- End Portfolio Item -->
                @endforeach
            </div><!-- End Portfolio Container -->

        </div>

    </section><!-- /Portfolio Section -->

</main>

@section('footer')
@include('user.footer')
@show

<!-- إضافة CSS للtransition -->
<style>
.portfolio-img-wrapper {
    transition: transform 0.5s ease;
}
.portfolio-img-wrapper:hover .portfolio-img {
    transform: scale(1.1);
}
</style>
