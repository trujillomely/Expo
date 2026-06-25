<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Arco Seguros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= URL ?>assets/css/pages.css" rel="stylesheet">
    <style>
        :root {
            --arco-bg:     #F8F6F3;
            --arco-siena:  #8C7B6E;
            --arco-carbon: #1C1C1E;
            --arco-dorado: #c9a96e;
            --arco-perla:  #E2DCDA;
            --arco-card:   #FFFFFF;
        }

        body { background: var(--arco-bg); }

        /* ── Hero ── */
        .contact-hero { padding: 80px 0 60px; }
        .contact-hero h1 {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 700;
            color: var(--arco-carbon);
            line-height: 1.15;
            margin-bottom: 12px;
        }
        .contact-hero p {
            font-size: 1rem;
            color: var(--arco-siena);
            max-width: 480px;
            line-height: 1.6;
        }

        /* ── Two-column layout ── */
        .contact-two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: start;
            padding-bottom: 80px;
        }

        /* ── Left: info ── */
        .contact-info-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--arco-carbon);
            margin-bottom: 24px;
        }

        .contact-info-list {
            list-style: none;
            padding: 0;
            margin: 0 0 28px 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .contact-info-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .ci-icon {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1.5px solid var(--arco-perla);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--arco-siena);
            font-size: 0.95rem;
        }

        .ci-body { padding-top: 2px; }

        .ci-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--arco-siena);
            margin-bottom: 2px;
        }

        .ci-value {
            font-size: 0.9rem;
            color: var(--arco-carbon);
            line-height: 1.4;
        }

        .contact-link {
            color: var(--arco-carbon);
            text-decoration: none;
            transition: color .2s;
        }
        .contact-link:hover {
            color: var(--arco-siena);
            text-decoration: underline;
        }

        /* ── Map block ── */
        .contact-map {
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            height: 200px;
            width: 100%;
        }

        .contact-map iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        .contact-map-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(6px);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--arco-carbon);
            display: flex;
            align-items: center;
            gap: 5px;
            pointer-events: none;
        }

        .contact-map-badge i { color: #e53e3e; font-size: 0.8rem; }

        /* ── Right: Form card ── */
        .contact-form-card {
            background: var(--arco-card);
            border-radius: 20px;
            padding: 36px 32px 32px;
            box-shadow: 0 4px 24px rgba(28,28,30,.07);
        }

        .contact-form-card h2 {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--arco-carbon);
            margin-bottom: 24px;
        }

        .cf-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .cf-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 14px;
        }

        .cf-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--arco-carbon);
            letter-spacing: .2px;
        }

        .cf-input, .cf-select, .cf-textarea {
            width: 100%;
            border: 1.5px solid var(--arco-perla);
            border-radius: 8px;
            padding: 9px 13px;
            font-size: 0.88rem;
            color: var(--arco-carbon);
            background: #fff;
            outline: none;
            transition: border-color .2s;
            font-family: inherit;
        }

        .cf-input::placeholder, .cf-textarea::placeholder { color: #b0a49e; }

        .cf-input:focus, .cf-select:focus, .cf-textarea:focus {
            border-color: var(--arco-siena);
        }

        .cf-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238C7B6E' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
            cursor: pointer;
        }

        .cf-textarea { resize: none; height: 100px; }

        .cf-checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .cf-checkbox-row input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--arco-siena);
            flex-shrink: 0;
            cursor: pointer;
        }

        .cf-checkbox-row label { font-size: 0.8rem; color: var(--arco-siena); cursor: pointer; }

        .cf-submit {
            background: var(--arco-carbon);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px 24px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .2s, transform .15s;
        }

        .cf-submit:hover { background: #2d2d2f; transform: translateY(-1px); }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .contact-two-col { grid-template-columns: 1fr; gap: 36px; }
        }

        @media (max-width: 600px) {
            .cf-grid-2 { grid-template-columns: 1fr; }
            .contact-form-card { padding: 24px 18px; }
        }
    </style>
</head>

