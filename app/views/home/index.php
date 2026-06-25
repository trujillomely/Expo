<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | Arco Seguros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/home.css" rel="stylesheet">
</head>

<body>
    <?php include ROOT_PATH . '/app/views/layouts/navbar.php'; ?>

<main>

    <section class="hero-section">
        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-7">
                    <div class="hero-content">

                        <span class="hero-badge">
                            Protección y confianza
                        </span>

                        <h1 class="hero-title">
                            El respaldo que tu futuro merece
                        </h1>

                        <p class="hero-copy">
                            En Arco Seguros protegemos lo que más valoras mediante
                            soluciones personalizadas para tu familia, patrimonio
                            y proyectos.
                        </p>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="?url=login" class="btn btn-arco">
                                Solicitar cotización
                            </a>

                            <a href="#servicios" class="btn btn-outline-custom">
                                Ver servicios
                            </a>
                        </div>

                    </div>
                </div>

                <div class="col-lg-5">

                    <div class="hero-box">

                        <h3>
                            Protección Premium
                        </h3>

                        <p>
                            Planes diseñados para cada etapa de tu vida con
                            atención personalizada y respaldo inmediato.
                        </p>

                        <ul class="hero-list">
                            <li>Atención 24/7</li>
                            <li>Cobertura nacional</li>
                            <li>Planes flexibles</li>
                        </ul>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="section-space" id="compromiso">

        <div class="container">

            <div class="promise-panel">

                <div class="row align-items-center g-5">

                    <div class="col-lg-6">

                        <p class="section-kicker">
                            Compromiso con tu tranquilidad
                        </p>

                        <h2 class="section-title">
                            Planes pensados para tu vida, no para una plantilla.
                        </h2>

                    </div>

                    <div class="col-lg-6">

                        <p class="section-copy">
                            Nuestro equipo analiza tus necesidades para brindarte
                            soluciones que realmente protejan lo que más te importa.
                        </p>

                        <ul class="feature-list">
                            <li>Atención personalizada 24/7</li>
                            <li>Proceso rápido y transparente</li>
                            <li>Planes accesibles y flexibles</li>
                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="section-space pt-0" id="servicios">

        <div class="container">

            <div class="text-center mb-5">

                <p class="section-kicker">
                    Nuestros servicios
                </p>

                <h2 class="section-title">
                    Cobertura integral para cada aspecto de tu vida
                </h2>

            </div>

            <div class="row g-4">

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">AU</div>
                        <h3>Seguros de Auto</h3>
                        <p>
                            Protección completa para tu vehículo y asistencia vial.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">HG</div>
                        <h3>Seguros de Hogar</h3>
                        <p>
                            Protección contra robos, daños y eventos imprevistos.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">VD</div>
                        <h3>Seguros de Vida</h3>
                        <p>
                            Respaldo financiero para tu familia y seres queridos.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">SL</div>
                        <h3>Seguros de Salud</h3>
                        <p>
                            Atención médica con cobertura hospitalaria completa.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">VJ</div>
                        <h3>Seguros de Viaje</h3>
                        <p>
                            Viaja tranquilo con asistencia y protección internacional.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

                <div class="col-md-6 col-xl-4">
                    <article class="service-card">
                        <div class="service-icon">EM</div>
                        <h3>Seguros Empresariales</h3>
                        <p>
                            Protección integral para negocios y empresas.
                        </p>
                        <a href="#" class="service-link">
                            Más información
                        </a>
                    </article>
                </div>

            </div>

        </div>

    </section>

    <section class="cta-section text-center">

        <div class="container">

            <h2 class="section-title text-white">
                ¿Listo para proteger tu futuro?
            </h2>

            <p>
                Solicita una cotización personalizada y recibe asesoría profesional.
            </p>

            <a href="?url=login" class="btn btn-arco">
                Solicitar cotización gratuita
            </a>

        </div>

    </section>

</main>
```


    <?php include ROOT_PATH . '/app/views/layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
