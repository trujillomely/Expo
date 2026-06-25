<link rel="stylesheet" href="<?= URL ?>assets/css/navbar.css?v=12345">

<nav class="site-navbar navbar navbar-expand-lg">

    <div class="container nav-container">

        <a class="navbar-brand nav-logo" href="?url=home" aria-label="Arco Seguros">
            <img src="<?= URL ?>assets/img/logotipo-removebg-preview.png" alt="Arco Seguros">
        </a>

        <button class="navbar-toggler nav-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Abrir menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

        <ul class="navbar-nav nav-links">
                    <li class="nav-item">
                    <a class="nav-link" href="?url=acerca-de">
                        Nosotros
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="?url=aseguradoras">
                        Aseguradoras
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="?url=contacto">
                        Contacto
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="?url=servicios">
                        Seguros
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-login" href="?url=login">
                        Login
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>
