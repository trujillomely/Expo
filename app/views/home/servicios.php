<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios | Arco Seguros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/servicios.css" rel="stylesheet">
    <style>
        /* ── Variables ── */
        :root {
            --bg:      #F8F6F3;
            --perla:   #E2DCDA;
            --siena:   #8C7B6E;
            --carbon:  #1C1C1E;
            --dorado:  #c9a96e;
            --white:   #FFFFFF;
            --muted:   #6b7280;
            --radius:  16px;
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { background: var(--bg); font-family: 'Jost', Inter, system-ui, sans-serif; margin: 0; }

        /* ═══════════════════════════════════════
           HERO — intro editorial
        ═══════════════════════════════════════ */
        .srv-hero {
            padding: 90px 0 64px;
            background: var(--bg);
        }
        .srv-hero-kicker {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--siena);
            margin-bottom: 14px;
        }
        .srv-hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.4rem);
            font-weight: 700;
            color: var(--carbon);
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .srv-hero h1 em {
            font-style: italic;
            font-weight: 700;
        }
        .srv-hero p {
            font-size: 0.97rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 420px;
        }

        /* ═══════════════════════════════════════
           CARDS GRID — Vida, Gastos, Autos, Hogar
        ═══════════════════════════════════════ */
        .srv-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding-bottom: 24px;
        }

        .srv-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            display: flex;
            gap: 0;
            min-height: 200px;
            box-shadow: 0 2px 12px rgba(28,28,30,.06);
            transition: box-shadow .25s, transform .25s;
        }
        .srv-card:hover {
            box-shadow: 0 8px 28px rgba(28,28,30,.12);
            transform: translateY(-3px);
        }

        /* Left text pane */
        .srv-card-body {
            flex: 1;
            padding: 28px 24px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .srv-card-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--carbon);
            font-size: 1rem;
            margin-bottom: 14px;
            flex-shrink: 0;
        }

        .srv-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--carbon);
            margin-bottom: 8px;
            line-height: 1.25;
        }

        .srv-card p {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.55;
            margin-bottom: 16px;
            flex: 1;
        }

        .srv-card-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px 0;
        }
        .srv-card-list li {
            font-size: 0.78rem;
            color: var(--muted);
            padding: 3px 0 3px 18px;
            position: relative;
            line-height: 1.4;
        }
        .srv-card-list li::before {
            content: '';
            position: absolute;
            left: 0; top: 9px;
            width: 7px; height: 7px;
            border-radius: 50%;
            border: 1.5px solid var(--siena);
        }

        .srv-btn {
            display: inline-block;
            border: 1.5px solid var(--carbon);
            color: var(--carbon);
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s, color .2s;
            align-self: flex-start;
        }
        .srv-btn:hover {
            background: var(--carbon);
            color: var(--white);
        }

        /* Right image pane */
        .srv-card-img {
            width: 155px;
            flex-shrink: 0;
            overflow: hidden;
        }
        .srv-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .4s;
        }
        .srv-card:hover .srv-card-img img { transform: scale(1.05); }

        /* ═══════════════════════════════════════
           EMPRESARIAL — featured wide card
        ═══════════════════════════════════════ */
        .srv-featured {
            border-radius: var(--radius);
            overflow: hidden;
            background: #7a6e60;  /* warm taupe matching mockup */
            color: #fff;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 240px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(28,28,30,.12);
        }

        .srv-featured-body {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .srv-featured-body h2 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .srv-featured-body p {
            font-size: 0.83rem;
            color: rgba(255,255,255,.78);
            line-height: 1.6;
            margin-bottom: 22px;
            flex: 1;
        }
        .srv-btn-light {
            display: inline-block;
            border: 1.5px solid rgba(255,255,255,.6);
            color: #fff;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s;
            align-self: flex-start;
        }
        .srv-btn-light:hover { background: rgba(255,255,255,.15); color: #fff; }

        .srv-featured-sub {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: rgba(255,255,255,.12);
        }
        .srv-sub-item {
            padding: 18px 20px;
            background: rgba(0,0,0,.18);
        }
        .srv-sub-item h4 {
            font-size: 0.82rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }
        .srv-sub-item p {
            font-size: 0.73rem;
            color: rgba(255,255,255,.65);
            margin: 0;
            line-height: 1.4;
        }

        /* ═══════════════════════════════════════
           TRUST BAND — "El valor de la tranquilidad"
        ═══════════════════════════════════════ */
        .srv-trust {
            background: #fff;
            padding: 72px 0 64px;
            text-align: center;
            border-top: 1px solid var(--perla);
            border-bottom: 1px solid var(--perla);
            margin-top: 16px;
        }
        .srv-trust-quote {
            font-size: clamp(1.5rem, 3.5vw, 2.2rem);
            font-style: italic;
            font-weight: 700;
            color: var(--carbon);
            margin-bottom: 56px;
        }
        .srv-trust-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            max-width: 780px;
            margin: 0 auto;
        }
        .srv-trust-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .srv-trust-icon {
            width: 48px; height: 48px;
            border: 1.5px solid var(--perla);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--carbon);
            font-size: 1.1rem;
            margin-bottom: 4px;
        }
        .srv-trust-item h4 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--carbon);
            margin: 0;
        }
        .srv-trust-item p {
            font-size: 0.78rem;
            color: var(--muted);
            line-height: 1.5;
            margin: 0;
        }

        /* ═══════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════ */
        @media (max-width: 900px) {
            .srv-grid { grid-template-columns: 1fr; }
            .srv-featured { grid-template-columns: 1fr; }
            .srv-featured-sub { grid-template-columns: 1fr 1fr; }
            .srv-trust-grid { grid-template-columns: 1fr; gap: 36px; }
        }
        @media (max-width: 600px) {
            .srv-card { flex-direction: column; }
            .srv-card-img { width: 100%; height: 180px; }
            .srv-featured-sub { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
    <?php include ROOT_PATH . '/app/views/layouts/navbar.php'; ?>

    <main>

        <!-- ═══ HERO ═══ -->
        <section class="srv-hero">
            <div class="container">
                <p class="srv-hero-kicker">Nuestras Soluciones</p>
                <h1>Protección diseñada para<br><em>trascender.</em></h1>
                <p>Descubre una gama de servicios curada bajo los más altos estándares de seguridad y confianza. En Arco Seguros, entendemos que cada patrimonio requiere un enfoque único y sofisticado.</p>
            </div>
        </section>

        <!-- ═══ CARDS GRID ═══ -->
        <section style="padding-bottom: 16px;">
            <div class="container">
                <div class="srv-grid">

                    <!-- Vida -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-heart-pulse"></i></div>
                                <h3>Vida</h3>
                                <p>Asegure el bienestar y la estabilidad financiera de quienes más ama. Nuestras pólizas de vida ofrecen una cobertura integral adaptada a sus planes a largo plazo.</p>
                                <ul class="srv-card-list">
                                    <li>Protección por fallecimiento e invalidez</li>
                                    <li>Opciones de ahorro y retiro</li>
                                    <li>Asesoría patrimonial personalizada</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1600210492493-0946911123ea?w=400&q=80"
                                 alt="Seguro de Vida">
                        </div>
                    </div>

                    <!-- Gastos Médicos -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-hospital"></i></div>
                                <h3>Gastos Médicos</h3>
                                <p>Acceso a la mejor red hospitalaria y especialistas de primer nivel, garantizando su tranquilidad ante cualquier imprevisto de salud.</p>
                                <ul class="srv-card-list">
                                    <li>Cobertura nacional e internacional</li>
                                    <li>Hospitalización y cirugías</li>
                                    <li>Medicamentos y rehabilitación</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=400&q=80"
                                 alt="Gastos Médicos">
                        </div>
                    </div>

                    <!-- Autos -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-car-front"></i></div>
                                <h3>Autos</h3>
                                <p>Protección total para su vehículo con asistencia vial premium y cobertura internacional para su total movilidad.</p>
                                <ul class="srv-card-list">
                                    <li>Daños propios y responsabilidad civil</li>
                                    <li>Asistencia vial 24/7</li>
                                    <li>Robo total y parcial</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1485291571150-772bcfc10da5?w=400&q=80"
                                 alt="Seguros de Auto">
                        </div>
                    </div>

                    <!-- Hogar -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-house-door"></i></div>
                                <h3>Hogar</h3>
                                <p>Blindamos su santuario personal contra robo, incendio y desastres naturales, incluyendo responsabilidad civil doméstica.</p>
                                <ul class="srv-card-list">
                                    <li>Incendio y desastres naturales</li>
                                    <li>Robo y daños por agua</li>
                                    <li>Responsabilidad civil familiar</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=400&q=80"
                                 alt="Seguros de Hogar">
                        </div>
                    </div>


                    <!-- Gastos Médicos Internacional -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-globe"></i></div>
                                <h3>Gastos Médicos Internacional</h3>
                                <p>Acceso a atención médica de calidad en cualquier parte del mundo, asegurando protección sin fronteras ante cualquier imprevisto o enfermedad grave.</p>
                                <ul class="srv-card-list">
                                    <li>Cobertura en más de 100 países</li>
                                    <li>Evacuación médica internacional</li>
                                    <li>Atención de emergencias 24/7</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1530973428-5bf2db2e4d71?w=400&q=80"
                                 alt="Gastos Médicos Internacional">
                        </div>
                    </div>

                    <!-- Seguros de Viaje -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-airplane"></i></div>
                                <h3>Seguros de Viaje</h3>
                                <p>Para que viajes tranquilo y protegido, ya sea por placer, negocios o estudios. Cobertura completa desde la salida hasta el regreso.</p>
                                <ul class="srv-card-list">
                                    <li>Emergencias médicas y repatriación</li>
                                    <li>Cancelación y pérdida de equipaje</li>
                                    <li>Asistencia legal en el extranjero</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=400&q=80"
                                 alt="Seguros de Viaje">
                        </div>
                    </div>

                    <!-- Accidentes Personales -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-bandaid"></i></div>
                                <h3>Accidentes Personales</h3>
                                <p>Protección para personas que desempeñan trabajos de alto riesgo o simplemente quieren mayor seguridad en su día a día.</p>
                                <ul class="srv-card-list">
                                    <li>Indemnización por invalidez temporal o permanente</li>
                                    <li>Gastos médicos por accidente</li>
                                    <li>Cobertura 24/7 en cualquier lugar</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&q=80"
                                 alt="Accidentes Personales">
                        </div>
                    </div>

                    <!-- Seguros para Niños -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-emoji-smile"></i></div>
                                <h3>Seguros para Niños</h3>
                                <p>Acceso rápido a atención médica de calidad para sus hijos menores de edad, con coberturas pensadas para cada etapa de su crecimiento.</p>
                                <ul class="srv-card-list">
                                    <li>Gastos médicos y hospitalización</li>
                                    <li>Accidentes escolares y deportivos</li>
                                    <li>Cobertura dental pediátrica</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=400&q=80"
                                 alt="Seguros para Niños">
                        </div>
                    </div>

                    <!-- Bienes Inmuebles -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-building"></i></div>
                                <h3>Bienes Inmuebles</h3>
                                <p>Proteja su hogar y pertenencias contra una amplia gama de riesgos, desde daños estructurales hasta responsabilidad civil frente a terceros.</p>
                                <ul class="srv-card-list">
                                    <li>Incendio, terremoto e inundación</li>
                                    <li>Robo con y sin violencia</li>
                                    <li>Responsabilidad civil propietario</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=400&q=80"
                                 alt="Bienes Inmuebles">
                        </div>
                    </div>

                    <!-- Empleados Domésticos -->
                    <div class="srv-card">
                        <div class="srv-card-body">
                            <div>
                                <div class="srv-card-icon"><i class="bi bi-people"></i></div>
                                <h3>Empleados Domésticos</h3>
                                <p>Brinde atención médica de calidad a sus colaboradores del hogar. Cumpla con sus obligaciones laborales y proteja a quienes cuidan de su familia.</p>
                                <ul class="srv-card-list">
                                    <li>Gastos médicos y hospitalización</li>
                                    <li>Accidentes de trabajo</li>
                                    <li>Indemnización por invalidez</li>
                                </ul>
                            </div>
                            <a href="?url=contacto" class="srv-btn">Solicitar información</a>
                        </div>
                        <div class="srv-card-img">
                            <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&q=80"
                                 alt="Empleados Domésticos">
                        </div>
                    </div>

                </div><!-- /srv-grid -->
            </div>
        </section>

        <!-- ═══ EMPRESARIAL FEATURED ═══ -->
        <section style="padding: 8px 0 32px;">
            <div class="container">
                <div class="srv-featured">

                    <!-- Left body -->
                    <div class="srv-featured-body">
                        <div>
                            <h2>Seguros<br>Empresariales</h2>
                            <p>Soluciones de riesgo corporativo para proteger la continuidad de su negocio, activos y capital humano con el respaldo de expertos globales.</p>
                        </div>
                        <a href="?url=contacto" class="srv-btn-light">Solicitar Información Corporativa</a>
                    </div>

                    <!-- Right sub-grid -->
                    <div class="srv-featured-sub">
                        <div class="srv-sub-item">
                            <h4>Ciberseguridad</h4>
                            <p>Protección digital avanzada</p>
                        </div>
                        <div class="srv-sub-item">
                            <h4>Flotillas</h4>
                            <p>Logística sin riesgos</p>
                        </div>
                        <div class="srv-sub-item">
                            <h4>RC Profesional</h4>
                            <p>Errores u omisiones</p>
                        </div>
                        <div class="srv-sub-item">
                            <h4>GMM Colectivo</h4>
                            <p>Cuida a todo tu equipo</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ═══ TRUST BAND ═══ -->
        <section class="srv-trust">
            <div class="container">
                <p class="srv-trust-quote">El valor de la tranquilidad.</p>
                <div class="srv-trust-grid">
                    <div class="srv-trust-item">
                        <div class="srv-trust-icon"><i class="bi bi-shield-check"></i></div>
                        <h4>Trato Humano</h4>
                        <p>Atención personalizada y empática en cada etapa de su póliza.</p>
                    </div>
                    <div class="srv-trust-item">
                        <div class="srv-trust-icon"><i class="bi bi-arrow-repeat"></i></div>
                        <h4>Gestión Ágil</h4>
                        <p>Procesos de reclamación simplificados y tecnología de vanguardia.</p>
                    </div>
                    <div class="srv-trust-item">
                        <div class="srv-trust-icon"><i class="bi bi-bank"></i></div>
                        <h4>Solidez Financiera</h4>
                        <p>Respaldo total de las instituciones financieras más importantes del país.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include ROOT_PATH . '/app/views/layouts/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>