<body>
    <?php include ROOT_PATH . '/app/views/layouts/navbar.php'; ?>

    <main>
        <div class="container">

            <!-- Hero -->
            <div class="contact-hero">
                <h1>Contáctanos</h1>
                <p>El respaldo que tu futuro merece comienza con una conversación. Estamos aquí para escucharte.</p>
            </div>

            <!-- Two-column layout -->
            <div class="contact-two-col">

                <!-- ══ LEFT: Información de oficina + mapa ══ -->
                <div class="contact-left">

                    <p class="contact-info-title">Nuestra Oficina</p>

                    <ul class="contact-info-list">
                        <li>
                            <span class="ci-icon"><i class="bi bi-geo-alt"></i></span>
                            <div class="ci-body">
                                <p class="ci-label">Dirección</p>
                                <p class="ci-value">12 calle 14-15, Boulevard Rafael Landívar 10-05<br>Zona 16 de la Ciudad de Guatemala</p>
                            </div>
                        </li>
                        <li>
                            <span class="ci-icon"><i class="bi bi-telephone"></i></span>
                            <div class="ci-body">
                                <p class="ci-label">Teléfono</p>
                                <p class="ci-value">
                                    <a href="tel:+50241733482" class="contact-link">+502 4173-3482</a>
                                </p>
                            </div>
                        </li>
                        <li>
                            <span class="ci-icon"><i class="bi bi-envelope"></i></span>
                            <div class="ci-body">
                                <p class="ci-label">Correo Electrónico</p>
                                <p class="ci-value">
                                    <a href="mailto:atencion@arcoseguros.com.gt" class="contact-link">atencion@arcoseguros.com.gt</a>
                                </p>
                            </div>
                        </li>
                        <li>
                            <span class="ci-icon"><i class="bi bi-clock"></i></span>
                            <div class="ci-body">
                                <p class="ci-label">Horario de Atención</p>
                                <p class="ci-value">Lunes a Viernes: 9:00 – 18:00 hrs<br>Sábados: 10:00 – 14:00 hrs</p>
                            </div>
                        </li>
                    </ul>

                    <!-- Mapa -->
                    <div class="contact-map">
                        <iframe
                            src="https://maps.google.com/maps?q=TEC%20Zona%204%20Guatemala&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                        <div class="contact-map-badge">
                            <i class="bi bi-geo-alt-fill"></i> TEC Zona 4, Guatemala
                        </div>
                    </div>

                </div><!-- /contact-left -->

                <!-- ══ RIGHT: Formulario ══ -->
                <div class="contact-right">
                    <div class="contact-form-card">
                        <h2>Envíanos un mensaje</h2>

                        <form action="?url=contacto" method="post">

                            <div class="cf-grid-2">
                                <div class="cf-field">
                                    <label class="cf-label" for="nombre">Nombre Completo</label>
                                    <input class="cf-input" type="text" id="nombre" name="nombre"
                                           placeholder="Ej. María José Vásquez">
                                </div>
                                <div class="cf-field">
                                    <label class="cf-label" for="correo">Correo Electrónico</label>
                                    <input class="cf-input" type="email" id="correo" name="correo"
                                           placeholder="majo@ejemplo.com">
                                </div>
                            </div>

                            <div class="cf-grid-2">
                                <div class="cf-field">
                                    <label class="cf-label" for="telefono">Teléfono (Opcional)</label>
                                    <input class="cf-input" type="tel" id="telefono" name="telefono"
                                           placeholder="+502">
                                </div>
                                <div class="cf-field">
                                    <label class="cf-label" for="asunto">Asunto</label>
                                    <select class="cf-select" id="asunto" name="asunto">
                                        <option value="">Solicitar Cotización</option>
                                        <option>Consulta General</option>
                                        <option>Renovación de Póliza</option>
                                        <option>Reclamo</option>
                                        <option>Otro</option>
                                    </select>
                                </div>
                            </div>

                            <div class="cf-field">
                                <label class="cf-label" for="mensaje">Mensaje</label>
                                <textarea class="cf-textarea" id="mensaje" name="mensaje"
                                          placeholder="¿En qué podemos ayudarte?"></textarea>
                            </div>

                            <div class="cf-checkbox-row">
                                <input type="checkbox" id="politica" name="politica" required>
                                <label for="politica">Acepto el Aviso de Privacidad y los Términos de Servicio.</label>
                            </div>

                            <button type="submit" class="cf-submit">
                                Enviar Mensaje <i class="bi bi-send"></i>
                            </button>

                        </form>
                    </div>
                </div><!-- /contact-right -->

            </div><!-- /contact-two-col -->
        </div><!-- /container -->
    </main>

    <?php include ROOT_PATH . '/app/views/layouts/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
