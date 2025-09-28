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

    <link rel="stylesheet" href="{{ asset('css/signUP.css') }}">
</head>

<body id="vanta-bg">

    <section class="contenedor-principal">
        <aside class="logo">
            <img src="{{ asset('img/LogoRosa.png') }}" alt="Logo DerlyNails">
            <div class="titulo">
                <h1>DerlyNails</h1>
                <p></p>
                <p></p>
            </div>
        </aside>

        <section class="form-wrapper">
            <form class="cont-form" method="POST" 
                action="{{ route('signUp.post') }}"
                enctype="multipart/form-data">
            @csrf
                <h2 class="tituloForm">SIGN UP</h2>
                <div class="group-form">
                    <div>
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    </div>
                    <div>
                        <label for="lastname">Last name:</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Enter your last name" required>
                    </div>
                
                    <div>
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    
                    <div>
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div>
                        <label for="password_confirmation">Confirm Password:</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                    </div>
                    
                    <div>
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                    </div>
                
                    <div>
                        <label for="address">Address:</label>
                        <input type="text" id="address" name="address" placeholder="Enter your address">
                    </div>

                    <div>
                        <label for="picture">Profile Picture:</label>
                        <input type="file" id="picture" name="picture">
                    </div>

                    <div class="btn-submit">
                        <button type="submit">Register</button>
                        <a href="{{ url('/') }}">Home</a>
                    </div>
                    @if ($errors->any())
                        <div class="mensaje-error">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>            
            </form>
        </section>
    </section>

    <script src="{{ asset('js/fondoVanta.js') }}"></script>

</body>
</html>