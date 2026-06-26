
<!--
    layouts/app.blade.php → skeleti kryesor 
    pages/home.blade.php → përmbajtja
    partials/navbar.blade.php → pjesë të vogla (menu, footer)
    include = pjesë e vogël (navbar)
    yield = vend bosh
    section = mbush vendin bosh
-->
<!DOCTYPE html>
<html>
<head>
    <title>Dita e pare me NavBar</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
 <!-- 
        include përdoret në Laravel Blade(.blade.php->Blade template engine.= file HTML + PHP logic i Laravel-it)
        për të futur një file tjetër këtu.
        
        partials.navbar => resources/views/partials/navbar.blade.php
    -->
    @include('partials.navbar')

    <div class="container mt-4">
        @yield('content') <!-- Kjo është një vend bosh ku do të vendoset përmbajtja nga faqet e tjera (home, about, etj.) -->
    </div>

</body>
</html>