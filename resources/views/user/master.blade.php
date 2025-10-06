
@section('header')
@include('user.header')
@show

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <img src="{{asset('assets/img/logo1.jpg')}}" alt="" data-aos="fade-in">

      <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-8">
<div style="text-align: left;">
  <h2 style="color: white;">Fatima Lakhal</h2>
  <p style="color: white;">ik ben een laravel-ontwikkelaar</p>
  <a href="{{url('about')}}" class="btn-get-started" style="color: white;">Over mij</a>
</div>

          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

  </main>

@section('footer')
@include('user.footer')
@show
