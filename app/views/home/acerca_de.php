<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros | Arco Seguros</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/about.css" rel="stylesheet">
</head>

<body>

    <?php include ROOT_PATH . '/app/views/layouts/navbar.php'; ?>

    <main>

        <!-- HERO -->
        <section class="page-hero">
            <div class="hero-overlay"></div>
            <div class="container position-relative">
                <p class="page-kicker">Nuestra identidad</p>
                <h1 class="page-title">
                    Más de tres décadas<br>custodiando su tranquilidad.
                </h1>
                <p class="page-lead"><em>El respaldo que tu futuro merece</em></p>
            </div>
        </section>

        <!-- MISIÓN Y VISIÓN -->
        <section class="section-space">
            <div class="container">
                <div class="row g-4">

                    <div class="col-lg-6">
                        <div class="mv-card">
                            <div class="mv-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.955 11.955 0 003 10c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.249-8.25-3.286z"/>
                                </svg>
                            </div>
                            <h2 class="mv-title">Nuestra Misión</h2>
                            <p class="mv-text">
                                Brindar a nuestros asegurados una experiencia concreta, ágil y transparente, poniendo a su disposición herramientas digitales, formularios accesibles y un directorio de servicios confiable que les permita resolver cualquier necesidad con rapidez y seguridad.
                            </p>
                            <a href="#" class="mv-link">COMPROMISO TOTAL</a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mv-card">
                            <div class="mv-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h2 class="mv-title">Nuestra Visión</h2>
                            <p class="mv-text">
                                Ser el corredor de seguros de referencia en la región, reconocido por transformar la experiencia del asegurado a través de tecnología accesible, servicios integrados y un acompañamiento cercano que inspira confianza en cada etapa de la vida.
                            </p>
                            <a href="#" class="mv-link">FUTURO ASEGURADO</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- HISTORIA -->
        <section class="section-space historia-section">
            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-5">
                        <div class="historia-img-wrap">
                            <img src="<?= URL ?>assets/img/Proyecto nuevo (2).png" alt="Oficinas Arco Seguros">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <h2 class="historia-title">Nuestra Historia</h2>

                        <p class="historia-copy">
                            Arco Seguros nació con la idea de brindar tranquilidad y protección a las personas y empresas. Con el tiempo, pasamos de ser una firma consultora local a convertirnos en una empresa reconocida por su confianza y solidez financiera.
                        </p>
                        <p class="historia-copy">
                            Nuestra experiencia se refleja en las familias y negocios que hoy se sienten seguros al contar con nuestro respaldo frente a los retos e imprevistos del futuro.
                        </p>
                        <p class="historia-copy">
                            Para nosotros, cada póliza representa mucho más que un servicio: es el compromiso de proteger el patrimonio, los sueños y la tranquilidad de nuestros clientes. Esta visión cercana y humana es lo que nos impulsa a seguir creciendo e innovando cada día.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- VALORES -->
        <section class="section-space valores-section">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="block-title">Nuestros Valores</h2>
                    <div class="title-rule"></div>
                </div>

                <div class="row g-4 justify-content-center">

                    <div class="col-md-4">
                        <div class="valor-card">
                            <div class="valor-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h3 class="valor-name">Accesibilidad</h3>
                            <p class="valor-copy">Trámites y servicios disponibles en cualquier momento, desde cualquier lugar.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="valor-card">
                            <div class="valor-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                                </svg>
                            </div>
                            <h3 class="valor-name">Confianza</h3>
                            <p class="valor-copy">Información verificada y herramientas confiables para que siempre sepas adónde acudir.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="valor-card">
                            <div class="valor-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                                </svg>
                            </div>
                            <h3 class="valor-name">Eficiencia</h3>
                            <p class="valor-copy">Todo organizado para que encuentres lo que necesitas en segundos, sin complicaciones.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- EQUIPO -->
        <section class="section-space equipo-section">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="block-title">Nuestro Equipo</h2>
                    <div class="title-rule"></div>
                    <p class="block-lead">Profesionales comprometidos con su seguridad, aportando décadas de experiencia combinada en el sector asegurador.</p>
                </div>

                <!-- Fila 1: 4 miembros principales -->
                <div class="row g-3 mb-3">

                    <div class="col-6 col-md-3">
                        <div class="team-card">
                            <div class="team-photo-wrap">
                                <div class="team-photo-placeholder">AL</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">DIRECTOR GENERAL</p>
                                <h3 class="team-name">Adriana Lima</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="team-card">
                            <div class="team-photo-wrap">
                                <div class="team-photo-placeholder">MF</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">DIR. RIESGOS</p>
                                <h3 class="team-name">Megan Fox</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="team-card">
                            <div class="team-photo-wrap">
                                <div class="team-photo-placeholder">GB</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">ASESOR PATRIMONIAL</p>
                                <h3 class="team-name">Gisele Bündchen</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="team-card">
                            <div class="team-photo-wrap">
                                <div class="team-photo-placeholder">LM</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">CONSULTOR</p>
                                <h3 class="team-name">Leo Messi</h3>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Fila 2: 3 miembros -->
                <div class="row g-3 justify-content-center">

                    <div class="col-6 col-md-3">
                        <div class="team-card team-card--wide">
                            <div class="team-photo-wrap team-photo-wrap--wide">
                                <div class="team-photo-placeholder">CV</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">ANALISTA FINANCIERO</p>
                                <h3 class="team-name">Carmen Villalobos</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="team-card team-card--wide">
                            <div class="team-photo-wrap team-photo-wrap--wide">
                                <div class="team-photo-placeholder">LR</div>
                            </div>
                            <div class="team-info">
                                <p class="team-role">ATENCIÓN VIP</p>
                                <h3 class="team-name">Lucia Rivas</h3>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- ÚNETE AL EQUIPO -->
        <section class="join-section">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="join-title">Únete a nuestro equipo</h2>
                        <p class="join-copy">Buscamos mentes apasionadas por la protección y la excelencia en el servicio. Crece profesionalmente en un entorno de integridad y vanguardia.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="#" class="btn btn-join">Ver vacantes</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA ALIADO -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-inner">
                    <h2 class="cta-title">Permítanos ser su aliado estratégico.</h2>
                    <p class="cta-copy">Descubra cómo podemos diseñar una estrategia de protección a la medida de su patrimonio y sus ambiciones.</p>
                    <div class="cta-buttons">
                        <a href="?url=contacto" class="btn btn-cta-outline">Hablar con un Asesor</a>
                        <a href="?url=servicios" class="btn btn-cta-fill">Nuestros Servicios</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include ROOT_PATH . '/app/views/layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
