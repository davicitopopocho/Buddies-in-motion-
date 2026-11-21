<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physical Therapy Exercises &amp; Home Guides - Buddies In Motion</title>
    <meta name="description" content="Explore pediatric and therapeutic physical therapy exercises from Buddies In Motion. Watch step-by-step video guides and download PDF instructions for home practice.">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicon-180x180.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

    <!-- Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Project Stylesheets -->
    <link rel="stylesheet" href="global/global.css?v=<?= filemtime(__DIR__ . '/global/global.css') ?>">
    <link rel="stylesheet" href="styles/style.css?v=<?= filemtime(__DIR__ . '/styles/style.css') ?>">
    <link rel="stylesheet" href="styles/exercises.css?v=<?= filemtime(__DIR__ . '/styles/exercises.css') ?>">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header">
        <div class="top-bar">
            <div class="container top-bar-inner">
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
                <div style="display: flex; align-items: center; gap: 1.25rem;">
                    <div class="lang-selector-pill header-lang" role="group" aria-label="Language Selector">
                        <button type="button" class="lang-btn active" data-lang="es" aria-label="Cambiar a Español">
                            <span class="flag-icon">🇪🇸</span>
                            <span>Español</span>
                        </button>
                        <button type="button" class="lang-btn" data-lang="en" aria-label="Switch to English">
                            <span class="flag-icon">🇺🇸</span>
                            <span>English</span>
                        </button>
                    </div>
                    <div class="top-social-links">
                        <a href="https://facebook.com/BuddiesinmotionPT" target="_blank" rel="noopener noreferrer" class="social-link" title="Facebook" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://google.com" target="_blank" rel="noopener noreferrer" class="social-link" title="Google" aria-label="Google">
                            <i class="fa-brands fa-google-plus-g"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-link" title="Instagram" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-header">
            <div class="container header-container">
                <a href="index.php" class="header-logo" title="Buddies In Motion - Home">
                    <img src="img/exercises/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation menu" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
                <nav class="main-nav" id="mainNav">
                    <ul class="nav-list">
                        <li class="nav-item"></li>
                        <li class="nav-item"></li>
                        <li class="nav-item">
                            <a href="services.php" class="nav-link">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="exercises.php" class="nav-link is-active">Exercises</a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.php" class="nav-link">Contact</a>
                        </li>
                    </ul>
                    <button type="button" class="btn-book-appointment" id="openAppointmentModal">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="Book an Appointment" data-i18n-en="Book an Appointment">Book an Appointment</span>
                    </button>
                </nav>
            </div>
        </div>
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>

    <!-- ==========================================================================
       MODAL DE AGENDAMIENTO Y ENCUESTA CLÍNICA INTERACTIVA
       ========================================================================== -->
    <div class="appointment-modal-backdrop" id="appointmentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/exercises/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/exercises/mujer.jpg') center/cover no-repeat;">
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

        <!-- 1. HERO BANNER -->
        <section class="ex-hero" aria-label="Exercises Section">
            <div class="ex-hero-bg" aria-hidden="true"></div>
            <div class="ex-hero-inner">
                <span class="ex-badge"><i class="fa-solid fa-person-walking"></i> <span data-i18n-es="Programas Terapéuticos" data-i18n-en="Therapeutic Programs">Therapeutic Programs</span></span>
                <h1 class="ex-hero-title" data-i18n-es="EJERCICIOS" data-i18n-en="EXERCISES">EXERCISES</h1>
                <p class="ex-hero-subtitle" data-i18n-es="Guías en video paso a paso y rutinas descargables diseñadas por especialistas en fisioterapia pediátrica para apoyar la rehabilitación en el hogar." data-i18n-en="Step-by-step video guides and downloadable exercise routines designed by pediatric physical therapy specialists to support rehabilitation at home.">Step-by-step video guides and downloadable exercise routines designed by pediatric physical therapy specialists to support rehabilitation at home.</p>
                <nav class="ex-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php" data-i18n-es="Inicio" data-i18n-en="Home">Home</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Ejercicios" data-i18n-en="Exercises">Exercises</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO SECTION -->
        <section class="ex-intro-section">
            <div class="ex-intro-inner">
                <span class="ex-section-label"><i class="fa-solid fa-video"></i> <span data-i18n-es="Videoteca y Guías PDF" data-i18n-en="Video Library & PDF Guides">Video Library &amp; PDF Guides</span></span>
                <h2 class="ex-section-title" data-i18n-es="Ejercicios Terapéuticos para el Hogar" data-i18n-en="Therapeutic Exercises for Home Carryover">Therapeutic Exercises for Home Carryover</h2>
                <p class="ex-section-desc" data-i18n-es="Mire nuestros videos instructivos a continuación y haga clic en el botón <strong>Descargar PDF</strong> de cada tarjeta para obtener la guía completa para la rutina diaria de su hijo." data-i18n-en="Watch our step-by-step instructional videos below and click the <strong>Download</strong> button on each card to get the full PDF exercise guide for your child's daily routine.">Watch our step-by-step instructional videos below and click the <strong>Download</strong> button on each card to get the full PDF exercise guide for your child's daily routine.</p>
            </div>
        </section>

        <!-- 3. VIDEO CARDS GRID (6 VIDEOS) -->
        <section class="ex-grid-section">
            <div class="ex-grid-inner">
                <div class="ex-cards-grid">

                    <!-- CARD 1: Step by Step Guide to a Baby Massage -->
                    <article class="ex-card" id="exercise-baby-massage">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-baby"></i> <span data-i18n-es="Cuidado Infantil" data-i18n-en="Infant Care">Infant Care</span></span>
                            <span class="ex-card-number">01</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Guía Paso a Paso para Masaje de Bebé" data-i18n-en="Step by Step Guide to a Baby Massage">Step by Step Guide to a Baby Massage</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/ys9Lnh-eeJE?feature=oembed"
                                title="Guía paso a paso de masaje general para bebés | Step-by-Step Guide to a Baby Massage"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/Step-by-Step-Guide-to-a-Baby-Massage.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>

                    <!-- CARD 2: Step by step for easy and effective exercises at home -->
                    <article class="ex-card" id="exercise-home-routine">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-house-chimney-medical"></i> <span data-i18n-es="Rutina en Casa" data-i18n-en="Home Routine">Home Routine</span></span>
                            <span class="ex-card-number">02</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Paso a paso para ejercicios fáciles y efectivos en casa" data-i18n-en="Step by step for easy and effective exercises at home">Step by step for easy and effective exercises at home</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/upQ7LYAzNKs?feature=oembed"
                                title="Step by step for easy and effective exercises at home"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/Step-by-step-guide-for-easy-and-effective-exercises-at-home.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>

                    <!-- CARD 3: Exercise for flat foot -->
                    <article class="ex-card" id="exercise-flat-foot">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-shoe-prints"></i> <span data-i18n-es="Salud del Pie" data-i18n-en="Arch Health">Arch Health</span></span>
                            <span class="ex-card-number">03</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Ejercicios para pie plano" data-i18n-en="Exercise for flat foot">Exercise for flat foot</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/b6FZ2KcO6xE?feature=oembed"
                                title="Exercise for flat foot"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/Exercises-at-home-for-flat-foot.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>

                    <!-- CARD 4: Strengthening exercises focused on trunk and buttocks -->
                    <article class="ex-card" id="exercise-trunk-buttocks">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-dumbbell"></i> <span data-i18n-es="Tronco y Postura" data-i18n-en="Core & Trunk">Core &amp; Trunk</span></span>
                            <span class="ex-card-number">04</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Ejercicios de fortalecimiento de tronco y glúteos" data-i18n-en="Strengthening exercises focused on trunk and buttocks">Strengthening exercises focused on trunk and buttocks</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/-e2mLqqotVI?feature=oembed"
                                title="Strengthening exercises focused on trunk and buttocks"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/Strengthening-exercises-focused-on-trunk-and-buttocks.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>

                    <!-- CARD 5: Tip toeing home exercise -->
                    <article class="ex-card" id="exercise-tip-toeing">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-person-walking"></i> <span data-i18n-es="Marcha y Equilibrio" data-i18n-en="Gait & Balance">Gait &amp; Balance</span></span>
                            <span class="ex-card-number">05</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Ejercicios en casa para marcha en puntillas" data-i18n-en="Tip toeing home exercise">Tip toeing home exercise</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/tY0WA3OZDpg?feature=oembed"
                                title="Tip toeing home exercise"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/Step-by-Step-Guide-to-a-Help-for-Back-Pain.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>

                    <!-- CARD 6: Help for back pain -->
                    <article class="ex-card" id="exercise-back-pain">
                        <div class="ex-card-header-bar">
                            <span class="ex-card-badge"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Espalda y Alivio" data-i18n-en="Spine & Relief">Spine &amp; Relief</span></span>
                            <span class="ex-card-number">06</span>
                        </div>
                        <div class="ex-card-title-wrap">
                            <h2 class="ex-card-title" data-i18n-es="Ayuda para el dolor de espalda" data-i18n-en="Help for back pain">Help for back pain</h2>
                        </div>
                        <div class="ex-video-wrapper">
                            <iframe
                                src="https://www.youtube.com/embed/jxP119Q6twk?feature=oembed"
                                title="Help for back pain"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="ex-card-body">
                            <div class="ex-card-meta">
                                <i class="fa-regular fa-file-pdf"></i>
                                <span data-i18n-es="Guía en PDF descargable paso a paso" data-i18n-en="Downloadable Step-by-Step PDF Guide">Downloadable Step-by-Step PDF Guide</span>
                            </div>
                            <a href="pdf/guide_pain.pdf" target="_blank" rel="noopener noreferrer" class="ex-download-btn" download>
                                <i class="fa-solid fa-cloud-arrow-down"></i>
                                <span data-i18n-es="Descargar PDF" data-i18n-en="Download PDF">Download PDF</span>
                            </a>
                        </div>
                    </article>
                    
                </div>
            </div>
        </section>

        <!-- 4. HOME EXERCISE GUIDANCE & CTA BANNER -->
        <section class="ex-tips-section">
            <div class="ex-tips-inner">
                <div class="ex-tips-content">
                    <span class="ex-section-label"><i class="fa-solid fa-shield-halved"></i> <span data-i18n-es="Recomendaciones" data-i18n-en="Best Practices">Best Practices</span></span>
                    <h3 data-i18n-es="Guía para una <span>Práctica Segura en el Hogar</span>" data-i18n-en="Guidance for <span>Safe Practice at Home</span>">Guidance for <span>Safe Practice at Home</span></h3>
                    <p data-i18n-es="Los ejercicios en casa están diseñados para reforzar las sesiones clínicas de fisioterapia y potenciar el desarrollo funcional de su hijo. Para obtener los mejores resultados, recuerde:" data-i18n-en="Home exercises are designed to reinforce clinical physical therapy sessions and enhance your child's functional development. For best results, keep the following recommendations in mind:">Home exercises are designed to reinforce clinical physical therapy sessions and enhance your child's functional development. For best results, keep the following recommendations in mind:</p>
                    <ul class="ex-tips-list">
                        <li class="ex-tips-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Realice los ejercicios en un entorno seguro, libre de obstáculos y sobre una colchoneta cómoda." data-i18n-en="Perform exercises in a safe, clutter-free environment with comfortable mat support.">Perform exercises in a safe, clutter-free environment with comfortable mat support.</span>
                        </li>
                        <li class="ex-tips-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Mantenga una práctica suave y constante sin forzar posturas dolorosas o incómodas." data-i18n-en="Maintain gentle, consistent practice without forcing painful or uncomfortable positions.">Maintain gentle, consistent practice without forcing painful or uncomfortable positions.</span>
                        </li>
                        <li class="ex-tips-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Consulte con nuestros fisioterapeutas si nota alguna molestia o resistencia inusual." data-i18n-en="Consult our physical therapists if you notice any unusual discomfort or resistance.">Consult our physical therapists if you notice any unusual discomfort or resistance.</span>
                        </li>
                    </ul>
                </div>
                <div class="ex-tips-card">
                    <div class="ex-tips-card-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h4 data-i18n-es="¿Necesita una Evaluación Personalizada?" data-i18n-en="Need a Personalized Evaluation?">Need a Personalized Evaluation?</h4>
                    <p data-i18n-es="Nuestros terapeutas licenciados pueden evaluar las necesidades específicas de su hijo y diseñar un plan a medida." data-i18n-en="Our licensed therapists can assess your child's specific needs and design a custom exercise program.">Our licensed therapists can assess your child's specific needs and design a custom exercise program.</p>
                    <button type="button" class="ex-tips-card-btn btn-book-appointment" id="openAppointmentModalExercises">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <span data-i18n-es="Agendar una Cita" data-i18n-en="Book an Appointment">Book an Appointment</span>
                    </button>
                </div>
            </div>
        </section>

    </main>

    </div>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    
<?php include_once __DIR__ . '/includes/footer.php'; ?>
