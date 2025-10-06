

@section('header')
@include('user.header')
@show



 <main class="main">

    <!-- Resume Section -->
    <section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Mijn Cv</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3 class="resume-title">Samenvatting</h3>

            <div class="resume-item pb-0">

                @foreach($sumaries as $sumary)

              <h4>{{$sumary->name}}</h4>
              <p><em>{{$sumary->body}}</em></p>
              <ul>
                <li>{{$sumary->phone}}</li>
                <li>{{$sumary->email}}</li>
              </ul>
                 @endforeach

            </div><!-- Edn Resume Item -->

            <h3 class="resume-title">Onderwijs</h3>
            <div class="resume-item">
                @foreach($educations as $education)

              <h4>{{$education->name}}</h4>
              <h5>{{$education->startDate}}</h5>
              <p><em>{{$education->body}}</em></p>
                @endforeach

            </div><!-- Edn Resume Item -->



          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <h3 class="resume-title">Professionele ervaring</h3>
            <div class="resume-item">
                @foreach($experiences as $experience)

              <h4>{{$experience->title}}</h4>
              <h5>{{$experience->start_date}}</h5>
              <ul>
                <li>{{$experience->body}}</li>

              </ul>
                              @endforeach

            </div><!-- Edn Resume Item -->

            <div class="resume-item">
              <h4>Laravel Backend Developer ( Persoonlijke Projecten )</h4>
              <h5>2024-01-02</h5>
              <ul>
                <li>Een blogwebsite gebouwd met Laravel 11 en Livewire ( CRUD voor berichten, categorieën en reacties ).</li>
                <li>Een REST API ontwikkeld voor blogs met authenticatie en resources.</li>
                <li>Gebruikersauthenticatie en e-mailverificatie geïmplementeerd.</li>
                <li>Het uploaden en verwerken van afbeeldingen geïntegreerd met Intervention Image.</li>
                <li>Project geïmplementeerd in cPanel en beheerde hostingomgevingen.</li>

              </ul>
            </div><!-- Edn Resume Item -->

          </div>

        </div>

      </div>

    </section><!-- /Resume Section -->

  </main>


@section('footer')
@include('user.footer')
@show
