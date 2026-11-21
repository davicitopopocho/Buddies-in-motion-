<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torticollis Treatment in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Physical therapy for torticollis treatment near Jackson Heights, Queens NY. Personalized, gentle care using TMR tots, NDT, and stretching techniques to help your baby. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/torticollis.css?v=<?= filemtime(__DIR__ . '/styles/torticollis.css') ?>">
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
                    <img src="img/tortiollis/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation menu" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
                <nav class="main-nav" id="mainNav">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link" data-i18n-es="Inicio" data-i18n-en="Home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="about.php" class="nav-link" data-i18n-es="Nosotros" data-i18n-en="About Us">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a href="services.php" class="nav-link" data-i18n-es="Servicios" data-i18n-en="Our Services">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="exercises.php" class="nav-link" data-i18n-es="Ejercicios" data-i18n-en="Exercises">Exercises</a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.php" class="nav-link" data-i18n-es="Contacto" data-i18n-en="Contact">Contact</a>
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/tortiollis/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/tortiollis/mujer.jpg') center/cover no-repeat;">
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

        <!-- 1. HERO -->
        <section class="tort-hero" aria-label="Torticollis Treatment">
            <div class="tort-hero-bg" aria-hidden="true"></div>
            <div class="tort-hero-inner">
                <span class="tort-badge"><i class="fa-solid fa-baby"></i> <span data-i18n-es="Terapia Pediátrica" data-i18n-en="Pediatric Therapy">Pediatric Therapy</span></span>
                <h1 class="tort-hero-title" data-i18n-es="Tratamiento de Tortícolis en Queens, NY" data-i18n-en="Torticollis Treatment in Queens, NY">Torticollis Treatment in Queens, NY</h1>
                <p class="tort-hero-subtitle" data-i18n-es="Atención gentil, personalizada y altamente especializada para ayudar a tu bebé a recuperar la movilidad y el bienestar del cuello." data-i18n-en="Gentle, personalized, and highly specialized physical therapy to help your baby regain comfortable neck mobility and head alignment.">Gentle, personalized, and highly specialized physical therapy to help your baby regain comfortable neck mobility and head alignment.</p>
                <nav class="tort-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Tortícolis" data-i18n-en="Torticollis">Torticollis</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="tort-intro">
            <div class="tort-intro-inner">
                <div class="tort-intro-image">
                    <img src="img/tortiollis/toriculisis_espalda.jpg" alt="Torticollis physical therapy evaluation in Queens NY">
                    <span class="tort-intro-image-label"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Cuidado Especializado" data-i18n-en="Specialized Care">Specialized Care</span></span>
                </div>
                <div class="tort-intro-content">
                    <h2 data-i18n-es="¿Qué es la <span>Tortícolis Infantil?</span>" data-i18n-en="What is <span>Infant Torticollis?</span>">What is <span>Infant Torticollis?</span></h2>
                    <p data-i18n-es="La tortícolis congénita o adquirida ocurre cuando el músculo esternocleidomastoideo del cuello del bebé se tensa o acorta, haciendo que incline la cabeza hacia un lado y gire la barbilla hacia el lado opuesto." data-i18n-en="Congenital or acquired torticollis occurs when the sternocleidomastoid muscle in the infant's neck tightens or shortens, causing the head to tilt to one side while the chin rotates toward the opposite side.">Congenital or acquired torticollis occurs when the sternocleidomastoid muscle in the infant's neck tightens or shortens, causing the head to tilt to one side while the chin rotates toward the opposite side.</p>
                    <p data-i18n-es="En nuestro centro pediátrico en Queens, aplicamos técnicas suaves como TMR Tots, Terapia NDT (Neurodesarrollo) y estiramientos terapéuticos lúdicos para restaurar la simetría muscular sin causar molestia ni dolor a tu pequeño." data-i18n-en="At our pediatric center in Queens, we apply gentle modalities such as TMR Tots, Neurodevelopmental Treatment (NDT), and playful therapeutic stretches to restore muscular symmetry without discomfort or pain for your little one.">At our pediatric center in Queens, we apply gentle modalities such as TMR Tots, Neurodevelopmental Treatment (NDT), and playful therapeutic stretches to restore muscular symmetry without discomfort or pain for your little one.</p>
                    <button type="button" class="tort-cta-btn btn-book-appointment">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="tort-location">
            <div class="tort-location-inner">
                <div class="tort-section-header">
                    <span class="tort-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Nuestra Ubicación" data-i18n-en="Our Location">Our Location</span></span>
                    <h2 class="tort-section-title" data-i18n-es="Tratamiento de Tortícolis cerca de Jackson Heights en Queens, NY" data-i18n-en="Torticollis Treatment Near Jackson Heights in Queens, NY">Torticollis Treatment Near Jackson Heights in Queens, NY</h2>
                    <p class="tort-section-desc" data-i18n-es="Fácil acceso a nuestras instalaciones diseñadas para el confort y la tranquilidad de las familias y sus bebés." data-i18n-en="Convenient access to our modern, welcoming pediatric therapy center in Queens for families and their infants.">Convenient access to our modern, welcoming pediatric therapy center in Queens for families and their infants.</p>
                </div>
                <div class="tort-location-grid">
                    <div class="tort-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12089.318377311361!2d-73.876619!3d40.754775!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1739821625739!5m2!1sen!2sco"
                            title="Buddies In Motion Location" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="tort-hours-card">
                        <h3 class="tort-hours-title"><i class="fa-solid fa-clock"></i> <span data-i18n-es="Horarios de Atención" data-i18n-en="Clinic Working Hours">Clinic Working Hours</span></h3>
                        <p class="tort-hours-note" data-i18n-es="* Se recomienda agendar con anticipación para sesiones de evaluación temprana." data-i18n-en="* Prior appointment booking is highly recommended for infant assessments.">* Prior appointment booking is highly recommended for infant assessments.</p>
                        <ul class="tort-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes – Viernes" data-i18n-en="Monday – Friday">Monday – Friday</span> <span class="day-time">9:00 AM – 6:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span> <span class="day-time">9:00 AM – 2:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span> <span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CAUSES & SIGNS -->
        <section class="tort-causes">
            <div class="tort-causes-inner">
                <div class="tort-section-header">
                    <span class="tort-section-label"><i class="fa-solid fa-magnifying-glass"></i> <span data-i18n-es="Signos y Causas" data-i18n-en="Signs & Causes">Signs & Causes</span></span>
                    <h2 class="tort-section-title" data-i18n-es="¿Cómo identificar la Tortícolis en tu bebé?" data-i18n-en="How to Identify Torticollis in Your Baby?">How to Identify Torticollis in Your Baby?</h2>
                    <p class="tort-section-desc" data-i18n-es="Identificar las señales a tiempo permite un tratamiento rápido, efectivo y no invasivo." data-i18n-en="Identifying early signs allows for rapid, effective, and non-invasive therapy.">Identifying early signs allows for rapid, effective, and non-invasive therapy.</p>
                </div>
                <div class="tort-causes-grid">
                    <div class="tort-cause-card">
                        <div class="tort-cause-icon"><i class="fa-solid fa-head-side"></i></div>
                        <h3 data-i18n-es="Inclinación Constante de Cabeza" data-i18n-en="Consistent Head Tilt">Consistent Head Tilt</h3>
                        <p data-i18n-es="El bebé mantiene la oreja inclinada hacia un hombro de manera persistente al estar acostado o sentado." data-i18n-en="The baby tilts their ear toward one shoulder consistently while lying down or sitting up.">The baby tilts their ear toward one shoulder consistently while lying down or sitting up.</p>
                    </div>
                    <div class="tort-cause-card">
                        <div class="tort-cause-icon"><i class="fa-solid fa-arrows-split-up-and-left"></i></div>
                        <h3 data-i18n-es="Preferencia de Rotación" data-i18n-en="Directional Preference">Directional Preference</h3>
                        <p data-i18n-es="Dificultad para girar la cabeza hacia ambos lados, prefiriendo siempre mirar u alimentarse de un solo lado." data-i18n-en="Difficulty turning the head both directions, consistently preferring to look or feed on one side only.">Difficulty turning the head both directions, consistently preferring to look or feed on one side only.</p>
                    </div>
                    <div class="tort-cause-card">
                        <div class="tort-cause-icon"><i class="fa-solid fa-circle-nodes"></i></div>
                        <h3 data-i18n-es="Aplanamiento Craneal (Plagiocefalia)" data-i18n-en="Flat Spots (Plagiocephaly)">Flat Spots (Plagiocephaly)</h3>
                        <p data-i18n-es="Aparición de una zona plana en la parte posterior o lateral de la cabeza debido a la postura fija." data-i18n-en="Development of a flat area on the back or side of the skull caused by persistent head positioning.">Development of a flat area on the back or side of the skull caused by persistent head positioning.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. TREATMENT APPROACH -->
        <section class="tort-treatment">
            <div class="tort-treatment-inner">
                <div>
                    <div class="tort-section-header">
                        <span class="tort-section-label"><i class="fa-solid fa-stethoscope"></i> <span data-i18n-es="Nuestro Enfoque" data-i18n-en="Our Approach">Our Approach</span></span>
                        <h2 class="tort-section-title" data-i18n-es="Tratamiento Integral y sin Dolor" data-i18n-en="Pain-Free & Gentle Physical Therapy">Pain-Free & Gentle Physical Therapy</h2>
                        <p class="tort-section-desc" data-i18n-es="Cada sesión combina técnicas basadas en evidencia médica con actividades divertidas para el bebé." data-i18n-en="Every session blends evidence-based techniques with playful engagement for baby's absolute comfort.">Every session blends evidence-based techniques with playful engagement for baby's absolute comfort.</p>
                    </div>
                    <div class="tort-treatment-steps">
                        <div class="tort-step">
                            <div class="tort-step-number">1</div>
                            <div class="tort-step-body">
                                <h4 data-i18n-es="Evaluación Motriz y Postural" data-i18n-en="Motor & Postural Assessment">Motor & Postural Assessment</h4>
                                <p data-i18n-es="Examinamos el rango de movimiento cervical, simetría muscular y patrones de desarrollo motor." data-i18n-en="We assess cervical range of motion, muscle symmetry, and developmental motor milestones.">We assess cervical range of motion, muscle symmetry, and developmental motor milestones.</p>
                            </div>
                        </div>
                        <div class="tort-step">
                            <div class="tort-step-number">2</div>
                            <div class="tort-step-body">
                                <h4 data-i18n-es="Terapia TMR Tots y Movilización Suave" data-i18n-en="TMR Tots & Gentle Mobilization">TMR Tots & Gentle Mobilization</h4>
                                <p data-i18n-es="Técnicas no invasivas de liberación de tensión que respetan el ritmo de respuesta de tu bebé." data-i18n-en="Non-invasive tension release techniques tailored specifically to infant neuromotor responses.">Non-invasive tension release techniques tailored specifically to infant neuromotor responses.</p>
                            </div>
                        </div>
                        <div class="tort-step">
                            <div class="tort-step-number">3</div>
                            <div class="tort-step-body">
                                <h4 data-i18n-es="Guía de Ejercicios para Casa" data-i18n-en="Parent Home Exercise Program">Parent Home Exercise Program</h4>
                                <p data-i18n-es="Enseñamos a los padres posturas seguras durante el juego y lactancia para acelerar la recuperación." data-i18n-en="We empower parents with simple, safe tummy time strategies and positioning for daily routines.">We empower parents with simple, safe tummy time strategies and positioning for daily routines.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tort-treatment-aside">
                    <div class="tort-treatment-img">
                        <img src="img/tortiollis/TORTICOLLIS.jpg" alt="Baby smiling during pediatric therapy session">
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="tort-why">
            <div class="tort-why-inner">
                <div class="tort-section-header">
                    <span class="tort-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="¿Por Qué Elegirnos?" data-i18n-en="Why Choose Us?">Why Choose Us?</span></span>
                    <h2 class="tort-section-title" data-i18n-es="Especialistas Pediátricos de Confianza en Queens" data-i18n-en="Trusted Pediatric Specialists in Queens">Trusted Pediatric Specialists in Queens</h2>
                    <p class="tort-section-desc" data-i18n-es="Más de 10 años acompañando a cientos de bebés y familias en Nueva York." data-i18n-en="Over a decade helping hundreds of infants and families achieve healthy motor development.">Over a decade helping hundreds of infants and families achieve healthy motor development.</p>
                </div>
                <div class="tort-why-grid">
                    <div class="tort-why-card">
                        <div class="tort-why-card-icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <h4 data-i18n-es="Terapeutas Certificados" data-i18n-en="Certified Therapists">Certified Therapists</h4>
                        <p data-i18n-es="Personal altamente calificado en neurodesarrollo y terapia física pediátrica." data-i18n-en="Highly qualified clinicians specializing in pediatric physical therapy and infant neurodevelopment.">Highly qualified clinicians specializing in pediatric physical therapy and infant neurodevelopment.</p>
                    </div>
                    <div class="tort-why-card">
                        <div class="tort-why-card-icon"><i class="fa-solid fa-shield-heart"></i></div>
                        <h4 data-i18n-es="Ambiente Cálido y Seguro" data-i18n-en="Warm & Safe Environment">Warm & Safe Environment</h4>
                        <p data-i18n-es="Instalaciones limpias, amigables y totalmente equipadas para la estimulación de bebés." data-i18n-en="Clean, sensory-friendly, and fully equipped spaces designed specifically for babies.">Clean, sensory-friendly, and fully equipped spaces designed specifically for babies.</p>
                    </div>
                    <div class="tort-why-card">
                        <div class="tort-why-card-icon"><i class="fa-solid fa-comments"></i></div>
                        <h4 data-i18n-es="Atención Bilingüe (EN/ES)" data-i18n-en="Bilingual Care (EN/ES)">Bilingual Care (EN/ES)</h4>
                        <p data-i18n-es="Comunicación fluida y transparente en inglés y español con toda la familia." data-i18n-en="Clear, supportive communication in both English and Spanish for all families.">Clear, supportive communication in both English and Spanish for all families.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="tort-insurance">
            <div class="tort-insurance-inner">
                <div class="tort-insurance-icon"><i class="fa-solid fa-file-medical"></i></div>
                <div class="tort-insurance-content">
                    <h2 data-i18n-es="Aceptamos la Mayoría de Seguros Médicos" data-i18n-en="We Accept Most Major Insurance Plans">We Accept Most Major Insurance Plans</h2>
                    <p data-i18n-es="Trabajamos con los principales proveedores de seguro y programas de intervención temprana para que tu hijo reciba la mejor atención sin complicaciones." data-i18n-en="We work with leading health insurance plans and early intervention programs so your child gets premier therapy without administrative hassle.">We work with leading health insurance plans and early intervention programs so your child gets premier therapy without administrative hassle.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="tort-faq">
            <div class="tort-faq-inner">
                <div class="tort-section-header" style="text-align: center;">
                    <span class="tort-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Preguntas Frecuentes" data-i18n-en="Frequently Asked Questions">Frequently Asked Questions</span></span>
                    <h2 class="tort-section-title" data-i18n-es="Dudas Comunes sobre la Tortícolis" data-i18n-en="Common Questions About Infant Torticollis">Common Questions About Infant Torticollis</h2>
                </div>
                <div class="tort-faq-list">
                    <div class="tort-faq-item">
                        <button type="button" class="tort-faq-question" aria-expanded="false">
                            <span data-i18n-es="¿A qué edad se debe comenzar la terapia física?" data-i18n-en="At what age should physical therapy begin?">At what age should physical therapy begin?</span>
                            <span class="faq-icon"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="tort-faq-answer">
                            <div class="tort-faq-answer-inner" data-i18n-es="Cuanto antes, mejor. La terapia iniciada en los primeros meses de vida (0-4 meses) suele resolver la tortícolis de forma mucho más rápida y previene el aplanamiento de la cabeza." data-i18n-en="As early as possible! Starting physical therapy within the first few months (0-4 months) leads to the fastest recovery and prevents positional cranial asymmetries.">Cuanto antes, mejor. La terapia iniciada en los primeros meses de vida (0-4 meses) suele resolver la tortícolis de forma mucho más rápida y previene el aplanamiento de la cabeza.</div>
                        </div>
                    </div>
                    <div class="tort-faq-item">
                        <button type="button" class="tort-faq-question" aria-expanded="false">
                            <span data-i18n-es="¿Es dolorosa la terapia para mi bebé?" data-i18n-en="Is physical therapy painful for my baby?">Is physical therapy painful for my baby?</span>
                            <span class="faq-icon"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="tort-faq-answer">
                            <div class="tort-faq-answer-inner" data-i18n-es="No. En Buddies in Motion utilizamos técnicas gentiles como TMR Tots y actividades de juego para que las sesiones sean agradables y libres de dolor." data-i18n-en="No. At Buddies in Motion, we utilize gentle, play-based protocols like TMR Tots to make each session comfortable and completely pain-free.">No. En Buddies in Motion utilizamos técnicas gentiles como TMR Tots y actividades de juego para que las sesiones sean agradables y libres de dolor.</div>
                        </div>
                    </div>
                    <div class="tort-faq-item">
                        <button type="button" class="tort-faq-question" aria-expanded="false">
                            <span data-i18n-es="¿Cuánto tiempo dura el tratamiento?" data-i18n-en="How long does torticollis treatment typically take?">How long does torticollis treatment typically take?</span>
                            <span class="faq-icon"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="tort-faq-answer">
                            <div class="tort-faq-answer-inner" data-i18n-es="Depende de la severidad y la edad de inicio, pero la mayoría de los bebés muestran mejoras significativas en pocas semanas con terapia continua y ejercicios en casa." data-i18n-en="It depends on severity and starting age, but most infants demonstrate significant improvement within a few weeks of consistent clinic sessions and home exercises.">Depende de la severidad y la edad de inicio, pero la mayoría de los bebés muestran mejoras significativas en pocas semanas con terapia continua y ejercicios en casa.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. TEAM & SUCCESS CTA -->
        <section class="tort-success">
            <div class="tort-success-inner">
                <div class="tort-team-banner">
                    <div class="tort-team-banner-content">
                        <h2 data-i18n-es="¿Listo para ayudar a tu pequeño a alcanzar su máximo potencial?" data-i18n-en="Ready to help your little one reach their full potential?">Ready to help your little one reach their full potential?</h2>
                        <p data-i18n-es="Agenda una consulta con nuestro equipo de especialistas pediátricos hoy mismo en Queens, NY." data-i18n-en="Book an evaluation with our dedicated pediatric therapy team today in Queens, NY.">Book an evaluation with our dedicated pediatric therapy team today in Queens, NY.</p>
                        <button type="button" class="tort-success-cta btn-book-appointment">
                            <i class="fa-solid fa-calendar-check"></i>
                            <span data-i18n-es="Agendar Cita Ahora" data-i18n-en="Book Appointment Now">Book Appointment Now</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>

    <!-- JAVASCRIPT: FAQ Accordion -->
    <script>
        (function () {
            var items = document.querySelectorAll('.tort-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.tort-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.tort-faq-question');
                        if (b) b.setAttribute('aria-expanded', 'false');
                    });
                    if (!isOpen) {
                        item.classList.add('open');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
            });
        })();
    </script>


<?php include_once __DIR__ . '/includes/footer.php'; ?>
