<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Post\IndexPost;
use App\Livewire\Post\CreatePost;
use App\Livewire\Post\UpdatePost;
use App\Http\Controllers\Admin\DashboardController;
use App\Livewire\About\CreateAbout;
use App\Livewire\About\IndexAbout;
use App\Livewire\About\UpdateAbout;
use App\Livewire\Gallery\IndexGallery;
use App\Livewire\Gallery\UpdateGallery;
use App\Livewire\Gallery\CreateGallery;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\User\ContactController;
use App\Livewire\Education\CreateEducation;
use App\Livewire\Education\IndexEducation;
use App\Livewire\Education\UpdateEducation;
use App\Livewire\Experience\CreateExperience;
use App\Livewire\Experience\IndexExperience;
use App\Livewire\Experience\UpdateExperience;
use App\Livewire\Skills\CreateSkill;
use App\Livewire\Skills\IndexSkill;
use App\Livewire\Skills\UpdateSkill;
use App\Livewire\Sumary\SumaryCreate;
use App\Livewire\Sumary\SumaryIndex;
use App\Livewire\Sumary\SumaryUpdate;
use App\Models\About;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Gallery;
use App\Models\Sumary;




Route::get('/', function () {
    return view('user.master');
});
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');


// Route::get('/test-mail', function () {
//     Mail::raw('This is a test email.', function ($message) {
//         $message->to('fatimalkhl33@gmail.com')
//                 ->subject('Test Email');
//     });

//     return 'Email Sent!';
// });

Route::get('about', function () {
    $abouts= About::all();
    $skills=Skill::all();
    return view('user.about' , compact('abouts' , 'skills'));
});

Route::get('resume', function () {
    $sumaries= Sumary::all();
    $educations=Education::all();
    $experiences = Experience::all();
    return view('user.resume' , compact('sumaries' , 'educations' , 'experiences'));
});


Route::get('gallery', function () {
    $galleries = Gallery::all();
    return view('user.gallery' , compact('galleries'));
});

Route::get('contact', function () {
    return view('user.contact');
});






Route::prefix('admin')->group(function () {
    Route::get('/login', [DashboardController::class, 'showLoginForm'])->name('admin.login')->middleware('guest');
    Route::post('/login', [DashboardController::class, 'adminlogin'])->name('login.submit')->middleware('guest');
    // Route::get('/register', [DashboardController::class, 'showRegistrationForm'])->name('admin.register')->middleware('guest');
    // Route::post('/register', [DashboardController::class, 'adminregister'])->name('register.submit')->middleware('guest');

    // // مسارات محمية للمشرفين فقط
        Route::middleware(['auth:admin'])->group(function () {
             Route::get('/index', [DashboardController::class, 'dashboard'])->name('admin.index');


            //  App/Livewire/Post
             Route::get('/posts', IndexPost::class)->name('post.index');
             Route::get('/posts/create', CreatePost::class)->name('post.create');
             Route::get('/posts/{post}/edit', UpdatePost::class)->name('post.edit');

            //  App/Livewire/About

            Route::get('/about' , IndexAbout::class)->name('about.index');
            Route::get('/about/create' , CreateAbout::class)->name('about.create');
            Route::get('/about/{about}/edit' , UpdateAbout::class)->name('about.edit');

            //  App/Livewire/Gallery

            Route::get('/gallery' , IndexGallery::class)->name('gallery.index');
            Route::get('/gallery/create' , CreateGallery::class)->name('gallery.create');
            Route::get('/gallery/{gallery}/edit' , UpdateGallery::class)->name('gallery.edit');


            //  App/Livewire/Skill

            Route::get('/skill' , IndexSkill::class)->name('skill.index');
            Route::get('skill/create' , CreateSkill::class)->name('skill.create');
            Route::get('/skill/{skill}/edit' , UpdateSkill::class)->name('skill.edit');

             //  App/Livewire/Sumary


             Route::get('/sumary' , SumaryIndex::class)->name('sumary.index');
             Route::get('sumary/create' , SumaryCreate::class)->name('sumary.create');
             Route::get('sumary/{sumary}/edit' , SumaryUpdate::class)->name('sumary.edit');



             //  App/Livewire/Education

             Route::get('/education' , IndexEducation::class)->name('education.index');
             Route::get('/education/create' , CreateEducation::class)->name('education.create');
             Route::get('/education/{education}/edit' , UpdateEducation::class)->name('education.edit');

             //  App/Livewire/Experience

             Route::get('/experience' , IndexExperience::class)->name('experience.index');
             Route::get('/experience/create' , CreateExperience::class)->name('experience.create');
             Route::get('/experience/{experience}/edit' , UpdateExperience::class)->name('experience.edit');










 });


 });






















Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
