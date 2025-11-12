<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css" class="">
</head>

<body>
    <header class="header">
        <div class="menu container">
            <a href="#" class="logo">logo</a>
            <input type="checkbox" id="menu" />
            <label for="menu">
                <img src="images/menu.png" alt="menu" class="menu-icon">
            </label>

            <nav class="navbar">
                <ul class="">
                    <li class=""> <a href="#" class="">Inicio</a> </li>
                    <li class=""> <a href="#nosotros" class="">Nosotros</a> </li>
                    <li class=""> <a href="#servicios" class="">Servicios</a> </li>
                    <li class=""> <a href="#contacto" class="">Contacto</a> </li>
                </ul>
            </nav>
        </div>

        <div class="header-content container">
            <div class="header-txt">
                <h1 class="">Medical center</h1>
                <p class=""> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sint accusantium, quod soluta
                    laudantium voluptatem beatae tempora odio veniam veritatis deleniti fuga nisi repellendus mollitia
                    quidem ullam placeat ut esse maxime. </p>
                <a href="#" class="btn-1">Informacion</a>
            </div>

            <div class="header-img">
                <img src="images/left.png" alt="about" class="">
            </div>
        </div>
    </header>


    <section class="about container">
        <div class="about-img">
            <img src="images/about.png" alt="about" class="">
        </div>
        <div class="about-txt">
            <h2 class="">Nosotros</h2>
            <p class=""> Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad tenetur exercitationem soluta
                dolorem commodi molestias architecto. Aperiam fugiat nesciunt eius repellat quidem, rem officiis. Error
                ad maxime nostrum cupiditate aspernatur! </p>
            <br />
            <p class=""> Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad tenetur exercitationem soluta
                dolorem commodi molestias architecto. Aperiam fugiat nesciunt eius repellat quidem, rem officiis. Error
                ad maxime nostrum cupiditate aspernatur! </p>
        </div>
    </section>

    <main class="servicios">
        <h2 class="">Servicios</h2>
        <div class="servicios-content container">
            <div class="servicio-1">
                <i class="fa-sharp fa-solid fa-hospital-user"></i>
                <h3 class="">Pediatria</h3>
            </div>

            <div class="servicio-1">
                <i class="fa-sharp fa-solid fa-stethoscope"></i>
                <h3 class="">ginecologia</h3>
            </div>

            <div class="servicio-1">
                <i class=" fa-solid fa-bed-pulse"></i>
                <h3 class="">Dermatologia</h3>
            </div>

            <div class="servicio-1">
                <i class="fa-solid fa-hospital"></i>
                <h3 class="">Cardiologia</h3>
            </div>
        </div>
    </main>

    <section class="formulario container">
        <form method="post" class="" autocomplete="off">
            <h2 class="">Agenda consulta</h2>
            <div class="input-group">
                <div class="input-container">
                    <input type="text" name="name" placeholder="Nombre y Apellido">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="input-container">
                    <input type="tel" name="phone" placeholder="Telefono Celular">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div class="input-container">
                    <input type="email" name="email" placeholder="correo@correo.com">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div class="input-container">
                    <textarea name="message" placeholder="Detalles de la consulta"></textarea>
                </div>

                <input type="submit" name="send" class="btn" onclick="myFunction()">
            </div>
        </form>
    </section>

    <footer class="footer">
        <div class="footer-content container">
            <div class="link">
                <a href="#" class="logo">Logo</a>
            </div>

            <div class="link">
                <ul>
                    <li> <a href="#" class="">Inicio</a> </li>
                    <li> <a href="#" class="">Nosotros</a> </li>
                    <li> <a href="#" class="">Servicios</a> </li>
                    <li> <a href="#" class="">Contacto</a> </li>
                </ul>
            </div>
        </div>
    </footer>

    <?php
       include("send.php");
    ?>

    <script>
        function myFunction() {
            window.location.href = "http://localhost/pagina"
        }
    </script>

</body>

</html>