<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Buddies In Motion</title>
    <meta name="description" content="Get in touch with Buddies In Motion Pediatric and Adult Physical Therapy in Jackson Heights, NY. Schedule appointments, view hours, location, and transit directions.">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicon-180x180.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

    <!-- Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Hojas de Estilo del Proyecto (Sin Google Fonts externos) -->
    <link rel="stylesheet" href="global/global.css?v=<?= filemtime(__DIR__ . '/global/global.css') ?>">
    <link rel="stylesheet" href="styles/style.css?v=<?= filemtime(__DIR__ . '/styles/style.css') ?>">
    <link rel="stylesheet" href="styles/contact.css?v=<?= filemtime(__DIR__ . '/styles/contact.css') ?>">
</head>

<body>

    <!-- ==========================================================================
       HEADER PRINCIPAL DEL SITIO
       ========================================================================== -->
    <header class="site-header">
        <!-- 1. Barra Superior de Contacto, Redes y Selector de Idioma -->
        <div class="top-bar">
            <div class="container top-bar-inner">
                <!-- Información de contacto a la izquierda -->
                <div class="top-contact-info">
                    <a href="tel:3474952219" class="contact-item" title="Call 347 495-2219">
                        <i class="fa-solid fa-phone"></i>
                        <span>347 495-2219</span>
                    </a>
                    <span class="phone-divider">|</span>
                    <a href="tel:3474801656" class="contact-item" title="Call 347 480-1656">
                        <span>347 480-1656</span>
                    </a>
                    <a href="mailto:buddiesinmotion@gmail.com" class="contact-item" title="Send email">
                        <i class="fa-solid fa-envelope"></i>
                        <span>buddiesinmotion@gmail.com</span>
                    </a>
                </div>

                <!-- Acciones a la derecha: Selector de Idioma y Redes Sociales -->
                <div style="display: flex; align-items: center; gap: 1.25rem;">
                    <!-- Selector de Idioma en Header -->
                    <div class="lang-selector-pill header-lang" role="group" aria-label="Language Selector">
                        <button type="button" class="lang-btn active" id="btn-lang-en" data-lang="en" aria-label="English">
                            <span class="flag-icon">🇺🇸</span>
                            <span>English</span>
                        </button>
                        <button type="button" class="lang-btn" id="btn-lang-es" data-lang="es" aria-label="Español">
                            <span class="flag-icon">🇪🇸</span>
                            <span>Español</span>
                        </button>
                    </div>

                    <!-- Redes sociales -->
                    <div class="top-social-links">
                        <a href="https://www.facebook.com/BuddiesinmotionPT" target="_blank" rel="noopener noreferrer" class="social-link" title="Facebook" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x89c25fbca82be88d:0x71ef3f3ecb793fdf?source=g.page.m.we._" target="_blank" rel="noopener noreferrer" class="social-link" title="Google Maps" aria-label="Google">
                            <i class="fa-brands fa-google-plus-g"></i>
                        </a>
                        <a href="https://www.instagram.com/buddies_in_motion_/" target="_blank" rel="noopener noreferrer" class="social-link" title="Instagram" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Segunda Barra de Navegación -->
        <div class="main-header">
            <div class="container header-container">
                <!-- Logotipo Principal -->
                <a href="index.php" class="header-logo" title="Buddies In Motion - Home">
                    <img src="img/contact/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>

                <!-- Botón Hamburguesa para Móvil -->
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation menu" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>

                <!-- Menú de Navegación Principal -->
                <nav class="main-nav" id="mainNav">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="about.php" class="nav-link" data-i18n-es="Sobre Nosotros" data-i18n-en="About Us">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a href="services.php" class="nav-link" data-i18n-es="Nuestros Servicios" data-i18n-en="Our Services">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="exercises.php" class="nav-link" data-i18n-es="Ejercicios" data-i18n-en="Exercises">Exercises</a>
                        </li>
                        <li class="nav-item active">
                            <a href="contact.php" class="nav-link" aria-current="page" data-i18n-es="Contacto" data-i18n-en="Contact">Contact</a>
                        </li>
                    </ul>

                    <button type="button" class="btn-book-appointment" id="openAppointmentModal">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="Book an Appointment" data-i18n-en="Book an Appointment">Book an Appointment</span>
                    </button>
                </nav>
            </div>
        </div>

        <!-- Capa de oscurecimiento para menú móvil -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>

    <!-- ==========================================================================
       MODAL DE AGENDAMIENTO Y ENCUESTA CLÍNICA INTERACTIVA
       ========================================================================== -->
    <div class="appointment-modal-backdrop" id="appointmentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/contact/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/contact/mujer.jpg') center/cover no-repeat;">
                <span class="specialist-badge" data-i18n-es="Especialista Clínica" data-i18n-en="Clinical Specialist">Especialista Clínica</span>
                <h3 class="specialist-title">Dra. Elena Morales</h3>
                <p class="specialist-desc" data-i18n-es="Especialista en desarrollo motor, sensorial y bienestar infantil integral en Buddies in Motion." data-i18n-en="Specialist in pediatric motor, sensory development, and comprehensive child wellness at Buddies in Motion.">Especialista en desarrollo motor, sensorial y bienestar infantil integral en Buddies in Motion.</p>
                <ul class="specialist-features">
                    <li><i class="fa-solid fa-circle-check"></i> <span data-i18n-es="Evaluación motriz personalizada" data-i18n-en="Personalized motor evaluation">Evaluación motriz personalizada</span></li>
                    <li><i class="fa-solid fa-circle-check"></i> <span data-i18n-es="Acompañamiento clínico integral" data-i18n-en="Comprehensive clinical care">Acompañamiento clínico integral</span></li>
                    <li><i class="fa-solid fa-circle-check"></i> <span data-i18n-es="Espacios equipados y seguros" data-i18n-en="Safe, equipped therapy gym">Espacios equipados y seguros</span></li>
                </ul>
            </div>

            <!-- Columna Derecha: Cuestionario / Encuesta y Formulario de Datos -->
            <div class="modal-form-panel">
                <div class="modal-header-top">
                    <div class="modal-header-text">
                        <h2 id="modalTitle" data-i18n-es="Book an Appointment" data-i18n-en="Book an Appointment">Book an Appointment</h2>
                        <p data-i18n-es="Completa la encuesta previa para asignar la sesión ideal a tu niño(a)." data-i18n-en="Complete the preliminary survey so we can tailor the best session for your child.">Completa la encuesta previa para asignar la sesión ideal a tu niño(a).</p>
                    </div>
                    <!-- Selector de Idioma dentro del Modal / Encuesta -->
                    <div class="lang-selector-pill modal-lang" role="group" aria-label="Selector de Idioma Formulario">
                        <button type="button" class="lang-btn active" data-lang="es" aria-label="Cambiar a Español">
                            <span class="flag-icon">🇪🇸</span>
                            <span>Español</span>
                        </button>
                        <button type="button" class="lang-btn" data-lang="en" aria-label="Switch to English">
                            <span class="flag-icon">🇺🇸</span>
                            <span>English</span>
                        </button>
                    </div>
                </div>

                <!-- Formulario Interactivo -->
                <form id="appointmentForm" novalidate>
                    
                    <!-- Sección 1: Datos Personales y de Contacto -->
                    <div class="form-section-title">
                        <i class="fa-solid fa-user-pen"></i>
                        <span data-i18n-es="1. Datos del Paciente y Tutor" data-i18n-en="1. Patient & Parent Information">1. Datos del Paciente y Tutor</span>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="patientName" data-i18n-es="Nombre del Niño(a) *" data-i18n-en="Child's Full Name *">Nombre del Niño(a) *</label>
                            <input type="text" id="patientName" name="patientName" class="form-input" placeholder="Ej: Mateo Torres" data-i18n-placeholder-es="Ej: Mateo Torres" data-i18n-placeholder-en="e.g., Matthew Smith" required>
                        </div>
                        <div class="form-group">
                            <label for="parentName" data-i18n-es="Nombre del Padre o Tutor" data-i18n-en="Parent / Guardian Name">Nombre del Padre o Tutor</label>
                            <input type="text" id="parentName" name="parentName" class="form-input" placeholder="Ej: Carolina Morales" data-i18n-placeholder-es="Ej: Carolina Morales" data-i18n-placeholder-en="e.g., Sarah Jenkins">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="phone" data-i18n-es="Teléfono de Contacto *" data-i18n-en="Contact Phone *">Teléfono de Contacto *</label>
                            <input type="tel" id="phone" name="phone" class="form-input" placeholder="Ej: 347 495-2219" data-i18n-placeholder-es="Ej: 347 495-2219" data-i18n-placeholder-en="e.g., 347 495-2219" required>
                        </div>
                        <div class="form-group">
                            <label for="email" data-i18n-es="Correo Electrónico *" data-i18n-en="Email Address *">Correo Electrónico *</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="correo@ejemplo.com" data-i18n-placeholder-es="correo@ejemplo.com" data-i18n-placeholder-en="email@example.com" required>
                        </div>
                    </div>



                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="patientAge" data-i18n-es="Rango de Edad del Paciente" data-i18n-en="Patient Age Range">Rango de Edad del Paciente</label>
                            <select id="patientAge" name="patientAge" class="form-select">
                                <option value="2-4 years" data-i18n-es="2 a 4 años" data-i18n-en="2 to 4 years">2 a 4 años</option>
                                <option value="5-8 years" selected data-i18n-es="5 a 8 años" data-i18n-en="5 to 8 years">5 a 8 años</option>
                                <option value="9-12 years" data-i18n-es="9 a 12 años" data-i18n-en="9 to 12 years">9 a 12 años</option>
                                <option value="13+ years" data-i18n-es="13 años o más" data-i18n-en="13+ years">13 años o más</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label data-i18n-es="¿Ha asistido a terapia antes?" data-i18n-en="Has attended therapy before?">¿Ha asistido a terapia antes?</label>
                            <div class="survey-toggle-group">
                                <div class="survey-toggle-item">
                                    <input type="radio" id="therapyYes" name="previousTherapy" value="Yes">
                                    <label for="therapyYes" class="survey-toggle-label" data-i18n-es="Sí" data-i18n-en="Yes">Sí</label>
                                </div>
                                <div class="survey-toggle-item">
                                    <input type="radio" id="therapyNo" name="previousTherapy" value="No" checked>
                                    <label for="therapyNo" class="survey-toggle-label" data-i18n-es="No (Primera vez)" data-i18n-en="No (First time)">No (Primera vez)</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Observaciones y Notas -->
                    <div class="form-group">
                        <label for="notes" data-i18n-es="Motivo o información relevante para la especialista" data-i18n-en="Reason or relevant notes for the specialist">Motivo o información relevante para la especialista</label>
                        <textarea id="notes" name="notes" class="form-textarea" placeholder="Describe brevemente alguna observación sobre el movimiento, coordinación o estado de ánimo..." data-i18n-placeholder-es="Describe brevemente alguna observación sobre el movimiento, coordinación o estado de ánimo..." data-i18n-placeholder-en="Briefly describe any observations regarding movement, coordination, or concerns..."></textarea>
                    </div>

                    <!-- Sección 2: Verificación de Seguridad CAPTCHA -->
                    <div class="form-section-title">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span data-i18n-es="2. Verificación de Seguridad" data-i18n-en="2. Security Verification">2. Verificación de Seguridad</span>
                    </div>

                    <div class="form-group captcha-container-wrapper" style="margin-bottom: 1.25rem;">
                        <label for="appointment_captcha" style="font-size: 0.88rem; font-weight: 600; color: #334155; margin-bottom: 0.45rem; display: block;">
                            <span data-i18n-es="Por favor resuelva la suma:" data-i18n-en="Please solve the math question:">Por favor resuelva la suma:</span> <strong style="color: var(--primary-berry); font-size: 1rem;">7 + 10 = ?</strong>
                        </label>
                        <div class="captcha-box" style="display: inline-flex; align-items: center; gap: 0.75rem; background: #f8fafc; padding: 0.6rem 1.1rem; border-radius: 10px; border: 1.5px solid #e2e8f0;">
                            <span style="font-weight: 700; color: #334155;"><i class="fa-solid fa-calculator" style="color: var(--primary-berry); margin-right: 4px;"></i> 7 + 10 =</span>
                            <input type="text" id="appointment_captcha" name="captcha" class="form-input captcha-input" maxlength="3" placeholder="?" required aria-label="Security captcha calculation" style="width: 70px; text-align: center; font-weight: 700; font-size: 1rem; padding: 0.45rem 0.5rem; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                        </div>
                    </div>

                    <!-- Botón de Envío -->
                    <button type="submit" class="btn-submit-appointment">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="Confirmar Cita y Enviar Encuesta" data-i18n-en="Confirm Appointment & Submit Survey">Confirmar Cita y Enviar Encuesta</span>
                    </button>
                </form>

                <!-- Pantalla de Confirmación Exitosa -->
                <div class="appointment-success" id="appointmentSuccessScreen">
                    <div class="success-icon">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h3 data-i18n-es="¡Cita Solicitada con Éxito!" data-i18n-en="Appointment Requested!">¡Cita Solicitada con Éxito!</h3>
                    <p id="confirmSummary" style="font-weight: 600; color: var(--primary-berry);"></p>
                    <p data-i18n-es="Hemos recibido tus respuestas a la encuesta. La Dra. Elena Morales y nuestro equipo se comunicarán contigo para confirmar tu cita." data-i18n-en="We have received your survey responses. Dr. Elena Morales and our care team will contact you shortly to confirm your appointment.">Hemos recibido tus respuestas a la encuesta. La Dra. Elena Morales y nuestro equipo se comunicarán contigo para confirmar tu cita.</p>
                    <button type="button" class="btn-book-appointment" id="resetAppointmentFormBtn" style="margin: 0 auto;" data-i18n-es="Cerrar y Regresar" data-i18n-en="Close & Return">
                        Cerrar y Regresar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <main>
        <!-- ==========================================================================
           1. HERO BANNER DE CONTACT US
           ========================================================================== -->
        <section class="contact-hero-banner">
            <div class="contact-hero-container">
                <span class="contact-badge-hero">
                    <i class="fa-solid fa-comments"></i> <span data-i18n-es="Ponte en Contacto" data-i18n-en="Get In Touch">Get In Touch</span>
                </span>
                <h1 class="contact-hero-title" data-i18n-es="Contáctanos" data-i18n-en="Contact Us">
                    Contact Us
                </h1>
                <p class="contact-hero-desc" data-i18n-es="Estamos dedicados a brindar fisioterapia pediátrica y para adultos compasiva y de primer nivel en Jackson Heights. Comunícate para programar una cita o resolver cualquier inquietud." data-i18n-en="We are dedicated to providing compassionate, top-tier pediatric and adult physical therapy in Jackson Heights. Reach out to schedule an appointment or ask any questions.">
                    We are dedicated to providing compassionate, top-tier pediatric and adult physical therapy in Jackson Heights. Reach out to schedule an appointment or ask any questions.
                </p>
                <div class="breadcrumb-nav">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="separator">/</span>
                    <span class="current" data-i18n-es="Contacto" data-i18n-en="Contact Us">Contact Us</span>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
           2. SECCIÓN PRINCIPAL: INFORMACIÓN DE CONTACTO DETALLADA
           ========================================================================== -->
        <section class="contact-section-main">
            <div class="contact-section-container">

                <!-- GRID DE TARJETAS DE INFORMACIÓN -->
                <div class="contact-cards-grid">
                    
                    <!-- Tarjeta 1: Dirección & Email -->
                    <div class="contact-info-card">
                        <div class="card-header-flex">
                            <div class="card-icon-bubble">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <h2 class="card-title" data-i18n-es="Dirección" data-i18n-en="Address">Address</h2>
                        </div>
                        <div class="card-body-content">
                            <a href="https://www.google.com.co/maps/place/Buddies+In+Motion+Pediatric+and+adult+Physical+Therapy/@40.754775,-73.876619,15z/data=!4m5!3m4!1s0x0:0x71ef3f3ecb793fdf!8m2!3d40.754775!4d-73.876619" target="_blank" rel="nofollow noopener" class="contact-link-item" title="Open address on Google Maps">
                                <i class="fa-solid fa-map-pin"></i>
                                <span>33-47 91 St. – Ground floor<br>Jackson Heights, NY 11372</span>
                            </a>
                            <a href="mailto:buddiesinmotion@gmail.com" class="contact-link-item" title="Send us an email">
                                <i class="fa-solid fa-envelope"></i>
                                <span>buddiesinmotion@gmail.com</span>
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta 2: Teléfonos y Fax -->
                    <div class="contact-info-card">
                        <div class="card-header-flex">
                            <div class="card-icon-bubble">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>
                            <h2 class="card-title" data-i18n-es="Teléfonos" data-i18n-en="Telephone">Telephone</h2>
                        </div>
                        <div class="card-body-content">
                            <a href="tel:3474952219" class="contact-link-item" title="Call (347) 495-2219">
                                <i class="fa-solid fa-phone"></i>
                                <span>(347) 495-2219</span>
                            </a>
                            <a href="tel:3474801656" class="contact-link-item" title="Call (347) 480-1656">
                                <i class="fa-solid fa-phone"></i>
                                <span>(347) 480-1656</span>
                            </a>
                            <a href="tel:9294012696" class="contact-link-item" title="Call (929) 401-2696">
                                <i class="fa-solid fa-mobile-screen"></i>
                                <span>(929) 401-2696</span>
                            </a>
                            <a href="fax:3472423733" class="contact-link-item" title="Send Fax to (347) 242-3733">
                                <i class="fa-solid fa-fax"></i>
                                <span>Fax: (347) 242-3733</span>
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta 3: Horarios de Atención -->
                    <div class="contact-info-card">
                        <div class="card-header-flex">
                            <div class="card-icon-bubble">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <h2 class="card-title" data-i18n-es="Horarios" data-i18n-en="Hours">Hours</h2>
                        </div>
                        <div class="card-body-content">
                            <span class="contact-badge-highlight">
                                <i class="fa-solid fa-check-double"></i> <span data-i18n-es="Garantía de Puntualidad" data-i18n-en="On-Time Guarantee">On-Time Guarantee</span>
                            </span>
                            <p style="margin: 0; font-size: 0.92rem; color: #475569;" data-i18n-es="Nos comprometemos a atenderte dentro de los 15 minutos de tu hora programada." data-i18n-en="We are committed to treating you within 15 minutes of your scheduled appointment time.">
                                We are committed to treating you within 15 minutes of your scheduled appointment time.
                            </p>
                            <div style="margin-top: 0.4rem; padding-top: 0.6rem; border-top: 1px dashed #e2e8f0;">
                                <strong style="color: #1e293b;"><i class="fa-regular fa-calendar-check" style="color: var(--primary-berry); margin-right: 6px;"></i> <span data-i18n-es="Lun-Vie:" data-i18n-en="Mon-Fri:">Mon-Fri:</span></strong>
                                <span style="display: block; color: #334155; font-weight: 600; margin-top: 2px;">11:00AM - 8:00PM</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 4: Accesibilidad y Transporte -->
                    <div class="contact-info-card">
                        <div class="card-header-flex">
                            <div class="card-icon-bubble">
                                <i class="fa-solid fa-train-subway"></i>
                            </div>
                            <h2 class="card-title" data-i18n-es="Accesibilidad" data-i18n-en="Accessibility">Accessibility</h2>
                        </div>
                        <div class="card-body-content">
                            <p style="margin: 0; font-size: 0.92rem; color: #475569;" data-i18n-es="Fácil acceso por metro y autobús, a solo 5 minutos del Grand Central Parkway." data-i18n-en="We are conveniently accessible by subway and bus and just 5 minutes from the Grand Central Parkway.">
                                We are conveniently accessible by subway and bus and just 5 minutes from the Grand Central Parkway.
                            </p>
                            <ul class="transit-list">
                                <li><i class="fa-solid fa-bus-simple"></i> <span><strong data-i18n-es="En Autobús:" data-i18n-en="By Bus:">By Bus:</strong> Q49, Q66, Q72</span></li>
                                <li><i class="fa-solid fa-train"></i> <span><strong data-i18n-es="En Metro/Tren:" data-i18n-en="By Train:">By Train:</strong> 7 train</span></li>
                            </ul>
                            <div style="margin-top: 0.2rem; font-style: italic; color: var(--primary-berry); font-weight: 600; font-size: 0.88rem;" data-i18n-es="¡Pasa a saludarnos, nos encantará que vengas a visitarnos!" data-i18n-en="Stop and say “Hello” — We would love if you could come by and visit us!">
                                Stop and say “Hello” — We would love if you could come by and visit us!
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ==========================================================================
                   3. SECCIÓN: IMAGEN DEL PERRO Y FORMULARIO DE CONTACTO
                   ========================================================================== -->
                <div class="contact-interactive-grid">
                    
                    <!-- Columna Izquierda: Imagen del Perrito con Acción de Llamada Directa -->
                    <div class="dog-image-card">
                        <div class="dog-image-wrapper">
                            <a href="tel:3474952219" title="Call Buddies In Motion">
                                <img src="img/contact/contac_us_page.png" alt="Buddies in Motion Contact Puppy" class="dog-img">
                            </a>
                        </div>
                        <div class="dog-card-banner">
                            <h3 class="dog-card-title" data-i18n-es="¿Tienes preguntas? ¡Estamos aquí para ayudarte!" data-i18n-en="Have a Question? We're Here to Help!">Have a Question? We're Here to Help!</h3>
                            <p class="dog-card-desc" data-i18n-es="Llámanos en horario de atención para hablar directamente con nuestro equipo." data-i18n-en="Call us anytime during office hours to speak directly with our friendly care team.">Call us anytime during office hours to speak directly with our friendly care team.</p>
                            <a href="tel:3474952219" class="btn-dog-call" title="Call directly">
                                <i class="fa-solid fa-phone-volume"></i>
                                <span><span data-i18n-es="Llamar al" data-i18n-en="Call">Call</span> (347) 495-2219</span>
                            </a>
                        </div>
                    </div>

                    <!-- Columna Derecha: Formulario de Contacto Moderno -->
                    <div class="contact-form-card" id="contact-form-section">
                        <div>
                            <div class="form-header">
                                <span class="form-header-badge" data-i18n-es="Enviar un Mensaje" data-i18n-en="Send a Message">Send a Message</span>
                                <h2 class="form-main-title" data-i18n-es="Ponte en Contacto con Nuestro Equipo" data-i18n-en="Get in Touch With Our Team">Get in Touch With Our Team</h2>
                                <p class="form-sub-title" data-i18n-es="Completa el formulario y nos comunicaremos contigo a la brevedad." data-i18n-en="Fill out the form below and we will get back to you promptly.">Fill out the form below and we will get back to you promptly.</p>
                            </div>

                            <!-- Toast / Notification Container -->
                            <div class="contact-toast-alert" id="contactToast" role="alert">
                                <i class="fa-solid fa-circle-check"></i>
                                <span data-i18n-es="¡Gracias! Tu mensaje ha sido enviado exitosamente. Nos comunicaremos contigo pronto." data-i18n-en="Thank you! Your message has been sent successfully. We will reach out shortly.">Thank you! Your message has been sent successfully. We will reach out shortly.</span>
                            </div>

                            <form id="contactForm" method="post" action="sendmail/sendmail.php">
                                <input type="hidden" name="form_type" value="contact_us">

                                <div class="form-grid-row">
                                    <div class="form-group">
                                        <label for="contact_name" data-i18n-es="Nombre Completo *" data-i18n-en="Name *">
                                            Name <span class="required-dot">*</span>
                                        </label>
                                        <input type="text" id="contact_name" name="name" class="form-input" placeholder="Your full name" data-i18n-placeholder-es="Tu nombre completo" data-i18n-placeholder-en="Your full name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="contact_email" data-i18n-es="Correo Electrónico *" data-i18n-en="Email Address *">
                                            Email Address <span class="required-dot">*</span>
                                        </label>
                                        <input type="email" id="contact_email" name="email" class="form-input" placeholder="name@example.com" data-i18n-placeholder-es="correo@ejemplo.com" data-i18n-placeholder-en="name@example.com" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="contact_phone" data-i18n-es="Número Telefónico *" data-i18n-en="Phone Number *">
                                        Phone Number <span class="required-dot">*</span>
                                    </label>
                                    <input type="tel" id="contact_phone" name="phone" class="form-input" placeholder="(XXX) XXX-XXXX" data-i18n-placeholder-es="(XXX) XXX-XXXX" data-i18n-placeholder-en="(XXX) XXX-XXXX" required>
                                </div>

                                <div class="form-group">
                                    <label for="contact_message" data-i18n-es="Mensaje o Consulta *" data-i18n-en="Message *">
                                        Message <span class="required-dot">*</span>
                                    </label>
                                    <textarea id="contact_message" name="message" class="form-textarea" placeholder="How can we assist you or your child?" data-i18n-placeholder-es="¿En qué podemos ayudarte a ti o a tu niño(a)?" data-i18n-placeholder-en="How can we assist you or your child?" required></textarea>
                                </div>

                                <div class="form-footer-flex">
                                    <div class="captcha-box">
                                        <span><i class="fa-solid fa-shield-halved" style="color: var(--primary-berry);"></i> 7 + 10 =</span>
                                        <input type="text" id="contact_captcha" name="captcha" class="captcha-input" maxlength="3" placeholder="?" required aria-label="Security captcha calculation">
                                    </div>
                                    <button type="submit" class="btn-contact-submit" id="btnSubmitContact">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        <span data-i18n-es="Enviar Mensaje" data-i18n-en="Submit Message">Submit Message</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Redes Sociales de la Página Original -->
                        <div class="social-channels-bar">
                            <a href="https://www.facebook.com/BuddiesinmotionPT" target="_blank" rel="nofollow noopener" class="social-pill" title="Facebook">
                                <i class="fa-brands fa-facebook-f" style="color: #1877f2;"></i> Facebook
                            </a>
                            <a href="https://twitter.com/buddiesinmotion" target="_blank" rel="nofollow noopener" class="social-pill" title="Twitter / X">
                                <i class="fa-brands fa-x-twitter" style="color: #000000;"></i> Twitter
                            </a>
                            <a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x89c25fbca82be88d:0x71ef3f3ecb793fdf?source=g.page.m.we._" target="_blank" rel="nofollow noopener" class="social-pill" title="Google+">
                                <i class="fa-brands fa-google" style="color: #ea4335;"></i> Google
                            </a>
                            <a href="https://www.instagram.com/buddies_in_motion_/" target="_blank" rel="nofollow noopener" class="social-pill" title="Instagram">
                                <i class="fa-brands fa-instagram" style="color: #e4405f;"></i> Instagram
                            </a>
                            <a href="https://www.yelp.es/biz/buddies-in-motion-jackson-heights-2" target="_blank" rel="nofollow noopener" class="social-pill" title="Yelp">
                                <i class="fa-brands fa-yelp" style="color: #af0606;"></i> Yelp
                            </a>
                            <a href="https://www.pinterest.com/buddiesinmotionny/_created/" target="_blank" rel="nofollow noopener" class="social-pill" title="Pinterest">
                                <i class="fa-brands fa-pinterest-p" style="color: #bd081c;"></i> Pinterest
                            </a>
                        </div>

                    </div>

                </div>

                <!-- ==========================================================================
                   4. SECCIÓN GOOGLE MAPS INTERACTIVO
                   ========================================================================== -->
                <div class="contact-map-section">
                    <div class="map-card-wrapper">
                        <div class="map-card-header">
                            <div class="map-header-info">
                                <h3><i class="fa-solid fa-map-location-dot" style="color: var(--primary-berry); margin-right: 8px;"></i> <span data-i18n-es="Nuestra Ubicación en Jackson Heights, NY" data-i18n-en="Our Location in Jackson Heights, NY">Our Location in Jackson Heights, NY</span></h3>
                                <p>33-47 91 St. – Ground floor Jackson Heights, NY 11372</p>
                            </div>
                            <a href="https://www.google.com.co/maps/place/Buddies+In+Motion+Pediatric+and+adult+Physical+Therapy/@40.754775,-73.876619,15z/data=!4m5!3m4!1s0x0:0x71ef3f3ecb793fdf!8m2!3d40.754775!4d-73.876619" target="_blank" rel="nofollow noopener" class="btn-open-gmaps">
                                <i class="fa-solid fa-diamond-turn-right"></i> <span data-i18n-es="Abrir en Google Maps" data-i18n-en="Open in Google Maps">Open in Google Maps</span>
                            </a>
                        </div>
                        <div class="map-iframe-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.3150861633503!2d-73.87868968522567!3d40.75509414291612!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1647104260353!5m2!1sen!2sco" width="100%" height="460" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Google Map Location of Buddies In Motion"></iframe>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    
<?php include_once __DIR__ . '/includes/footer.php'; ?>
