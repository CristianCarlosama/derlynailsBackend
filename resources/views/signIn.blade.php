

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SIGN IN</title>
    <link rel="icon" type="image/png" href="{{ asset('img/LogoRosa.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    
    <!-- CircleType funcional -->
    <!-- <script src="https://unpkg.com/circletype@2.3.0/dist/circletype.min.js"></script> -->
    
    <!-- Particles.js -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/signIn.css') }}">
</head>

<body>
    <!-- Fondo de partículas -->
    <div id="particles-js"></div>

    <section class="contenedor-principal">
        <aside class="logo">
            <img src="{{ asset('img/LogoRosa.png') }}" alt="Logo DerlyNails">
            <div class="titulo">
                <h1>DerlyNails</h1>
                <p></p>
                <p></p>
            </div>
        </aside>

        <!-- Formulario por encima -->
        <section class="form-wrapper">
            <form class="cont-form" method="POST">
                @csrf
                <h2 class="tituloForm">SIGN IN</h2>
                <div class="group-form">
                    <div>
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div>
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div class="btn-submit">
                        <button type="submit">Enter</button>
                        <a href="#">¿Forgot your password?</a>
                    </div>
                </div>
                @if (session('success'))
                    <p class="mensaje-exito">{{ session('success') }}</p>
                @endif

                @if (session('error'))
                    <p class="mensaje-error">{{ session('error') }}</p>
                @endif

                @if ($errors->any())
                    <div class="mensaje-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </form>
        </section>
    </section>

    <!-- Configuración de Particles -->
    <script src="{{ asset('js/fondoParticles.js') }}"></script>
</body>
</html>
