
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DerlyNails</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('img/LogoRosa.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mainPrinc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/moreInfo.css') }}">

    <!-- CircleType funcional -->
    <script src="https://unpkg.com/circletype@2.3.0/dist/circletype.min.js"></script>
</head>
    <body>
        <section class="contenedor-principal">
            <!-- BARRA LATERAL -->
            <aside class="sidebar">
                <!-- LOGO + NOMBRE -->
                <nav class="sidebarHeader">
                    <img src="{{ asset('img/acrilicas.png') }}" alt="DerlyNails Logo">
                    <h2 id="titulo-curvo">DerlyNails</h2>
                </nav>

                <!-- MENÚ -->
                <nav class="sidebarMenu">
                    <a href="#">
                        <i class="fas fa-user"></i> About
                    </a>
                
                    <a href="https://www.google.com/maps?q=38.742573261844, -108.06937485833366" target="_blank">
                        <i class="fas fa-map-marker-alt"></i> Location
                    </a>
                
                    <a href="tel:+19708072122">
                        <i class="fas fa-phone-alt"></i> Contact
                    </a>
                </nav>

                <!-- REDES SOCIALES -->
                <nav class="sidebarMedia">
                    <a href="https://www.facebook.com/share/1DGK9YrzqT/" target="_blank">
                        <i class="fab fa-facebook"></i></a>
                    
                    <a href="#" target="_blank">
                        <i class="fab fa-instagram"></i></a>
                    
                    <a href="https://www.tiktok.com/@derly_terry?_t=ZS-8xb87ncqlSk&_r=1" target="_blank">
                        <i class="fab fa-tiktok"></i></a>
                </nav>
            </aside>

            <!-- CONTENIDO PRINCIPAL -->
            <main class="main-principal">
                <div class="main-imagen"></div>
            
                    <section class="main-texto">
                        @if(session('cliente_name'))

                            <div class="avatar-dropdown">
                                <img src="{{ session('cliente_picture') ? asset(session('cliente_picture')) : asset('img/default-avatar.png') }}" alt="Avatar" width="100">

                                <h3>¡Hi, {{ session('cliente_name') }}!</h3>

                                <div class="dropdown-menu" id="dropdownMenu">
                                    <a href="{{ route('profile.edit') }}"> View profile</a>
                                    <form action="{{ route('signOut') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="logout-btn">Sign Out</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="btn-sign">
                                <a href="{{ asset('signIn') }}" class="sign-in">
                                    SIGN IN
                                </a>
                                <a href="{{ route('signUp') }}" class="sign-up">
                                    SIGN UP
                                </a>
                            </div>
                        @endif
                            <h1>¡¡Welcome to DerlyNails!!</h1>
                            <p>Discover the best beauty and nail art services. Our expert is here to pamper you with the latest trends and techniques.</p>
                            <p>Whether you're looking for a classic manicure, trendy nail designs, or a stylist, we have it all. Join us for a day of beauty and personal care.</p>
                            <div class="botones-landing">
                                <a class="btn-secundario">Price List</a>
                                <a class="btn-secundario" href="#moreInfo">More</a>
                            </div>
                    </section>
            </main>
        </section>

        <!-- SECCIÓN EXTRA ABAJO -->
        <div id="moreInfo" class="more-info">
            @include('moreInfo')
        </div>

        <script src="{{ asset('js/togglePerfil.js') }}"></script>    
    </body>
</html>