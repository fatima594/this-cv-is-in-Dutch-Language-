@section('header')
@include('user.header')
@show

<main class="main">

    <!-- About Section -->
    <section id="about" class="about section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Over Mij</h2>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">
                @foreach($abouts as $about)
                <div class="col-lg-4">
                    <img src="{{ asset('storage/' . $about->image) }}" class="img-fluid" alt="{{ $about->title }}">
                </div>
                <div class="col-lg-8 content">
                    <h2>Laravel &amp; {{ $about->title }}.</h2>
                    <p class="fst-italic py-3">
                        {{ $about->body }}
                    </p>
                    <div class="row">
                        <div class="col-lg-6">
                            <ul>
                                <li><i class="bi bi-chevron-right"></i> <strong>Verjaardag:</strong> <span>6 April 1993</span></li>
                                <li><i class="bi bi-chevron-right"></i> <strong>Telefoon:</strong> <span>+324653605597</span></li>
                                <li><i class="bi bi-chevron-right"></i> <strong>Stad:</strong> <span>België, Brussel</span></li>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <ul>
                                <li><i class="bi bi-chevron-right"></i> <strong>Leeftijd:</strong> <span>32</span></li>
                                <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>fatimalkhl33@gmail.com</span></li>
                                <li><i class="bi bi-chevron-right"></i> <strong>Freelancer:</strong> <span>Beschikbaar</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </section><!-- /About Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Vaardigheden</h2>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row skills-content skills-animation">
             <div class="row skills-content skills-animation">
    @foreach($skills as $skill)
    <div class="col-lg-6">
        <div class="progress mb-3">
            <span class="skill"><span>{{ $skill->name }}</span> <i class="val">{{ $skill->score }}%</i></span>
            <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="{{ $skill->score }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div><!-- End Skills Item -->
    </div>
    @endforeach
</div>

            </div>
        </div>

    </section><!-- /Skills Section -->

</main>

@section('footer')
@include('user.footer')
@show
