<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aseguradoras | Arco Seguros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/pages.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/aseguradoras.css" rel="stylesheet">
</head>
<body>
    <?php include ROOT_PATH . '/app/views/layouts/navbar.php'; ?>

    <main>

        <!-- HERO -->
        <section class="dir-hero">
            <div class="container text-center">
                <span class="dir-kicker">Alianzas Estratégicas</span>
                <h1 class="dir-title">Directorio de Aseguradoras</h1>
                <p class="dir-quote">"El respaldo que tu futuro merece"</p>
            </div>
        </section>

        <!-- GRID DE TARJETAS -->
        <section class="dir-section">
            <div class="container">
                <div class="dir-grid">

                    <!-- Aseguradora General -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/Aseguradora General.png" alt="Aseguradora General" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-general" style="display:none"><span>AG</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Aseguradora General</h3>
                            <p class="dir-card-slogan">TODO EL RESPALDO SIN EXCUSAS</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.aseguradorageneral.com/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="tel:+50222107474" class="dir-link">
                                <span>2210-7474</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- El Roble -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/El-Roble.png" alt="El Roble" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-roble" style="display:none"><span>El Roble</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Seguros El Roble</h3>
                            <p class="dir-card-slogan">ASEGURA LO QUE MÁS QUIERES</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.elroble.com/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="tel:1797" class="dir-link">
                                <span>Emergencias: 1797</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Seguros G&T -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/G&T.png" alt="Seguros G&T" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-gt" style="display:none"><span>G&amp;T</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Seguros G&amp;T</h3>
                            <p class="dir-card-slogan">SOLUCIONES PARA TU FUTURO</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.segurosgt.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.segurosgt.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Portal clientes</span><i class="bi bi-person-circle"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Ficohsa Seguros -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/Ficohsa_logo.png" alt="Ficohsa" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-ficohsa" style="display:none"><span>Ficohsa</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Ficohsa Seguros</h3>
                            <p class="dir-card-slogan">SEGURIDAD PARA TI Y TU FAMILIA</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.ficohsaseguros.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.ficohsaseguros.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Portal asegurados</span><i class="bi bi-person-circle"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Pan-American Life -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/Pan American.png" alt="Pan American Life" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-palig" style="display:none"><span>PALIG</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Pan-American Life</h3>
                            <p class="dir-card-slogan">VIDA Y SALUD INTERNACIONAL</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.palig.com/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.palig.com/es/contactenos" target="_blank" rel="noopener" class="dir-link">
                                <span>Contáctanos</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Seguros Universales -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/Seguros Universales.png" alt="Seguros Universales" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-universales" style="display:none"><span>UNI</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Seguros Universales</h3>
                            <p class="dir-card-slogan">PROTECCIÓN PARA TU GENERACIÓN</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.universales.com/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="tel:1789" class="dir-link">
                                <span>PBX: 1789</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- ASSA -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/ASSA.png" alt=" ASSA" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-assa" style="display:none"><span>ASSA</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">ASSA el león azulado</h3>
                            <p class="dir-card-slogan">SEGUROS PARA TODA LA VIDA</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.assanet.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="tel:+50224220772" class="dir-link">
                                <span>2422-0772</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>
                    
                    <!-- MAPFRE -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/mapfre1.png" alt="MAPFRE" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-mapfre" style="display:none"><span>MAPFRE</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">MAPFRE Seguros</h3>
                            <p class="dir-card-slogan">TU ASEGURADORA DE CONFIANZA</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.mapfre.com/seguros-guatemala/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.mapfre.com/seguros-guatemala/contacto/" target="_blank" rel="noopener" class="dir-link">
                                <span>Contacto</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Seguros BAM Agromercantil -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/segurosbam.png" alt="Seguros BAM" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-bam" style="display:none"><span>BAM</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Seguros Agromercantil BAM</h3>
                            <p class="dir-card-slogan">PROTECCIÓN FINANCIERA INTEGRAL</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.bam.com.gt/seguros-agromercantil/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.bam.com.gt/seguros-agromercantil/" target="_blank" rel="noopener" class="dir-link">
                                <span>Ver seguros</span><i class="bi bi-shield-check"></i>
                            </a>
                        </div>
                    </article>

                    <!-- BMI -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/bmi.png" alt="Seguros BMI" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-bmi" style="display:none"><span>BMI</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">BMI Seguros</h3>
                            <p class="dir-card-slogan">ASEGURANDO FAMILIAS EN EL MUNDO</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.bmicos.com/guatemala/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.bmicos.com/guatemala/" target="_blank" rel="noopener" class="dir-link">
                                <span>Ver planes</span><i class="bi bi-heart-pulse"></i>
                            </a>
                        </div>
                    </article>

                    <!-- Bupa -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/bupa-seguros.png" alt="Seguros BUPA" class="dir-logo-img">

                            <div class="dir-logo-box dir-logo-bupa" style="display:none"><span>Bupa</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">Bupa Guatemala</h3>
                            <p class="dir-card-slogan">SALUD GLOBAL SIN LÍMITES</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.bupasalud.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.bupasalud.com.gt/individuos/seguros-de-salud" target="_blank" rel="noopener" class="dir-link">
                                <span>Ver planes</span><i class="bi bi-heart-pulse"></i>
                            </a>
                        </div>
                    </article>

                    <!-- La Ceiba -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/La ceiba.png" alt="La Ceiba" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-ceiba" style="display:none"><span>La Ceiba</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">La Ceiba Aseguradora</h3>
                            <p class="dir-card-slogan">RAÍCES FUERTES, PROTECCIÓN SÓLIDA</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.aceiba.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Sitio oficial</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.aceiba.com.gt/" target="_blank" rel="noopener" class="dir-link">
                                <span>Contáctanos</span><i class="bi bi-telephone"></i>
                            </a>
                        </div>
                    </article>

                    <!-- PSM Internacional -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/LOGOS-PSM-INTERNACIONAL-COLOR.png" alt="PSM Internacional" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-psm" style="display:none"><span>PSM</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">PSM Internacional</h3>
                            <p class="dir-card-slogan">GASTOS MÉDICOS CON COBERTURA GLOBAL</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.aseguradorageneral.com/productos/psm-internacional" target="_blank" rel="noopener" class="dir-link">
                                <span>Ver plan</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.aseguradorageneral.com/contactenos" target="_blank" rel="noopener" class="dir-link">
                                <span>Solicitar info</span><i class="bi bi-envelope"></i>
                            </a>
                        </div>
                    </article>

                    <!-- PSM Global -->
                    <article class="dir-card">
                        <div class="dir-card-logo">
                            <img src="<?= URL ?>assets/img/LOGOS-PSM-GLOBAL-COLOR.png" alt="PSM Global" class="dir-logo-img">
                            <div class="dir-logo-box dir-logo-psmg" style="display:none"><span>PSM Global</span></div>
                        </div>
                        <div class="dir-card-body">
                            <h3 class="dir-card-name">PSM Global</h3>
                            <p class="dir-card-slogan">PROTECCIÓN MÉDICA MUNDIAL</p>
                        </div>
                        <div class="dir-card-links">
                            <a href="https://www.aseguradorageneral.com/productos/psm-internacional" target="_blank" rel="noopener" class="dir-link">
                                <span>Ver plan</span><i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="https://www.aseguradorageneral.com/contactenos" target="_blank" rel="noopener" class="dir-link">
                                <span>Solicitar info</span><i class="bi bi-envelope"></i>
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>
          <!-- CAROUSEL DE SERVICIOS -->
        <section class="srv-carousel-section">
            <div class="container">
                <div class="srv-carousel-header">
                    <div>
                        <p class="srv-carousel-kicker">Nuestras Soluciones</p>
                        <h2 class="srv-carousel-title">Coberturas para cada etapa de tu vida</h2>
                    </div>
                    <a href="?url=servicios" class="srv-carousel-all">
                        Ver todos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
 
                <div class="srv-track-wrap">
                    <!-- Prev -->
                    <button class="srv-arrow srv-arrow-prev" id="srvPrev" aria-label="Anterior">
                        <i class="bi bi-chevron-left"></i>
                    </button>
 
                    <div class="srv-track-viewport">
                        <div class="srv-track" id="srvTrack">
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-heart-pulse"></i></div>
                                <h3>Vida</h3>
                                <p>Protección financiera para tu familia con planes adaptados a tus metas a largo plazo.</p>
                                <ul>
                                    <li>Fallecimiento e invalidez</li>
                                    <li>Opciones de ahorro y retiro</li>
                                    <li>Asesoría patrimonial</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-hospital"></i></div>
                                <h3>Gastos Médicos</h3>
                                <p>Acceso a la mejor red hospitalaria y especialistas de primer nivel ante cualquier imprevisto.</p>
                                <ul>
                                    <li>Cobertura nacional e internacional</li>
                                    <li>Hospitalización y cirugías</li>
                                    <li>Medicamentos y rehabilitación</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-globe"></i></div>
                                <h3>Gastos Médicos Internacional</h3>
                                <p>Atención de calidad en cualquier parte del mundo, sin fronteras ante emergencias graves.</p>
                                <ul>
                                    <li>Cobertura en +100 países</li>
                                    <li>Evacuación médica</li>
                                    <li>Emergencias 24/7</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-car-front"></i></div>
                                <h3>Autos</h3>
                                <p>Protección total para tu vehículo con asistencia vial premium y cobertura sin límites.</p>
                                <ul>
                                    <li>Daños propios y responsabilidad civil</li>
                                    <li>Asistencia vial 24/7</li>
                                    <li>Robo total y parcial</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-house-door"></i></div>
                                <h3>Hogar</h3>
                                <p>Blindamos tu propiedad contra robo, incendio y desastres, con responsabilidad civil doméstica.</p>
                                <ul>
                                    <li>Incendio y desastres naturales</li>
                                    <li>Robo y daños por agua</li>
                                    <li>Responsabilidad civil familiar</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-airplane"></i></div>
                                <h3>Seguros de Viaje</h3>
                                <p>Viaja tranquilo por placer, negocios o estudios con cobertura completa desde la salida hasta el regreso.</p>
                                <ul>
                                    <li>Emergencias médicas y repatriación</li>
                                    <li>Cancelación y pérdida de equipaje</li>
                                    <li>Asistencia legal en el extranjero</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-bandaid"></i></div>
                                <h3>Accidentes Personales</h3>
                                <p>Protección para personas con trabajos de alto riesgo o que desean mayor seguridad diaria.</p>
                                <ul>
                                    <li>Invalidez temporal o permanente</li>
                                    <li>Gastos médicos por accidente</li>
                                    <li>Cobertura 24/7</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-emoji-smile"></i></div>
                                <h3>Seguros para Niños</h3>
                                <p>Atención médica de calidad para tus hijos con coberturas pensadas para cada etapa de su crecimiento.</p>
                                <ul>
                                    <li>Gastos médicos y hospitalización</li>
                                    <li>Accidentes escolares y deportivos</li>
                                    <li>Cobertura dental pediátrica</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-building"></i></div>
                                <h3>Bienes Inmuebles</h3>
                                <p>Protege tu propiedad y pertenencias contra una amplia gama de riesgos estructurales y civiles.</p>
                                <ul>
                                    <li>Incendio, terremoto e inundación</li>
                                    <li>Robo con y sin violencia</li>
                                    <li>Responsabilidad civil propietario</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide">
                                <div class="srv-slide-icon"><i class="bi bi-people"></i></div>
                                <h3>Empleados Domésticos</h3>
                                <p>Brinda atención médica a tus colaboradores del hogar y cumple tus obligaciones laborales.</p>
                                <ul>
                                    <li>Gastos médicos y hospitalización</li>
                                    <li>Accidentes de trabajo</li>
                                    <li>Indemnización por invalidez</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn">Solicitar info</a>
                            </div>
 
                            <div class="srv-slide srv-slide-empresarial">
                                <div class="srv-slide-icon"><i class="bi bi-briefcase"></i></div>
                                <h3>Seguros Empresariales</h3>
                                <p>Soluciones corporativas para proteger activos, capital humano y la continuidad de tu negocio.</p>
                                <ul>
                                    <li>Ciberseguridad y flotillas</li>
                                    <li>RC Profesional y GMM Colectivo</li>
                                    <li>Fianzas y cauciones</li>
                                </ul>
                                <a href="?url=contacto" class="srv-slide-btn srv-slide-btn-light">Solicitar info corporativa</a>
                            </div>
 
                        </div><!-- /srv-track -->
                    </div><!-- /viewport -->
 
                    <!-- Next -->
                    <button class="srv-arrow srv-arrow-next" id="srvNext" aria-label="Siguiente">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div><!-- /track-wrap -->
 
                <!-- Dots -->
                <div class="srv-dots" id="srvDots"></div>
 
            </div>
        </section>
 
        <style>
        /* ── Carousel Section ── */
        .srv-carousel-section {
            padding: 72px 0 64px;
            background: #F8F6F3;
        }
 
        .srv-carousel-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 36px;
            gap: 16px;
        }
 
        .srv-carousel-kicker {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #8C7B6E;
            margin-bottom: 6px;
        }
 
        .srv-carousel-title {
            font-size: clamp(1.4rem, 3vw, 1.9rem);
            font-weight: 700;
            color: #1C1C1E;
            margin: 0;
            line-height: 1.2;
        }
 
        .srv-carousel-all {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.83rem;
            font-weight: 600;
            color: #1C1C1E;
            text-decoration: none;
            border: 1.5px solid #E2DCDA;
            border-radius: 8px;
            padding: 8px 16px;
            white-space: nowrap;
            flex-shrink: 0;
            transition: border-color .2s, background .2s;
        }
        .srv-carousel-all:hover {
            background: #1C1C1E;
            color: #fff;
            border-color: #1C1C1E;
        }
 
        /* ── Track wrapper ── */
        .srv-track-wrap {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
        }
 
        .srv-track-viewport {
            overflow: hidden;
            flex: 1;
            border-radius: 16px;
        }
 
        .srv-track {
            display: flex;
            gap: 16px;
            transition: transform .45s cubic-bezier(.4,0,.2,1);
            will-change: transform;
        }
 
        /* ── Slide card ── */
        .srv-slide {
            background: #fff;
            border-radius: 16px;
            padding: 28px 24px 24px;
            min-width: 240px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: 0 2px 12px rgba(28,28,30,.06);
            border: 1.5px solid #F1EBE1;
            transition: box-shadow .25s, transform .25s;
        }
        .srv-slide:hover {
            box-shadow: 0 8px 28px rgba(28,28,30,.11);
            transform: translateY(-3px);
        }
 
        .srv-slide-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: #F8F6F3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #1C1C1E;
            flex-shrink: 0;
        }
 
        .srv-slide h3 {
            font-size: 0.97rem;
            font-weight: 700;
            color: #1C1C1E;
            margin: 0;
            line-height: 1.25;
        }
 
        .srv-slide p {
            font-size: 0.8rem;
            color: #6b7280;
            line-height: 1.55;
            margin: 0;
            flex: 1;
        }
 
        .srv-slide ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
 
        .srv-slide ul li {
            font-size: 0.75rem;
            color: #8C7B6E;
            padding-left: 14px;
            position: relative;
            line-height: 1.4;
        }
        .srv-slide ul li::before {
            content: '';
            position: absolute;
            left: 0; top: 7px;
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #8C7B6E;
        }
 
        .srv-slide-btn {
            display: inline-block;
            margin-top: 4px;
            border: 1.5px solid #1C1C1E;
            color: #1C1C1E;
            border-radius: 7px;
            padding: 7px 14px;
            font-size: 0.77rem;
            font-weight: 600;
            text-decoration: none;
            align-self: flex-start;
            transition: background .2s, color .2s;
        }
        .srv-slide-btn:hover {
            background: #1C1C1E;
            color: #fff;
        }
 
        /* Empresarial card — dark variant */
        .srv-slide-empresarial {
            background: #3d3530;
            border-color: #3d3530;
        }
        .srv-slide-empresarial h3,
        .srv-slide-empresarial p { color: #fff; }
        .srv-slide-empresarial ul li { color: rgba(255,255,255,.7); }
        .srv-slide-empresarial ul li::before { background: rgba(255,255,255,.5); }
        .srv-slide-empresarial .srv-slide-icon {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        .srv-slide-btn-light {
            border-color: rgba(255,255,255,.5) !important;
            color: #fff !important;
        }
        .srv-slide-btn-light:hover {
            background: rgba(255,255,255,.15) !important;
            color: #fff !important;
        }
 
        /* ── Arrows ── */
        .srv-arrow {
            width: 40px; height: 40px;
            border-radius: 50%;
            border: 1.5px solid #E2DCDA;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #1C1C1E;
            font-size: 0.9rem;
            flex-shrink: 0;
            transition: background .2s, border-color .2s, transform .15s;
            z-index: 2;
        }
        .srv-arrow:hover {
            background: #1C1C1E;
            border-color: #1C1C1E;
            color: #fff;
        }
        .srv-arrow:disabled {
            opacity: .35;
            cursor: default;
        }
 
        /* ── Dots ── */
        .srv-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
        }
        .srv-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #E2DCDA;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: background .2s, transform .2s;
        }
        .srv-dot.active {
            background: #1C1C1E;
            transform: scale(1.4);
        }
 
        @media (max-width: 768px) {
            .srv-carousel-header { flex-direction: column; align-items: flex-start; }
            .srv-slide { min-width: 200px; }
            .srv-arrow { width: 34px; height: 34px; }
        }
        </style>
 
        <script>
        (function(){
            const track    = document.getElementById('srvTrack');
            const slides   = track.querySelectorAll('.srv-slide');
            const dotsWrap = document.getElementById('srvDots');
            const btnPrev  = document.getElementById('srvPrev');
            const btnNext  = document.getElementById('srvNext');
 
            const GAP = 16;
            let current = 0;
 
            // How many slides visible at once
            function visibleCount() {
                const vpW = track.parentElement.offsetWidth;
                if (vpW < 480)  return 1;
                if (vpW < 768)  return 2;
                if (vpW < 1100) return 3;
                return 4;
            }
 
            const total = slides.length;
 
            // Build dots
            slides.forEach((_, i) => {
                const d = document.createElement('button');
                d.className = 'srv-dot' + (i === 0 ? ' active' : '');
                d.setAttribute('aria-label', 'Ir a slide ' + (i+1));
                d.addEventListener('click', () => goTo(i));
                dotsWrap.appendChild(d);
            });
 
            function goTo(idx) {
                const vc   = visibleCount();
                const max  = Math.max(0, total - vc);
                current    = Math.min(Math.max(idx, 0), max);
 
                const slideW = slides[0].offsetWidth + GAP;
                track.style.transform = `translateX(-${current * slideW}px)`;
 
                // Update dots
                dotsWrap.querySelectorAll('.srv-dot').forEach((d, i) => {
                    d.classList.toggle('active', i === current);
                });
 
                // Update arrows
                btnPrev.disabled = current === 0;
                btnNext.disabled = current >= max;
            }
 
            btnPrev.addEventListener('click', () => goTo(current - 1));
            btnNext.addEventListener('click', () => goTo(current + 1));
 
            // Recalc on resize
            window.addEventListener('resize', () => goTo(current));
 
            // Auto-play
            let timer = setInterval(() => {
                const vc  = visibleCount();
                const max = Math.max(0, total - vc);
                goTo(current < max ? current + 1 : 0);
            }, 4000);
 
            track.parentElement.addEventListener('mouseenter', () => clearInterval(timer));
            track.parentElement.addEventListener('mouseleave', () => {
                timer = setInterval(() => {
                    const vc  = visibleCount();
                    const max = Math.max(0, total - vc);
                    goTo(current < max ? current + 1 : 0);
                }, 4000);
            });
 
            // Touch / swipe
            let startX = 0;
            track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, {passive:true});
            track.addEventListener('touchend',   e => {
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) goTo(diff > 0 ? current + 1 : current - 1);
            });
 
            goTo(0);
        })();
        </script>
 
        <!-- CTA -->
        <section class="dir-cta">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2 class="section-title">Te ayudamos a comparar sin confusión</h2>
                        <p class="section-copy mb-0">
                            Revisamos sumas aseguradas, deducibles, exclusiones, tiempos de respuesta y redes de atención para recomendar la opción que mejor se adapta a tus necesidades.
                        </p>
                    </div>
                    <div class="col-lg-5 text-lg-end">
                        <a href="?url=contacto" class="btn btn-arco">Solicitar asesoría</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include ROOT_PATH . '/app/views/layouts/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
