<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN_UP</title>
    <link rel="icon" type="image/png" href="{{ asset('img/LogoRosa.png') }}">
    
    <!-- THREE.js (requerido por Vanta) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>

    <!-- Vanta.js WAVES -->
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.waves.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/viewProfile.css') }}">
</head>

<body id="vanta-bg">

    <section class="form-wrapper">
        <form  class="cont-form" action="{{ route('profile.update') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2 class="tituloForm">EDIT PROFILE</h2>

            <div class="profile-picture-container">
                <div class="current-picture">
                    @if(!empty($user->picture))
                        <img src="{{ asset($user->picture) }}" alt="Current Avatar">
                    @else
                        <img src="{{ asset('img/default-avatar.png') }}" alt="Default Avatar">
                    @endif
                </div>

                <label for="picture" class="upload-btn">Subir nueva foto</label>
                <input type="file" id="picture" name="picture" accept="image/*">
            </div>

            <div class="group-form">
                <div>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}">
                </div>

                <div>
                    <label for="lastname">Last name:</label>
                    <input type="text" id="lastname" name="lastname" value="{{ old('lastname', $user->lastname ?? '') }}">
                </div>

                <div style="grid-column: span 2;">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}">
                </div>

                <div>
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
                </div>

                <div>
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $user->address ?? '') }}">
                </div>

                <div>
                    <label for="password">New Password:</label>
                    <input type="password" id="password" name="password">
                </div>

                <div>
                    <label for="password_confirmation">Confirm Password:</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                </div>

                <div class="btn-submit">
                    <button type="submit">Update</button>
                    <a href="{{ url('/') }}">Home</a>
                    
                </div>
            </div>
        </form>
    </section>

    <script src="{{ asset('js/fondoVanta.js') }}"></script>

</body>
</html>