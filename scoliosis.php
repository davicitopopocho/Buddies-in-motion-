<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scoliosis Treatment in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Physical therapy for scoliosis treatment near Jackson Heights, Queens NY. Personalized care using the Schroth Method to help correct spinal curvature and improve posture. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/scoliosis.css?v=<?= filemtime(__DIR__ . '/styles/scoliosis.css') ?>">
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
                    <img src="img/scoliosis/logo.png" alt="Buddies in Motion" class="logo-image">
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/scoliosis/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/scoliosis/mujer.jpg') center/cover no-repeat;">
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
        <section class="scol-hero" aria-label="Scoliosis Treatment">
            <div class="scol-hero-bg" aria-hidden="true"></div>
            <div class="scol-hero-inner">
                <span class="scol-badge"><i class="fa-solid fa-bone"></i> <span data-i18n-es="Terapia Física" data-i18n-en="Physical Therapy">Physical Therapy</span></span>
                <h1 class="scol-hero-title" data-i18n-es="Terapia Física para Tratamiento de Escoliosis en Queens, NY" data-i18n-en="Physical Therapy for Scoliosis Treatment in Queens, NY">Physical Therapy for Scoliosis Treatment in Queens, NY</h1>
                <p class="scol-hero-subtitle" data-i18n-es="Terapia personalizada y efectiva para corregir la curvatura espinal y mejorar la postura en un entorno seguro y de apoyo." data-i18n-en="Personalized, effective therapy to correct spinal curvature and improve posture in a safe and supportive environment.">Personalized, effective therapy to correct spinal curvature and improve posture in a safe and supportive environment.</p>
                <nav class="scol-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Escoliosis" data-i18n-en="Scoliosis">Scoliosis</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="scol-intro">
            <div class="scol-intro-inner">
                <div class="scol-intro-image">
                    <img src="img/scoliosis/scoliosis_radio.jpg" alt="Scoliosis X-ray — Buddies In Motion Queens NY">
                    <span class="scol-intro-image-label"><i class="fa-solid fa-person-walking"></i> <span data-i18n-es="Terapia Espinal" data-i18n-en="Spinal Therapy">Spinal Therapy</span></span>
                </div>
                <div class="scol-intro-content">
                    <h2 data-i18n-es="¿Qué es la <span>Escoliosis?</span>" data-i18n-en="What is <span>Scoliosis?</span>">What is <span>Scoliosis?</span></h2>
                    <p data-i18n-es="La escoliosis puede ser motivo de preocupación para personas que experimentan una curvatura anormal de la columna, lo que puede causar molestias, problemas de postura o limitaciones de movilidad. Esta condición ocurre cuando la columna se curva lateralmente, desarrollándose frecuentemente en la adolescencia pero afectando también a adultos." data-i18n-en="Scoliosis can be a concern for individuals experiencing an abnormal curvature of the spine, which may lead to discomfort, posture issues, or mobility limitations. This condition occurs when the spine curves sideways, often developing during adolescence but also affecting adults.">Scoliosis can be a concern for individuals experiencing an abnormal curvature of the spine, which may lead to discomfort, posture issues, or mobility limitations. This condition occurs when the spine curves sideways, often developing during adolescence but also affecting adults.</p>
                    <p data-i18n-es="En nuestro centro de terapia física en Queens, nos especializamos en el tratamiento de la escoliosis a través de técnicas de terapia personalizadas y efectivas. Nuestro enfoque se centra en mejorar la postura, reducir molestias y potenciar la función espinal en un ambiente seguro y de confianza." data-i18n-en="At our physical therapy center in Queens, we specialize in treating scoliosis through personalized and effective therapy techniques. Our approach focuses on improving posture, reducing discomfort, and enhancing spinal function in a safe and supportive environment.">At our physical therapy center in Queens, we specialize in treating scoliosis through personalized and effective therapy techniques. Our approach focuses on improving posture, reducing discomfort, and enhancing spinal function in a safe and supportive environment.</p>
                    <button type="button" class="scol-cta-btn btn-book-appointment" id="scol-cta-intro">
                        <i class="fa-solid fa-calendar-check"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="scol-location">
            <div class="scol-location-inner">
                <div class="scol-section-header">
                    <span class="scol-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Nuestra Ubicación" data-i18n-en="Our Location">Our Location</span></span>
                    <h2 class="scol-section-title" data-i18n-es="Tratamiento de Escoliosis cerca de Jackson Heights en Queens, NY: Nuestras Sedes" data-i18n-en="Scoliosis Treatment near Jackson Heights in Queens, NY: Our Locations">Scoliosis Treatment near Jackson Heights in Queens, NY: Our Locations</h2>
                    <p class="scol-section-desc" data-i18n-es="Ofrecemos acceso conveniente a servicios de fisioterapia para escoliosis en nuestra sede en Queens. Nuestras instalaciones cuentan con tecnología moderna para ofrecer el mejor tratamiento posible." data-i18n-en="We offer convenient access to physical therapy services for scoliosis at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.">We offer convenient access to physical therapy services for scoliosis at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.</p>
                </div>
                <div class="scol-location-grid">
                    <div class="scol-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12089.318377311361!2d-73.876619!3d40.754775!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1739821625739!5m2!1sen!2sco"
                            width="600" height="450" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Buddies In Motion location map">
                        </iframe>
                    </div>
                    <div class="scol-hours-card">
                        <h3 class="scol-hours-title"><i class="fa-solid fa-clock"></i> <span data-i18n-es="Horarios de Atención" data-i18n-en="Office Hours">Office Hours</span></h3>
                        <p class="scol-hours-note" data-i18n-es="Nuestro objetivo es asegurar que reciba atención dentro de los primeros 15 minutos de su cita programada." data-i18n-en="Our goal is to ensure you receive treatment within 15 minutes of your scheduled appointment.">Our goal is to ensure you receive treatment within 15 minutes of your scheduled appointment.</p>
                        <ul class="scol-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes a Viernes" data-i18n-en="Monday to Friday">Monday to Friday</span><span class="day-time">11:00 AM - 8:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                        <a href="tel:3474952219" class="scol-cta-btn" id="scol-cta-map" style="margin-top: 0.5rem;">
                            <i class="fa-solid fa-phone"></i> <span data-i18n-es="Llamar (347) 495-2219" data-i18n-en="Call (347) 495-2219">Call (347) 495-2219</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CAUSES -->
        <section class="scol-causes">
            <div class="scol-causes-inner">
                <div class="scol-section-header">
                    <span class="scol-section-label"><i class="fa-solid fa-magnifying-glass"></i> <span data-i18n-es="Comprendiendo la Condición" data-i18n-en="Understanding the Condition">Understanding the Condition</span></span>
                    <h2 class="scol-section-title" data-i18n-es="Algunas de las Causas Comunes Son:" data-i18n-en="Some of the Common Causes Are:">Some of the Common Causes Are:</h2>
                </div>
                <div class="scol-causes-grid">

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-dna"></i></div>
                        <h3 data-i18n-es="Factores Genéticos" data-i18n-en="Genetic Factors">Genetic Factors</h3>
                        <p data-i18n-es="Las personas con antecedentes familiares tienen mayor riesgo. Aunque la genética no determina por sí sola la severidad, sí influye en su aparición." data-i18n-en="People with a family history of scoliosis are at increased risk for scoliosis. Although genetics alone does not determine the severity of scoliosis, it may contribute to its occurrence.">People with a family history of scoliosis are at increased risk for scoliosis. Although genetics alone does not determine the severity of scoliosis, it may contribute to its occurrence.</p>
                    </div>

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-child"></i></div>
                        <h3 data-i18n-es="Crecimiento Asimétrico en la Infancia" data-i18n-en="Abnormal Growth During Childhood">Abnormal Growth During Childhood</h3>
                        <p data-i18n-es="Cuando un lado de la columna crece más rápido que el otro, pueden originarse curvaturas anormales que progresan si no se tratan a tiempo." data-i18n-en="When one side of the spine grows faster than the other, abnormal curvature can occur. This type of scoliosis can progress over time if left untreated.">When one side of the spine grows faster than the other, abnormal curvature can occur. This type of scoliosis can progress over time if left untreated.</p>
                    </div>

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-person-walking"></i></div>
                        <h3 data-i18n-es="Hábitos Posturales Inadecuados" data-i18n-en="Poor Posture Habits">Poor Posture Habits</h3>
                        <p data-i18n-es="Aunque la mala postura no origina escoliosis directamente, malos hábitos prolongados como encorvarse o cargar mochilas pesadas pueden agravar los desbalances." data-i18n-en="Although poor posture does not cause scoliosis, prolonged bad habits, such as slouching or carrying heavy backpacks incorrectly, can worsen existing imbalances in the spine.">Although poor posture does not cause scoliosis, prolonged bad habits, such as slouching or carrying heavy backpacks incorrectly, can worsen existing imbalances in the spine.</p>
                    </div>

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3 data-i18n-es="Condiciones Neuromusculares" data-i18n-en="Neuromuscular Conditions">Neuromuscular Conditions</h3>
                        <p data-i18n-es="Asociada a afecciones como parálisis cerebral o distrofia muscular que debilitan el soporte muscular de la columna vertebral." data-i18n-en="Neuromuscular scoliosis is associated with disorders that affect muscle control and strength, such as cerebral palsy, muscular dystrophy and spinal muscular atrophy. These conditions weaken the muscles that support the spine, resulting in an irregular curvature.">Neuromuscular scoliosis is associated with disorders that affect muscle control and strength, such as cerebral palsy, muscular dystrophy and spinal muscular atrophy. These conditions weaken the muscles that support the spine, resulting in an irregular curvature.</p>
                    </div>

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-bolt"></i></div>
                        <h3 data-i18n-es="Lesiones Espinales o Infecciones" data-i18n-en="Spinal Injuries or Infections">Spinal Injuries or Infections</h3>
                        <p data-i18n-es="Traumatismos o fracturas pueden alterar la estructura normal de las vértebras e incrementar el riesgo de desviación." data-i18n-en="Injuries to the spine, such as fractures or trauma, can alter the normal structure of the spine. In addition, infections caused by bacteria, fungi or parasites can weaken spinal tissues, increasing the risk of curvature.">Injuries to the spine, such as fractures or trauma, can alter the normal structure of the spine. In addition, infections caused by bacteria, fungi or parasites can weaken spinal tissues, increasing the risk of curvature.</p>
                    </div>

                    <div class="scol-cause-card">
                        <div class="scol-cause-icon"><i class="fa-solid fa-baby"></i></div>
                        <h3 data-i18n-es="Deformidades Espinales Congénitas" data-i18n-en="Congenital Spinal Deformities">Congenital Spinal Deformities</h3>
                        <p data-i18n-es="Forma poco frecuente presente desde el nacimiento por vértebras o costillas formadas de manera irregular." data-i18n-en="Congenital scoliosis is a rare form of scoliosis present at birth, caused by malformed vertebrae or ribs.">Congenital scoliosis is a rare form of scoliosis present at birth, caused by malformed vertebrae or ribs.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. TREATMENT -->
        <section class="scol-treatment">
            <div class="scol-treatment-inner">
                <div>
                    <div class="scol-section-header">
                        <span class="scol-section-label"><i class="fa-solid fa-hand-holding-medical"></i> <span data-i18n-es="Nuestro Enfoque" data-i18n-en="Our Approach">Our Approach</span></span>
                        <h2 class="scol-section-title" data-i18n-es="¿Cómo Tratamos la Escoliosis?" data-i18n-en="How Do We Treat Scoliosis?">How Do We Treat Scoliosis?</h2>
                    </div>
                    <div class="scol-treatment-steps">
                        <div class="scol-step">
                            <div class="scol-step-number">1</div>
                            <div class="scol-step-body">
                                <h4 data-i18n-es="El Método Schroth" data-i18n-en="The Schroth Method">The Schroth Method</h4>
                                <p data-i18n-es="Utilizamos el <strong>Método Schroth</strong> para escoliosis, el cual incorpora ejercicios tridimensionales personalizados para corregir la curva y fortalecer la musculatura postural." data-i18n-en="We use the <strong>Schroth Method</strong> for scoliosis treatment, which involves customized exercises for each type of curve. These exercises help to correct the spinal curve and improve posture, stability, and strength.">We use the <strong>Schroth Method</strong> for scoliosis treatment, which involves customized exercises for each type of curve. These exercises help to correct the spinal curve and improve posture, stability, and strength.</p>
                            </div>
                        </div>
                        <div class="scol-step">
                            <div class="scol-step-number">2</div>
                            <div class="scol-step-body">
                                <h4 data-i18n-es="Ejercicios de Pie, Sentado y Acostado" data-i18n-en="Standing, Sitting & Lying Down Exercises">Standing, Sitting &amp; Lying Down Exercises</h4>
                                <p data-i18n-es="La terapia incluye ejercicios variados utilizando pelotas de pilates, barras Schroth y postes posturales combinados con respiración guiada." data-i18n-en="The therapy includes standing, sitting, and lying down exercises using therapy balls, poles, and Schroth bars, with a special breathing technique to derotate the spine.">The therapy includes standing, sitting, and lying down exercises using therapy balls, poles, and Schroth bars, with a special breathing technique to derotate the spine.</p>
                            </div>
                        </div>
                        <div class="scol-step">
                            <div class="scol-step-number">3</div>
                            <div class="scol-step-body">
                                <h4 data-i18n-es="Conciencia Postural con Espejos" data-i18n-en="Postural Awareness with Mirrors">Postural Awareness with Mirrors</h4>
                                <p data-i18n-es="El uso de espejos ayuda a los pacientes a visualizar su alineación corporal, facilitando la autocorrección postural continua." data-i18n-en="Mirrors are used to increase awareness of posture, helping patients understand and correct their alignment during therapy sessions.">Mirrors are used to increase awareness of posture, helping patients understand and correct their alignment during therapy sessions.</p>
                            </div>
                        </div>
                        <div class="scol-step">
                            <div class="scol-step-number">4</div>
                            <div class="scol-step-body">
                                <h4 data-i18n-es="Técnica de Respiración Rotacional" data-i18n-en="Special Breathing Technique">Special Breathing Technique</h4>
                                <p data-i18n-es="Incorporamos respiración rotacional específica para desrotar la caja torácica y la columna vertebral desde adentro hacia afuera." data-i18n-en="A specialized breathing technique is incorporated to derotate the spine, working from the inside out to address the three-dimensional nature of scoliotic curves.">A specialized breathing technique is incorporated to derotate the spine, working from the inside out to address the three-dimensional nature of scoliotic curves.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="scol-treatment-aside">
                    <div class="scol-treatment-img">
                        <img src="img/scoliosis/SCOLIOSIS.jpg" alt="Scoliosis therapy at Buddies In Motion" loading="lazy">
                    </div>
                    <div style="background: var(--bg-light); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.75rem; box-shadow: var(--shadow-sm);">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.7rem;">
                            <i class="fa-solid fa-calendar-check" style="color: var(--primary-berry); margin-right: 8px;"></i><span data-i18n-es="¿Listo para Comenzar?" data-i18n-en="Ready to Start?">Ready to Start?</span>
                        </h3>
                        <p style="font-family: var(--font-body); font-size: 0.9rem; color: var(--text-secondary); line-height: 1.65; margin-bottom: 1.25rem;" data-i18n-es="Nuestros fisioterapeutas están listos para diseñar un plan de tratamiento personalizado para ti o tu familiar." data-i18n-en="Our therapists are ready to create a personalized scoliosis treatment plan for you. Contact us today.">
                            Our therapists are ready to create a personalized scoliosis treatment plan for you. Contact us today.
                        </p>
                        <button type="button" class="scol-cta-btn btn-book-appointment" id="scol-cta-treatment">
                            <i class="fa-solid fa-arrow-right"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="scol-why">
            <div class="scol-why-inner">
                <div class="scol-section-header">
                    <span class="scol-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="Por Qué Buddies In Motion" data-i18n-en="Why Buddies In Motion">Why Buddies In Motion</span></span>
                    <h2 class="scol-section-title" data-i18n-es="¿Por Qué Elegirnos?" data-i18n-en="Why Choose Us?">Why Choose Us?</h2>
                    <p class="scol-section-desc" data-i18n-es="Nuestro equipo en Buddies in Motion ofrece tratamiento personalizado basado en el Método Schroth, abordando la curva en todas sus dimensiones." data-i18n-en="Our team at Buddies in Motion offers personalized scoliosis treatment based on the Schroth Method, a 3-D approach that targets the curve from all angles.">Our team at Buddies in Motion offers personalized scoliosis treatment based on the Schroth Method, a 3-D approach that targets the curve from all angles.</p>
                </div>
                <div class="scol-why-grid">
                    <div class="scol-why-card">
                        <div class="scol-why-card-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <h4 data-i18n-es="Abordaje 3D Integral" data-i18n-en="3-D Comprehensive Approach">3-D Comprehensive Approach</h4>
                        <p data-i18n-es="Tratamos la escoliosis desde todos los planos anatómicos mediante la aplicación del método Schroth." data-i18n-en="We address scoliosis from all angles using the Schroth Method, a three-dimensional approach that targets the curve comprehensively.">We address scoliosis from all angles using the Schroth Method, a three-dimensional approach that targets the curve comprehensively.</p>
                    </div>
                    <div class="scol-why-card">
                        <div class="scol-why-card-icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <h4 data-i18n-es="Equipo Altamente Experimentado" data-i18n-en="Experienced Team">Experienced Team</h4>
                        <p data-i18n-es="Con amplia experiencia, brindamos atención dedicada para ayudar a niños y adolescentes a frenar la progresión." data-i18n-en="With extensive experience, we provide individualized care to help children and adolescents improve their posture and prevent scoliosis progression.">With extensive experience, we provide individualized care to help children and adolescents improve their posture and prevent scoliosis progression.</p>
                    </div>
                    <div class="scol-why-card">
                        <div class="scol-why-card-icon"><i class="fa-solid fa-flask"></i></div>
                        <h4 data-i18n-es="Técnicas Avanzadas" data-i18n-en="Advanced Techniques">Advanced Techniques</h4>
                        <p data-i18n-es="Utilizamos lo más actualizado en rehabilitación postural para asegurar avances consistentes." data-i18n-en="We use the latest techniques and therapies to ensure effective and faster recovery, enhancing overall well-being.">We use the latest techniques and therapies to ensure effective and faster recovery, enhancing overall well-being.</p>
                    </div>
                    <div class="scol-why-card">
                        <div class="scol-why-card-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                        <h4 data-i18n-es="Cuidado Personalizado" data-i18n-en="Personalized Care">Personalized Care</h4>
                        <p data-i18n-es="Cada paciente recibe un plan diseñado con precisión según su patrón de curva y necesidades particulares." data-i18n-en="Every patient receives a treatment plan tailored to their specific type of curve and individual needs.">Every patient receives a treatment plan tailored to their specific type of curve and individual needs.</p>
                    </div>
                    <div class="scol-why-card">
                        <div class="scol-why-card-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                        <h4 data-i18n-es="Comodidad y Accesibilidad" data-i18n-en="Convenience and Accessibility">Convenience and Accessibility</h4>
                        <p data-i18n-es="Ofrecemos horarios flexibles y un entorno acogedor y accesible para todos nuestros pacientes." data-i18n-en="We offer flexible hours and a comfortable, accessible environment for all our patients.">We offer flexible hours and a comfortable, accessible environment for all our patients.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="scol-insurance">
            <div class="scol-insurance-inner">
                <div class="scol-insurance-icon" aria-hidden="true"><i class="fa-solid fa-shield-check"></i></div>
                <div class="scol-insurance-content">
                    <h2 data-i18n-es="Aceptamos Seguros Médicos" data-i18n-en="We Accept Insurance">We Accept Insurance</h2>
                    <p data-i18n-es="Ten en cuenta que el <strong>Método Schroth</strong> es un servicio privado especializado ($200 evaluación inicial, $175 sesiones de seguimiento). No obstante, ofrecemos modalidades alternativas combinadas que pueden estar cubiertas por tu seguro médico." data-i18n-en="Please note that the <strong>Schroth Method</strong> for scoliosis treatment is a private pay service. The initial evaluation is $200, with follow-up sessions at $175 each. However, we offer alternative therapies combining Schroth techniques that may be covered by insurance.">Please note that the <strong>Schroth Method</strong> for scoliosis treatment is a private pay service. The initial evaluation is $200, with follow-up sessions at $175 each. However, we offer alternative therapies combining Schroth techniques that may be covered by insurance.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="scol-faq">
            <div class="scol-faq-inner">
                <div class="scol-section-header">
                    <span class="scol-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Preguntas Frecuentes" data-i18n-en="FAQ">FAQ</span></span>
                    <h2 class="scol-section-title" data-i18n-es="Preguntas Frecuentes sobre Escoliosis" data-i18n-en="Frequently Asked Questions">Frequently Asked Questions</h2>
                </div>
                <div class="scol-faq-list" id="scol-faq-list" role="list">

                    <div class="scol-faq-item" role="listitem">
                        <button class="scol-faq-question" aria-expanded="false" id="scol-faq-q1" aria-controls="scol-faq-a1">
                            <span data-i18n-es="¿Cuál es la mejor terapia física para la escoliosis?" data-i18n-en="What is the best physical therapy for scoliosis?">What is the best physical therapy for scoliosis?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="scol-faq-answer" id="scol-faq-a1" role="region" aria-labelledby="scol-faq-q1">
                            <div class="scol-faq-answer-inner" data-i18n-es="El <strong>Método Schroth</strong> es ampliamente reconocido como el estándar de oro no quirúrgico, ya que emplea ejercicios correctivos 3D para estabilizar y desrotar la columna." data-i18n-en="The best physical therapy for scoliosis is the <strong>Schroth Method</strong>, which uses customized exercises to correct posture, strengthen muscles, and prevent curve progression.">The best physical therapy for scoliosis is the <strong>Schroth Method</strong>, which uses customized exercises to correct posture, strengthen muscles, and prevent curve progression.</div>
                        </div>
                    </div>

                    <div class="scol-faq-item" role="listitem">
                        <button class="scol-faq-question" aria-expanded="false" id="scol-faq-q2" aria-controls="scol-faq-a2">
                            <span data-i18n-es="¿Puede la fisioterapia evitar que la escoliosis empeore?" data-i18n-en="Can physical therapy stop scoliosis from progressing?">Can physical therapy stop scoliosis from progressing?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="scol-faq-answer" id="scol-faq-a2" role="region" aria-labelledby="scol-faq-q2">
                            <div class="scol-faq-answer-inner" data-i18n-es="Sí, la terapia física especializada como Schroth fortalece los músculos de soporte y enseña correcciones posturales que previenen el avance de la curva." data-i18n-en="Yes, physical therapy like the <strong>Schroth Method</strong> can help prevent scoliosis from worsening by improving posture and strengthening muscles.">Yes, physical therapy like the <strong>Schroth Method</strong> can help prevent scoliosis from worsening by improving posture and strengthening muscles.</div>
                        </div>
                    </div>

                    <div class="scol-faq-item" role="listitem">
                        <button class="scol-faq-question" aria-expanded="false" id="scol-faq-q3" aria-controls="scol-faq-a3">
                            <span data-i18n-es="¿Cuánto tiempo dura el tratamiento de escoliosis?" data-i18n-en="How long does scoliosis treatment take with physical therapy?">How long does scoliosis treatment take with physical therapy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="scol-faq-answer" id="scol-faq-a3" role="region" aria-labelledby="scol-faq-q3">
                            <div class="scol-faq-answer-inner" data-i18n-es="Un programa regular suele abarcar entre 10 y 20 sesiones de 45 a 60 minutos, complementado con un plan guiado de ejercicios en el hogar." data-i18n-en="Treatment typically lasts 10 to 20 sessions, each 45 minutes to an hour. The patient will also do exercises at home to support progress.">Treatment typically lasts 10 to 20 sessions, each 45 minutes to an hour. The patient will also do exercises at home to support progress.</div>
                        </div>
                    </div>

                    <div class="scol-faq-item" role="listitem">
                        <button class="scol-faq-question" aria-expanded="false" id="scol-faq-q4" aria-controls="scol-faq-a4">
                            <span data-i18n-es="¿El Método Schroth está cubierto por el seguro?" data-i18n-en="Is the Schroth Method covered by insurance for scoliosis treatment?">Is the Schroth Method covered by insurance for scoliosis treatment?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="scol-faq-answer" id="scol-faq-a4" role="region" aria-labelledby="scol-faq-q4">
                            <div class="scol-faq-answer-inner" data-i18n-es="El protocolo específico Schroth se maneja de forma privada, pero disponemos de tratamientos terapéuticos combinados cubiertos por la mayoría de aseguradoras." data-i18n-en="No, the <strong>Schroth Method</strong> is a private-pay service, but we offer alternative therapy options that may be covered by insurance.">No, the <strong>Schroth Method</strong> is a private-pay service, but we offer alternative therapy options that may be covered by insurance.</div>
                        </div>
                    </div>

                    <div class="scol-faq-item" role="listitem">
                        <button class="scol-faq-question" aria-expanded="false" id="scol-faq-q5" aria-controls="scol-faq-a5">
                            <span data-i18n-es="¿A qué edad pueden iniciar terapia los niños?" data-i18n-en="Can children with scoliosis start therapy at any age?">Can children with scoliosis start therapy at any age?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="scol-faq-answer" id="scol-faq-a5" role="region" aria-labelledby="scol-faq-q5">
                            <div class="scol-faq-answer-inner" data-i18n-es="Niños desde los 6 años en adelante pueden iniciar con adaptaciones lúdicas de concienciación. La intervención temprana es la clave para óptimos resultados." data-i18n-en="Yes, children as young as 6 can start therapy. Early intervention is key for the best results.">Yes, children as young as 6 can start therapy. Early intervention is key for the best results.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 9. SUCCESS STORIES + TEAM -->
        <section class="scol-success">
            <div class="scol-success-inner">
                <div class="scol-section-header">
                    <span class="scol-section-label"><i class="fa-solid fa-star"></i> <span data-i18n-es="Resultados" data-i18n-en="Results">Results</span></span>
                    <h2 class="scol-section-title" data-i18n-es="Historias de Éxito" data-i18n-en="Success Stories">Success Stories</h2>
                    <p class="scol-section-desc" style="max-width: 540px; margin: 0 auto;" data-i18n-es="Conoce los testimonios de familias y pacientes que han transformado su movilidad y postura con nosotros." data-i18n-en="Hear from families whose children and patients have experienced positive changes through our physical therapy.">Hear from families whose children and patients have experienced positive changes through our physical therapy.</p>
                </div>
                <a href="testimonios.php" class="scol-success-cta" id="scol-cta-testimonials">
                    <i class="fa-solid fa-comments"></i>
                    <span data-i18n-es="¡Lee más historias de éxito de nuestras familias aquí!" data-i18n-en="Read more success stories from our happy clients here!">Read more success stories from our happy clients here!</span>
                </a>
                <div class="scol-team-banner">
                    <div class="scol-team-banner-content">
                        <h2 data-i18n-es="Nuestro Equipo" data-i18n-en="Our Team">Our Team</h2>
                        <p data-i18n-es="Nuestros fisioterapeutas altamente calificados trabajan mano a mano con las familias para brindar una atención cálida y los tratamientos más eficaces." data-i18n-en="Our skilled physical therapists specialize in treating scoliosis and other musculoskeletal conditions. We collaborate closely with families to provide the highest quality care and develop the most effective treatment plan for each patient.">Our skilled physical therapists specialize in treating scoliosis and other musculoskeletal conditions. We collaborate closely with families to provide the highest quality care and develop the most effective treatment plan for each patient.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    </div>

        <!-- JAVASCRIPT: Mobile nav + FAQ accordion -->
    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>

    <!-- JAVASCRIPT: FAQ Accordion -->
    <script>
        (function () {
            var items = document.querySelectorAll('.scol-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.scol-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.scol-faq-question');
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
