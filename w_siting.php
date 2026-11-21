<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physical Therapy for W-Sitting Treatment in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Physical therapy for W-sitting treatment near Jackson Heights, Queens NY. Custom therapy plans to correct posture, strengthen core muscles, and improve hip mobility. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/w_sitting.css?v=<?= filemtime(__DIR__ . '/styles/w_sitting.css') ?>">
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
                    <img src="img/mala_postura/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Open navigation menu" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/mala_postura/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/mala_postura/mujer.jpg') center/cover no-repeat;">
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
        <section class="ws-hero" aria-label="W-Sitting Treatment">
            <div class="ws-hero-bg" aria-hidden="true"></div>
            <div class="ws-hero-inner">
                <span class="ws-badge"><i class="fa-solid fa-child-reaching"></i> <span data-i18n-es="Fisioterapia Pediátrica" data-i18n-en="Pediatric Physical Therapy">Pediatric Physical Therapy</span></span>
                <h1 class="ws-hero-title" data-i18n-es="Fisioterapia para el Tratamiento de Postura en W en Queens, NY" data-i18n-en="Physical Therapy for W-Sitting Treatment in Queens, NY">Physical Therapy for W-Sitting Treatment in Queens, NY</h1>
                <p class="ws-hero-subtitle" data-i18n-es="Planes especializados de terapia pediátrica para corregir la postura al sentarse, fortalecer los músculos del tronco y asegurar la alineación saludable de cadera y articulaciones." data-i18n-en="Specialized pediatric therapy plans to correct sitting posture, strengthen core muscles, and ensure healthy hip and joint alignment.">Specialized pediatric therapy plans to correct sitting posture, strengthen core muscles, and ensure healthy hip and joint alignment.</p>
                <nav class="ws-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Postura en W" data-i18n-en="W-Sitting">W-Sitting</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="ws-intro">
            <div class="ws-intro-inner">
                <div class="ws-intro-image">
                    <img src="img/mala_postura/W-SITTING_postura.jpg" alt="Child sitting in W position posture" loading="lazy">
                    <div class="ws-intro-image-label">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span data-i18n-es="Cuidado Postural y Alineación" data-i18n-en="Postural Care &amp; Alignment">Postural Care &amp; Alignment</span>
                    </div>
                </div>
                <div class="ws-intro-content">
                    <span class="ws-section-label"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Atención Pediátrica Especializada" data-i18n-en="Specialized Pediatric Care">Specialized Pediatric Care</span></span>
                    <h2><span data-i18n-es="Terapia Dirigida para la " data-i18n-en="Targeted Therapy for ">Targeted Therapy for </span><span data-i18n-es="Corrección de la Postura en W" data-i18n-en="W-Posture Correction">W-Posture Correction</span></h2>
                    <p data-i18n-es="La postura en 'W' ocurre cuando los niños se sientan en el suelo con las rodillas dobladas y los pies hacia los lados, formando una W. Esta posición genera sobrecarga en las caderas, rodillas y columna, pudiendo provocar desbalances musculares. En nuestro centro en Queens, nos especializamos en corregir la postura en W mediante terapias personalizadas." data-i18n-en="W-Posture can be a problem for parents when their child frequently sits with their legs bent out to the side, forming a 'W' shape. This sitting position can put stress on the hips, knees, and spine, which can lead to postural problems and muscle imbalances. At our Queens physical therapy center, we specialize in treating W-Posture through customized therapy plans.">W-Posture can be a problem for parents when their child frequently sits with their legs bent out to the side, forming a "W" shape. This sitting position can put stress on the hips, knees, and spine, which can lead to postural problems and muscle imbalances. At our Queens physical therapy center, we specialize in treating W-Posture through customized therapy plans.</p>
                    <button type="button" class="ws-cta-btn btn-book-appointment" id="ws-intro-cta">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <span data-i18n-es="Programar una Evaluación" data-i18n-en="Schedule an Evaluation">Schedule an Evaluation</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="ws-location">
            <div class="ws-location-inner">
                <div class="ws-section-header">
                    <span class="ws-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Encuéntranos" data-i18n-en="Find Us">Find Us</span></span>
                    <h2 class="ws-section-title" data-i18n-es="Tratamiento de Postura en W cerca de Jackson Heights en Queens, NY: Nuestras Sedes" data-i18n-en="W-Sitting Treatment near Jackson Heights in Queens, NY: Our Locations">W-Sitting Treatment near Jackson Heights in Queens, NY: Our Locations</h2>
                    <p class="ws-section-desc" data-i18n-es="Convenientemente ubicados en Jackson Heights, Queens. Brindamos servicios dedicados de fisioterapia pediátrica para niños y familias de toda la comunidad." data-i18n-en="Conveniently located in Jackson Heights, Queens. We provide dedicated pediatric therapy services for children and families across the community.">Conveniently located in Jackson Heights, Queens. We provide dedicated pediatric therapy services for children and families across the community.</p>
                </div>
                <div class="ws-location-grid">
                    <div class="ws-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.428489812981!2d-73.89311892347206!3d40.75259897138722!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25f002b801a61%3A0xb35a09bba2e9dfa!2sBuddies%20In%20Motion%20Physical%20Therapy!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus"
                            title="Buddies In Motion Physical Therapy Location Map"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="ws-hours-card">
                        <div class="ws-hours-title">
                            <i class="fa-solid fa-clock"></i>
                            <span data-i18n-es="Horarios de Atención" data-i18n-en="Office Hours">Office Hours</span>
                        </div>
                        <p class="ws-hours-note" data-i18n-es="Estamos comprometidos a ayudar a tu hijo a mejorar su postura y movilidad. Atendemos dentro de los 15 minutos de su cita." data-i18n-en="We are committed to helping your child improve their posture and mobility. Schedule your appointment with our team within 15 minutes.">We are committed to helping your child improve their posture and mobility. Schedule your appointment with our team within 15 minutes.</p>
                        <ul class="ws-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes" data-i18n-en="Monday">Monday</span><span class="day-time">11:00 am - 8:00 pm</span></li>
                            <li><span class="day-name" data-i18n-es="Martes" data-i18n-en="Tuesday">Tuesday</span><span class="day-time">11:00 am - 8:00 pm</span></li>
                            <li><span class="day-name" data-i18n-es="Miércoles" data-i18n-en="Wednesday">Wednesday</span><span class="day-time">11:00 am - 8:00 pm</span></li>
                            <li><span class="day-name" data-i18n-es="Jueves" data-i18n-en="Thursday">Thursday</span><span class="day-time">11:00 am - 8:00 pm</span></li>
                            <li><span class="day-name" data-i18n-es="Viernes" data-i18n-en="Friday">Friday</span><span class="day-time">11:00 am - 8:00 pm</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. COMMON CAUSES -->
        <section class="ws-causes">
            <div class="ws-causes-inner">
                <div class="ws-section-header">
                    <span class="ws-section-label"><i class="fa-solid fa-triangle-exclamation"></i> <span data-i18n-es="Comprendiendo la Condición" data-i18n-en="Understanding the Condition">Understanding the Condition</span></span>
                    <h2 class="ws-section-title" data-i18n-es="Causas Comunes de la Postura en W en Niños" data-i18n-en="Common Causes of W-Sitting in Children">Common Causes of W-Sitting in Children</h2>
                    <p class="ws-section-desc" data-i18n-es="Sentarse en W proporciona una base de apoyo amplia pero pasiva. La postura habitual en W puede conducir a problemas de desarrollo motor, ortopédicos y musculares." data-i18n-en="W-Sitting is a posture where a child sits on the floor with their knees bent and their feet flared out to the sides, creating a 'W' shape. While it provides a stable base of support, frequent or prolonged W-sitting can lead to developmental, orthopedic, and muscular issues.">W-Sitting is a posture where a child sits on the floor with their knees bent and their feet flared out to the sides, creating a "W" shape. While it provides a stable base of support, frequent or prolonged W-sitting can lead to developmental, orthopedic, and muscular issues.</p>
                </div>
                <div class="ws-causes-grid">

                    <!-- Cause 1 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-chair"></i>
                        </div>
                        <h3 data-i18n-es="Mala postura al sentarse" data-i18n-en="Poor sitting posture">Poor sitting posture</h3>
                        <p data-i18n-es="Una base de apoyo excesivamente amplia reduce el trabajo del tronco, afectando la alineación de la columna y la estabilidad." data-i18n-en="A wide base of support can reduce core engagement, affecting spinal alignment and stability.">A wide base of support can reduce core engagement, affecting spinal alignment and stability.</p>
                    </div>

                    <!-- Cause 2 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-dumbbell"></i>
                        </div>
                        <h3 data-i18n-es="Músculos centrales débiles" data-i18n-en="Weak core muscles">Weak core muscles</h3>
                        <p data-i18n-es="Sentarse en W minimiza la necesidad de activar el abdomen y la espalda, debilitando la musculatura central y el equilibrio." data-i18n-en="W-sitting minimizes the need for core activation, leading to weak abdominal and back muscles, which can affect overall balance.">W-sitting minimizes the need for core activation, leading to weak abdominal and back muscles, which can affect overall balance.</p>
                    </div>

                    <!-- Cause 3 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-person-walking"></i>
                        </div>
                        <h3 data-i18n-es="Movilidad limitada de cadera y piernas" data-i18n-en="Limited hip and leg mobility">Limited hip and leg mobility</h3>
                        <p data-i18n-es="Esta postura ejerce una tensión excesiva sobre caderas, rodillas y tobillos, reduciendo progresivamente la flexibilidad articular." data-i18n-en="This position places excessive strain on the hips, knees, and ankles, which can lead to decreased flexibility and mobility.">This position places excessive strain on the hips, knees, and ankles, which can lead to decreased flexibility and mobility.</p>
                    </div>

                    <!-- Cause 4 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-arrows-spin"></i>
                        </div>
                        <h3 data-i18n-es="Retrasos en el desarrollo psicomotor" data-i18n-en="Developmental delays">Developmental delays</h3>
                        <p data-i18n-es="Los niños que se sientan en W limitan la rotación de tronco y la transferencia de peso, afectando la coordinación motora bilateral." data-i18n-en="Children who W-sit may miss out on developing proper trunk rotation and weight shifting, which can delay motor coordination.">Children who W-sit may miss out on developing proper trunk rotation and weight shifting, which can delay motor coordination.</p>
                    </div>

                    <!-- Cause 5 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-bone"></i>
                        </div>
                        <h3 data-i18n-es="Desequilibrios musculoesqueléticos" data-i18n-en="Musculoskeletal imbalances">Musculoskeletal imbalances</h3>
                        <p data-i18n-es="La postura prolongada en W puede generar desalineación de cadera, inestabilidad de rodilla y problemas ortopédicos a largo plazo." data-i18n-en="Prolonged W-sitting can cause hip misalignment, knee instability, and improper foot positioning, potentially leading to orthopedic issues later in life.">Prolonged W-sitting can cause hip misalignment, knee instability, and improper foot positioning, potentially leading to orthopedic issues later in life.</p>
                    </div>

                    <!-- Cause 6 -->
                    <div class="ws-cause-card">
                        <div class="ws-cause-icon">
                            <i class="fa-solid fa-repeat"></i>
                        </div>
                        <h3 data-i18n-es="Patrones posturales habituales" data-i18n-en="Habitual sitting patterns">Habitual sitting patterns</h3>
                        <p data-i18n-es="Sin una corrección temprana, sentarse en W se convierte en un hábito difícil de corregir que refuerza mecánicas corporales inadecuadas." data-i18n-en="Without early correction, W-sitting can become a hard-to-break habit that persists into childhood, reinforcing improper body mechanics.">Without early correction, W-sitting can become a hard-to-break habit that persists into childhood, reinforcing improper body mechanics.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. TREATMENT STEPS -->
        <section class="ws-treatment">
            <div class="ws-treatment-inner">
                <div>
                    <div class="ws-section-header">
                        <span class="ws-section-label"><i class="fa-solid fa-stethoscope"></i> <span data-i18n-es="Nuestro Abordaje Clínico" data-i18n-en="Our Clinical Approach">Our Clinical Approach</span></span>
                        <h2 class="ws-section-title" data-i18n-es="Cómo Ayuda la Fisioterapia con la Postura en W" data-i18n-en="How Physical Therapy Helps with W-Sitting">How Physical Therapy Helps with W-Sitting</h2>
                        <p class="ws-section-desc" data-i18n-es="En Buddies in Motion, ofrecemos fisioterapia pediátrica especializada para corregir la postura en W y promover un desarrollo musculoesquelético saludable." data-i18n-en="At Buddies in Motion, we offer specialized pediatric physical therapy to correct W-sitting and promote healthy musculoskeletal development.">At Buddies in Motion, we offer specialized pediatric physical therapy to correct W-sitting and promote healthy musculoskeletal development.</p>
                    </div>
                    <div class="ws-treatment-steps">

                        <!-- Step 1 -->
                        <div class="ws-step">
                            <div class="ws-step-number">01</div>
                            <div class="ws-step-body">
                                <h4 data-i18n-es="Correcciones Posturales" data-i18n-en="Postural Corrections">Postural Corrections</h4>
                                <p data-i18n-es="Guiamos a los niños hacia posiciones más saludables para sentarse, como sentarse con piernas cruzadas (estilo indio) o de lado." data-i18n-en="We guide children toward healthier sitting positions, such as crisscross, side-sitting, or long-sitting, to encourage proper alignment.">We guide children toward healthier sitting positions, such as crisscross, side-sitting, or long-sitting, to encourage proper alignment.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="ws-step">
                            <div class="ws-step-number">02</div>
                            <div class="ws-step-body">
                                <h4 data-i18n-es="Ejercicios de Fortalecimiento" data-i18n-en="Strengthening Exercises">Strengthening Exercises</h4>
                                <p data-i18n-es="Nuestros terapeutas se enfocan en desarrollar la fuerza del tronco, caderas y espalda para mantener una postura erguida natural." data-i18n-en="Our therapists focus on building core, hip, and back strength to support natural, upright sitting.">Our therapists focus on building core, hip, and back strength to support natural, upright sitting.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="ws-step">
                            <div class="ws-step-number">03</div>
                            <div class="ws-step-body">
                                <h4 data-i18n-es="Entrenamiento de Flexibilidad" data-i18n-en="Flexibility Training">Flexibility Training</h4>
                                <p data-i18n-es="Incorporamos estiramientos y ejercicios de movilidad para aumentar la flexibilidad de la cadera y reducir la rigidez muscular." data-i18n-en="We incorporate stretches and mobility exercises to improve hip flexibility and reduce muscle stiffness.">We incorporate stretches and mobility exercises to improve hip flexibility and reduce muscle stiffness.</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="ws-step">
                            <div class="ws-step-number">04</div>
                            <div class="ws-step-body">
                                <h4 data-i18n-es="Estrategias de Posicionamiento Guiado" data-i18n-en="Guided Positioning Strategies">Guided Positioning Strategies</h4>
                                <p data-i18n-es="Utilizamos asientos adaptativos, actividades dinámicas y juegos de postura para promover mejores hábitos durante el juego." data-i18n-en="We use adaptive seating, dynamic activities, and fun positioning games to encourage better posture during play.">We use adaptive seating, dynamic activities, and fun positioning games to encourage better posture during play.</p>
                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div class="ws-step">
                            <div class="ws-step-number">05</div>
                            <div class="ws-step-body">
                                <h4 data-i18n-es="Educación para Padres" data-i18n-en="Parent Education">Parent Education</h4>
                                <p data-i18n-es="Capacitamos a los padres con estrategias prácticas para fomentar la postura adecuada de sus hijos en el hogar y en su rutina diaria." data-i18n-en="We empower parents with practical strategies to support their child's posture at home and in daily activities.">We empower parents with practical strategies to support their child's posture at home and in daily activities.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="ws-treatment-aside">
                    <div class="ws-treatment-img">
                        <img src="img/mala_postura/services_W_SITTING.png" alt="W-sitting posture correction pediatric therapy" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="ws-why">
            <div class="ws-why-inner">
                <div class="ws-section-header">
                    <span class="ws-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="La Diferencia de Buddies In Motion" data-i18n-en="The Buddies In Motion Difference">The Buddies In Motion Difference</span></span>
                    <h2 class="ws-section-title" data-i18n-es="¿Por Qué Elegir Buddies in Motion para Tratar la Postura en W?" data-i18n-en="Why Choose Buddies in Motion for W-Sitting Treatment?">Why Choose Buddies in Motion for W-Sitting Treatment?</h2>
                    <p class="ws-section-desc" data-i18n-es="Nuestros terapeutas pediátricos certificados ayudan a los niños a mejorar su postura, ganar fuerza y desarrollar patrones de movimiento saludables en un entorno divertido y acogedor." data-i18n-en="Our experienced therapists specialize in pediatric care, helping children improve posture, build strength, and develop healthy movement patterns in a fun and supportive environment.">Our experienced therapists specialize in pediatric care, helping children improve posture, build strength, and develop healthy movement patterns in a fun and supportive environment.</p>
                </div>
                <div class="ws-why-grid">

                    <div class="ws-why-card">
                        <div class="ws-why-card-icon">
                            <i class="fa-solid fa-clipboard-user"></i>
                        </div>
                        <h4 data-i18n-es="Enfoque Personalizado" data-i18n-en="Personalized Approach">Personalized Approach</h4>
                        <p data-i18n-es="Diseñamos planes de tratamiento a la medida adaptados a las necesidades motrices y de desarrollo de cada niño." data-i18n-en="We develop customized treatment plans tailored to your child's specific postural and developmental needs.">We develop customized treatment plans tailored to your child's specific postural and developmental needs.</p>
                    </div>

                    <div class="ws-why-card">
                        <div class="ws-why-card-icon">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                        <h4 data-i18n-es="Equipo Pediátrico Especializado" data-i18n-en="Expert Pediatric Team">Expert Pediatric Team</h4>
                        <p data-i18n-es="Fisioterapeutas con amplia trayectoria en ortopedia pediátrica y rehabilitación postural infantil." data-i18n-en="Our skilled physical therapists have extensive experience in treating pediatric orthopedic and postural conditions.">Our skilled physical therapists have extensive experience in treating pediatric orthopedic and postural conditions.</p>
                    </div>

                    <div class="ws-why-card">
                        <div class="ws-why-card-icon">
                            <i class="fa-solid fa-child"></i>
                        </div>
                        <h4 data-i18n-es="Enfoque en Postura y Alineación" data-i18n-en="Focus on Posture &amp; Alignment">Focus on Posture &amp; Alignment</h4>
                        <p data-i18n-es="Abordamos la causa de raíz de la postura en W para promover articulaciones sanas, fuerza central y buena biomecánica." data-i18n-en="We address the root causes of W-sitting to promote long-term joint health, core strength, and proper body mechanics.">We address the root causes of W-sitting to promote long-term joint health, core strength, and proper body mechanics.</p>
                    </div>

                    <div class="ws-why-card">
                        <div class="ws-why-card-icon">
                            <i class="fa-solid fa-face-smile"></i>
                        </div>
                        <h4 data-i18n-es="Cuidado Basado en el Progreso" data-i18n-en="Comfort &amp; Progress-Driven Care">Comfort &amp; Progress-Driven Care</h4>
                        <p data-i18n-es="Creamos un ambiente interactivo donde la terapia se siente como juego, garantizando motivación y excelentes resultados." data-i18n-en="We create an engaging, child-friendly environment where therapy feels like play, ensuring positive results.">We create an engaging, child-friendly environment where therapy feels like play, ensuring positive results.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="ws-insurance">
            <div class="ws-insurance-inner">
                <div class="ws-insurance-icon">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <div class="ws-insurance-content">
                    <h2 data-i18n-es="Cobertura de Seguros para Tratamiento de Postura en W" data-i18n-en="Insurance Coverage for W-Sitting Treatment">Insurance Coverage for W-Sitting Treatment</h2>
                    <p data-i18n-es="Aceptamos una amplia variedad de planes de seguro para que la fisioterapia sea accesible para tu familia. Contáctanos para verificar tu cobertura médica." data-i18n-en="We accept a wide range of insurance plans to make physical therapy accessible and affordable for your family. Contact us today to verify your benefits and learn more about our coverage options.">We accept a wide range of insurance plans to make physical therapy accessible and affordable for your family. Contact us today to verify your benefits and learn more about our coverage options.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="ws-faq">
            <div class="ws-faq-inner">
                <div class="ws-section-header" style="text-align: center;">
                    <span class="ws-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Respuestas y Guía" data-i18n-en="Answers &amp; Guidance">Answers &amp; Guidance</span></span>
                    <h2 class="ws-section-title" data-i18n-es="Preguntas Frecuentes (FAQ)" data-i18n-en="Frequently Asked Questions (FAQ)">Frequently Asked Questions (FAQ)</h2>
                    <p class="ws-section-desc" style="margin: 0 auto;" data-i18n-es="Preguntas frecuentes sobre la postura en W, su corrección y la fisioterapia pediátrica." data-i18n-en="Common questions and answers about W-sitting posture, correction, and pediatric physical therapy.">Common questions and answers about W-sitting posture, correction, and pediatric physical therapy.</p>
                </div>
                <div class="ws-faq-list" role="list">

                    <!-- FAQ 1 -->
                    <div class="ws-faq-item" role="listitem">
                        <button class="ws-faq-question" aria-expanded="false" id="ws-faq-q1" aria-controls="ws-faq-a1">
                            <span data-i18n-es="¿Qué sucede si un bebé o niño se sienta en posición W?" data-i18n-en="What happens if a baby sits in a W position?">What happens if a baby sits in a W position?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ws-faq-answer" id="ws-faq-a1" role="region" aria-labelledby="ws-faq-q1">
                            <div class="ws-faq-answer-inner" data-i18n-es="La posición en W da una base amplia sin exigir el tronco. Aunque es común de forma ocasional, hacerlo habitualmente puede generar rigidez muscular, desalineación de cadera y retrasos en la coordinación motriz." data-i18n-en="W-sitting provides a wide base of support, making it easier for babies to stay upright without engaging their core muscles. While occasional W-sitting is common, prolonged or habitual W-sitting can lead to muscle tightness, hip misalignment, and delayed motor development.">W-sitting provides a wide base of support, making it easier for babies to stay upright without engaging their core muscles. While occasional W-sitting is common, prolonged or habitual W-sitting can lead to muscle tightness, hip misalignment, and delayed motor development.</div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="ws-faq-item" role="listitem">
                        <button class="ws-faq-question" aria-expanded="false" id="ws-faq-q2" aria-controls="ws-faq-a2">
                            <span data-i18n-es="¿Se debe corregir la postura en W?" data-i18n-en="Should W sitting be corrected?">Should W sitting be corrected?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ws-faq-answer" id="ws-faq-a2" role="region" aria-labelledby="ws-faq-q2">
                            <div class="ws-faq-answer-inner" data-i18n-es="Sí, si el niño lo hace frecuentemente, debe corregirse suavemente fomentando alternativas como sentarse con piernas cruzadas o en una sillita." data-i18n-en="Yes, if a child frequently sits in a W position, it should be gently corrected. Encouraging alternative sitting positions like crisscross sitting, side-sitting, or sitting on a small chair can help promote better core strength and hip health.">Yes, if a child frequently sits in a W position, it should be gently corrected. Encouraging alternative sitting positions like crisscross sitting, side-sitting, or sitting on a small chair can help promote better core strength and hip health.</div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="ws-faq-item" role="listitem">
                        <button class="ws-faq-question" aria-expanded="false" id="ws-faq-q3" aria-controls="ws-faq-a3">
                            <span data-i18n-es="¿Puede la postura en W causar problemas a largo plazo?" data-i18n-en="Can W-sitting cause long-term problems?">Can W-sitting cause long-term problems?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ws-faq-answer" id="ws-faq-a3" role="region" aria-labelledby="ws-faq-q3">
                            <div class="ws-faq-answer-inner" data-i18n-es="Sí, puede causar tensión excesiva en músculos de piernas y caderas, riesgo de displasia o desalineación de cadera, mala postura y dificultades en el equilibrio." data-i18n-en="Yes, habitual W-sitting can lead to long-term orthopedic and postural issues, including tight hip and leg muscles, increased risk of hip dysplasia, poor posture, and difficulty with trunk rotation and balance.">Yes, habitual W-sitting can lead to long-term orthopedic and postural issues, including tight hip and leg muscles, increased risk of hip dysplasia, poor posture, and difficulty with trunk rotation and balance.</div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="ws-faq-item" role="listitem">
                        <button class="ws-faq-question" aria-expanded="false" id="ws-faq-q4" aria-controls="ws-faq-a4">
                            <span data-i18n-es="¿Cuándo debo empezar a corregir la postura en W?" data-i18n-en="When should I start correcting W-sitting?">When should I start correcting W-sitting?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ws-faq-answer" id="ws-faq-a4" role="region" aria-labelledby="ws-faq-q4">
                            <div class="ws-faq-answer-inner" data-i18n-es="Lo ideal es corregirlo suavemente apenas se note el hábito (alrededor de 1 a 2 años). Si persiste más allá de los 2 años o hay rigidez, se recomienda una evaluación de fisioterapia." data-i18n-en="It is best to start gently correcting W-sitting as soon as you notice your child doing it regularly, typically around 1 to 2 years of age. If the habit persists beyond age two or is accompanied by stiffness, clumsiness, or difficulty sitting in other positions, a physical therapy evaluation is recommended.">It is best to start gently correcting W-sitting as soon as you notice your child doing it regularly, typically around 1 to 2 years of age. If the habit persists beyond age two or is accompanied by stiffness, clumsiness, or difficulty sitting in other positions, a physical therapy evaluation is recommended.</div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="ws-faq-item" role="listitem">
                        <button class="ws-faq-question" aria-expanded="false" id="ws-faq-q5" aria-controls="ws-faq-a5">
                            <span data-i18n-es="¿Puede la fisioterapia ayudar a mi hijo a dejar de sentarse en W?" data-i18n-en="Can physical therapy help my child stop W-sitting?">Can physical therapy help my child stop W-sitting?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ws-faq-answer" id="ws-faq-a5" role="region" aria-labelledby="ws-faq-q5">
                            <div class="ws-faq-answer-inner" data-i18n-es="¡Sí! Un fisioterapeuta pediátrico evalúa la postura y fuerza muscular para crear un plan específico que fortalezca el tronco y reeduque los hábitos posturales." data-i18n-en="Yes! A pediatric physical therapist can assess your child's posture, muscle strength, and flexibility, creating a customized plan to strengthen core muscles, improve hip mobility, and teach proper sitting habits.">Yes! A pediatric physical therapist can assess your child's posture, muscle strength, and flexibility, creating a customized plan to strengthen core muscles, improve hip mobility, and teach proper sitting habits.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 9. SUCCESS STORIES + TEAM -->
        <section class="ws-success">
            <div class="ws-success-inner">
                <div class="ws-section-header">
                    <span class="ws-section-label"><i class="fa-solid fa-star"></i> <span data-i18n-es="Resultados y Logros" data-i18n-en="Results &amp; Milestones">Results &amp; Milestones</span></span>
                    <h2 class="ws-section-title" data-i18n-es="Historias de Éxito" data-i18n-en="Success Stories">Success Stories</h2>
                    <p class="ws-section-desc" style="max-width: 540px; margin: 0 auto;" data-i18n-es="Conoce las experiencias de familias que han visto mejoras significativas en la postura y coordinación motora de sus hijos." data-i18n-en="Hear from parents and families who have seen significant improvements in their child's posture, core strength, and motor skills through our care.">Hear from parents and families who have seen significant improvements in their child's posture, core strength, and motor skills through our care.</p>
                </div>
                <a href="testimonios.php" class="ws-success-cta" id="ws-cta-testimonials">
                    <i class="fa-solid fa-comments"></i>
                    <span data-i18n-es="¡Lee más testimonios de familias satisfechas aquí!" data-i18n-en="Read more success stories from our happy clients here!">Read more success stories from our happy clients here!</span>
                </a>
                <div class="ws-team-banner">
                    <div class="ws-team-banner-content">
                        <h2 data-i18n-es="Nuestro Equipo" data-i18n-en="Our Team">Our Team</h2>
                        <p data-i18n-es="Nuestro equipo de fisioterapeutas pediátricos está dedicado a brindar una atención cálida y eficaz para corregir la postura en W y promover un crecimiento musculoesquelético armónico y saludable." data-i18n-en="Our team of pediatric physical therapists is dedicated to providing gentle, effective care to correct W-sitting and promote healthy musculoskeletal development. We work closely with families to ensure lasting postural improvements and a strong foundation for future growth.">Our team of pediatric physical therapists is dedicated to providing gentle, effective care to correct W-sitting and promote healthy musculoskeletal development. We work closely with families to ensure lasting postural improvements and a strong foundation for future growth.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    </div>

        <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>

    <!-- JAVASCRIPT: FAQ Accordion -->
    <script>
        (function () {
            var items = document.querySelectorAll('.ws-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.ws-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.ws-faq-question');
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
