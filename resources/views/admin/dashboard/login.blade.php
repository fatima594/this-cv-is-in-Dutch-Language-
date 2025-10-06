@extends('admin.dashboard.master-admin')

@section('content')
<body style="background: #afa6a6">
    <div class="container">
        <div><h2 style="color:black; text-align: left;">Admin Login</h2></div>
        <form method="POST" action="{{ route('admin.login') }}" class="bg-white p-8 rounded shadow-lg w-full max-w-md">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label" style="text-align: left;">{{ __('Email address') }}</label>
                <input type="email" class="form-control" id="exampleInputEmail1" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <div id="emailHelp" class="form-text" style="text-align: left;">We'll never share your email with anyone else.</div>
                @error('email')
                    <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label" style="text-align: left;">{{ __('Password') }}</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="password" required autocomplete="current-password">
                @error('password')
                    <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                @enderror
            </div>

          <!-- Submit Button -->
            <button style="display: block; margin-left: 0;" type="submit" class="btn btn-primary">
                  {{ __('Log in') }}
             </button>

        </form>
    </div>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: whitesmoke;
            margin: 0;
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: left;
        }

        .form-label {
            display: block;
            text-align: left; /* Ensures the label is aligned to the left */
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            margin-top: 0.25rem;
            border-radius: 6px;
            border: 1px solid #0a024c;
        }

        .btn-primary {
            background-color: #0c09c7;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #4f499a;
        }

        .form-text {
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #6c757d;
        }
    </style>
</body>
@endsection
