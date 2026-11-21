<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physical Therapy for Cerebral Palsy Treatment in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Physical therapy treatment for cerebral palsy near Jackson Heights, Queens NY. Personalized care, occupational therapy, and innovative treatments to help children reach their full potential. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/cerebral_palsy.css?v=<?= filemtime(__DIR__ . '/styles/cerebral_palsy.css') ?>">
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
                    <img src="img/cerebral_palsy/logo.png" alt="Buddies in Motion" class="logo-image">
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/cerebral_palsy/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/cerebral_palsy/mujer.jpg') center/cover no-repeat;">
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
        <section class="cp-hero" aria-label="Cerebral Palsy Treatment">
            <div class="cp-hero-bg" aria-hidden="true"></div>
            <div class="cp-hero-inner">
                <span class="cp-badge"><i class="fa-solid fa-child-reaching"></i> <span data-i18n-es="Terapia Física" data-i18n-en="Physical Therapy">Physical Therapy</span></span>
                <h1 class="cp-hero-title" data-i18n-es="Tratamiento de Parálisis Cerebral en Queens, NY" data-i18n-en="Physical Therapy for Cerebral Palsy Treatment in Queens, NY">Physical Therapy for Cerebral Palsy Treatment in Queens, NY</h1>
                <p class="cp-hero-subtitle" data-i18n-es="Atención personalizada, terapia ocupacional y tratamientos innovadores para ayudar a los niños a alcanzar su máximo potencial." data-i18n-en="Personalized care, occupational therapy, and innovative treatments to help children reach their full potential.">Personalized care, occupational therapy, and innovative treatments to help children reach their full potential.</p>
                <nav class="cp-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Parálisis Cerebral" data-i18n-en="Cerebral Palsy">Cerebral Palsy</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="cp-intro">
            <div class="cp-intro-inner">
                <div class="cp-intro-image">
                    <img src="img/cerebral_palsy/cerebral_palsy.jpg" alt="Physical therapy for cerebral palsy — Buddies In Motion Queens NY">
                    <span class="cp-intro-image-label"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Terapia Pediátrica Especializada" data-i18n-en="Specialized Pediatric Therapy">Specialized Pediatric Therapy</span></span>
                </div>
                <div class="cp-intro-content">
                    <h2 data-i18n-es="Tratamiento de Parálisis Cerebral <span>en Queens, NY</span>" data-i18n-en="Cerebral Palsy <span>Treatment in Queens, NY</span>">Cerebral Palsy <span>Treatment in Queens, NY</span></h2>
                    <p data-i18n-es="La parálisis cerebral puede presentar desafíos en el movimiento, la coordinación y el control muscular, dificultando las actividades diarias de los niños. En nuestro centro en Queens, NY, brindamos atención compasiva y especializada." data-i18n-en="Cerebral palsy can present challenges in movement, coordination, and muscle control, making everyday activities difficult for children. At our physical therapy center in Queens, NY, we specialize in physical therapy treatment for cerebral palsy, offering personalized care.">Cerebral palsy can present challenges in movement, coordination, and muscle control, making everyday activities difficult for children. At our physical therapy center in Queens, NY, we specialize in physical therapy treatment for cerebral palsy, offering personalized care.</p>
                    <p data-i18n-es="Mediante una combinación de fisioterapia motriz, terapia ocupacional y enfoques neuroconductuales avanzados, acompañamos a cada pequeño para maximizar su autonomía y bienestar." data-i18n-en="Through a combination of physical therapy for cerebral palsy, occupational therapy, and new cerebral palsy treatments, we help children reach their full potential.">Through a combination of physical therapy for cerebral palsy, occupational therapy, and new cerebral palsy treatments, we help children reach their full potential.</p>
                    <button type="button" class="cp-cta-btn btn-book-appointment" id="cp-cta-intro">
                        <i class="fa-solid fa-calendar-check"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="cp-location">
            <div class="cp-location-inner">
                <div class="cp-section-header">
                    <span class="cp-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Nuestra Ubicación" data-i18n-en="Our Location">Our Location</span></span>
                    <h2 class="cp-section-title" data-i18n-es="Tratamiento de Parálisis Cerebral cerca de Jackson Heights en Queens, NY" data-i18n-en="Cerebral Palsy Treatment near Jackson Heights in Queens, NY: Our Locations">Cerebral Palsy Treatment near Jackson Heights in Queens, NY: Our Locations</h2>
                    <p class="cp-section-desc" data-i18n-es="Acceso conveniente y adaptado para sillas de ruedas y carriolas en nuestras instalaciones en Queens." data-i18n-en="We offer convenient access to physical therapy services for cerebral palsy at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.">We offer convenient access to physical therapy services for cerebral palsy at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.</p>
                </div>
                <div class="cp-location-grid">
                    <div class="cp-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12089.318377311361!2d-73.876619!3d40.754775!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1739821625739!5m2!1sen!2sco"
                            width="600" height="450" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Buddies In Motion location map">
                        </iframe>
                    </div>
                    <div class="cp-hours-card">
                        <h3 class="cp-hours-title"><i class="fa-solid fa-clock"></i> <span data-i18n-es="Horarios de Atención" data-i18n-en="Office Hours">Office Hours</span></h3>
                        <p class="cp-hours-note" data-i18n-es="Comprometidos a atenderte dentro de los 15 minutos posteriores a tu hora agendada:" data-i18n-en="We are committed to treating you within 15 minutes of your scheduled appointment time:">We are committed to treating you within 15 minutes of your scheduled appointment time:</p>
                        <ul class="cp-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes a Viernes" data-i18n-en="Monday to Friday">Monday to Friday</span><span class="day-time">11:00 AM - 8:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                        <a href="tel:3474952219" class="cp-cta-btn" id="cp-cta-map" style="margin-top: 0.5rem;">
                            <i class="fa-solid fa-phone"></i> <span data-i18n-es="Llamar (347) 495-2219" data-i18n-en="Call (347) 495-2219">Call (347) 495-2219</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CAUSES -->
        <section class="cp-causes">
            <div class="cp-causes-inner">
                <div class="cp-section-header">
                    <span class="cp-section-label"><i class="fa-solid fa-magnifying-glass"></i> <span data-i18n-es="Comprendiendo la Condición" data-i18n-en="Understanding the Condition">Understanding the Condition</span></span>
                    <h2 class="cp-section-title" data-i18n-es="Algunas de las Causas Comunes Son:" data-i18n-en="Some of the Common Causes Are:">Some of the Common Causes Are:</h2>
                </div>
                <div class="cp-causes-grid">

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3 data-i18n-es="Lesión Cerebral Durante el Embarazo o Parto" data-i18n-en="Brain injury during pregnancy or birth">Brain injury during pregnancy or birth</h3>
                        <p data-i18n-es="Lesiones perinatales originadas por traumatismos obstétricos o daño neurológico en etapas tempranas." data-i18n-en="Brain injuries occurring before or during birth can lead to cerebral palsy. These injuries may result from obstetric trauma, perinatal neurological damage, or skull fractures.">Brain injuries occurring before or during birth can lead to cerebral palsy. These injuries may result from obstetric trauma, perinatal neurological damage, or skull fractures.</p>
                    </div>

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-lungs"></i></div>
                        <h3 data-i18n-es="Falta de Oxígeno en el Parto (Hipoxia)" data-i18n-en="Lack of oxygen during birth">Lack of oxygen during birth</h3>
                        <p data-i18n-es="La privación de oxígeno en el recién nacido (encefalopatía hipóxico-isquémica) puede comprometer áreas motoras del cerebro." data-i18n-en="Neonatal hypoxia, or oxygen deprivation during birth, can cause severe brain damage, including hypoxic-ischemic encephalopathy (HIE), which increases the risk of cerebral palsy.">Neonatal hypoxia, or oxygen deprivation during birth, can cause severe brain damage, including hypoxic-ischemic encephalopathy (HIE), which increases the risk of cerebral palsy.</p>
                    </div>

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-baby"></i></div>
                        <h3 data-i18n-es="Nacimiento Prematuro o Bajo Peso" data-i18n-en="Premature birth">Premature birth</h3>
                        <p data-i18n-es="Bebés prematuros presentan mayor vulnerabilidad neurológica debido a la inmadurez de vasos sanguíneos y tejidos cerebrales." data-i18n-en="Premature babies are at a higher risk of cerebral palsy due to incomplete brain development, infections, or insufficient blood flow. Low birth weight also increases the likelihood of motor impairments.">Premature babies are at a higher risk of cerebral palsy due to incomplete brain development, infections, or insufficient blood flow. Low birth weight also increases the likelihood of motor impairments.</p>
                    </div>

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-virus"></i></div>
                        <h3 data-i18n-es="Infecciones Durante el Embarazo" data-i18n-en="Infections during pregnancy">Infections during pregnancy</h3>
                        <p data-i18n-es="Infecciones como rubéola, toxoplasmosis o citomegalovirus materno pueden generar inflamación y daño tisular fetal." data-i18n-en="Maternal infections like rubella, toxoplasmosis, and cytomegalovirus can lead to brain inflammation and damage in the fetus, increasing the risk of cerebral palsy.">Maternal infections like rubella, toxoplasmosis, and cytomegalovirus can lead to brain inflammation and damage in the fetus, increasing the risk of cerebral palsy.</p>
                    </div>

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-dna"></i></div>
                        <h3 data-i18n-es="Factores Genéticos" data-i18n-en="Genetic factors">Genetic factors</h3>
                        <p data-i18n-es="Mutaciones hereditarias o variantes genéticas que intervienen en la migración neuronal y desarrollo motor." data-i18n-en="Genetic mutations affecting brain development and nerve function may contribute to cerebral palsy. Up to 30% of cases may have a genetic component, with specific gene variants linked to neurological impairment.">Genetic mutations affecting brain development and nerve function may contribute to cerebral palsy. Up to 30% of cases may have a genetic component, with specific gene variants linked to neurological impairment.</p>
                    </div>

                    <div class="cp-cause-card">
                        <div class="cp-cause-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3 data-i18n-es="Desarrollo Cerebral Anómalo" data-i18n-en="Abnormal brain development">Abnormal brain development</h3>
                        <p data-i18n-es="Malformaciones estructurales que alteran las vías de señalización cerebral que controlan el tono muscular y el movimiento." data-i18n-en="Structural brain malformations or developmental abnormalities can disrupt neural connections, leading to movement disorders, poor muscle control, and cerebral palsy.">Structural brain malformations or developmental abnormalities can disrupt neural connections, leading to movement disorders, poor muscle control, and cerebral palsy.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. TREATMENT -->
        <section class="cp-treatment">
            <div class="cp-treatment-inner">
                <div>
                    <div class="cp-section-header">
                        <span class="cp-section-label"><i class="fa-solid fa-hand-holding-medical"></i> <span data-i18n-es="Nuestro Enfoque" data-i18n-en="Our Approach">Our Approach</span></span>
                        <h2 class="cp-section-title" data-i18n-es="¿Cómo Tratamos la Parálisis Cerebral?" data-i18n-en="How Do We Treat Cerebral Palsy?">How Do We Treat Cerebral Palsy?</h2>
                    </div>
                    <div class="cp-treatment-steps">
                        <div class="cp-step">
                            <div class="cp-step-number">1</div>
                            <div class="cp-step-body">
                                <h4 data-i18n-es="Tratamiento de Neurodesarrollo (NDT / Bobath)" data-i18n-en="Neurodevelopmental Treatment (NDT)">Neurodevelopmental Treatment (NDT)</h4>
                                <p data-i18n-es="Aplicamos técnicas NDT para regular el tono muscular, inhibir patrones reflejos anómalos y guiar movimientos funcionales." data-i18n-en="We use NDT techniques to improve motor control, posture, and movement patterns, helping children with cerebral palsy develop better coordination and functional mobility.">We use NDT techniques to improve motor control, posture, and movement patterns, helping children with cerebral palsy develop better coordination and functional mobility.</p>
                            </div>
                        </div>
                        <div class="cp-step">
                            <div class="cp-step-number">2</div>
                            <div class="cp-step-body">
                                <h4 data-i18n-es="Fisioterapia para Fuerza y Flexibilidad" data-i18n-en="Physical Therapy for Strength and Flexibility">Physical Therapy for Strength and Flexibility</h4>
                                <p data-i18n-es="Ejercicios suaves, progresivos y lúdicos para incrementar el rango de movimiento articular y evitar rigideces." data-i18n-en="Our cerebral palsy physical therapy treatment focuses on gentle yet effective exercises to strengthen muscles, improve flexibility, and enhance overall movement.">Our cerebral palsy physical therapy treatment focuses on gentle yet effective exercises to strengthen muscles, improve flexibility, and enhance overall movement.</p>
                            </div>
                        </div>
                        <div class="cp-step">
                            <div class="cp-step-number">3</div>
                            <div class="cp-step-body">
                                <h4 data-i18n-es="Terapia Ocupacional para Actividades Diarias" data-i18n-en="Occupational Therapy for Daily Activities">Occupational Therapy for Daily Activities</h4>
                                <p data-i18n-es="Entrenamiento de motricidad fina, prensión y destrezas para vestirse, alimentarse y participar en el juego escolar." data-i18n-en="We incorporate cerebral palsy treatment occupational therapy to help children develop the skills needed for daily tasks, promoting independence and improving quality of life.">We incorporate cerebral palsy treatment occupational therapy to help children develop the skills needed for daily tasks, promoting independence and improving quality of life.</p>
                            </div>
                        </div>
                        <div class="cp-step">
                            <div class="cp-step-number">4</div>
                            <div class="cp-step-body">
                                <h4 data-i18n-es="Posicionamiento y Técnicas Adaptativas" data-i18n-en="Positioning and Adaptive Techniques">Positioning and Adaptive Techniques</h4>
                                <p data-i18n-es="Orientamos sobre el uso de bipedestadores, asientos ergonómicos y ortesis para prevenir contracturas y deformidades." data-i18n-en="Proper positioning plays a crucial role in reducing muscle strain and preventing contractures. We guide families on supportive techniques to ensure comfort and optimal alignment.">Proper positioning plays a crucial role in reducing muscle strain and preventing contractures. We guide families on supportive techniques to ensure comfort and optimal alignment.</p>
                            </div>
                        </div>
                        <div class="cp-step">
                            <div class="cp-step-number">5</div>
                            <div class="cp-step-body">
                                <h4 data-i18n-es="Educación a la Familia y Plan en Casa" data-i18n-en="Parent Education and Home Exercises">Parent Education and Home Exercises</h4>
                                <p data-i18n-es="Capacitamos a los padres con estrategias sencillas para transferencias, juegos terapéuticos y rutinas diarias." data-i18n-en="We provide parents with essential knowledge on stretches, exercises, and positioning strategies, allowing them to support their child’s progress beyond therapy sessions.">We provide parents with essential knowledge on stretches, exercises, and positioning strategies, allowing them to support their child’s progress beyond therapy sessions.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Innovation Highlight -->
                    <div class="cp-innovation-box">
                        <i class="fa-solid fa-lightbulb"></i>
                        <div>
                            <h4 data-i18n-es="Tratamientos Innovadores y de Vanguardia" data-i18n-en="Innovative and New Treatments for Cerebral Palsy">Innovative and New Treatments for Cerebral Palsy</h4>
                            <p data-i18n-es="Nuestro equipo se mantiene a la vanguardia médica incorporando abordajes basados en neuroplasticidad para maximizar la rehabilitación de cada niño en Queens, NY." data-i18n-en="Our team stays updated on the latest advancements, integrating evidence-based approaches to optimize treatment outcomes for children with cerebral palsy in Queens, NY.">Our team stays updated on the latest advancements, integrating evidence-based approaches to optimize treatment outcomes for children with cerebral palsy in Queens, NY.</p>
                        </div>
                    </div>
                </div>

                <div class="cp-treatment-aside">
                    <div class="cp-treatment-img">
                        <img src="img/cerebral_palsy/cerebral_palsy.jpg" alt="Cerebral Palsy therapy at Buddies In Motion" loading="lazy">
                    </div>
                    <div style="background: var(--bg-light); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.75rem; box-shadow: var(--shadow-sm);">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.7rem;">
                            <i class="fa-solid fa-calendar-check" style="color: var(--primary-berry); margin-right: 8px;"></i><span data-i18n-es="¿Listo para Comenzar?" data-i18n-en="Ready to Start?">Ready to Start?</span>
                        </h3>
                        <p style="font-family: var(--font-body); font-size: 0.9rem; color: var(--text-secondary); line-height: 1.65; margin-bottom: 1.25rem;" data-i18n-es="Nuestros experimentados terapeutas están listos para diseñar el programa ideal para tu hijo(a)." data-i18n-en="Our experienced therapists are ready to create a personalized treatment plan for your child. Contact us today.">
                            Our experienced therapists are ready to create a personalized treatment plan for your child. Contact us today.
                        </p>
                        <button type="button" class="cp-cta-btn btn-book-appointment" id="cp-cta-treatment">
                            <i class="fa-solid fa-arrow-right"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="cp-why">
            <div class="cp-why-inner">
                <div class="cp-section-header">
                    <span class="cp-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="Por Qué Buddies In Motion" data-i18n-en="Why Buddies In Motion">Why Buddies In Motion</span></span>
                    <h2 class="cp-section-title" data-i18n-es="¿Por Qué Elegirnos?" data-i18n-en="Why Choose Us?">Why Choose Us?</h2>
                    <p class="cp-section-desc" data-i18n-es="Especialistas dedicados a potenciar la movilidad, confort y calidad de vida de niños con desafíos neurológicos." data-i18n-en="Our team at Buddies in Motion specializes in treating children with cerebral palsy. We provide a compassionate, individualized approach with therapies designed to enhance movement, improve quality of life, and help children reach their full potential.">Our team at Buddies in Motion specializes in treating children with cerebral palsy. We provide a compassionate, individualized approach with therapies designed to enhance movement, improve quality of life, and help children reach their full potential.</p>
                </div>
                <div class="cp-why-grid">
                    <div class="cp-why-card">
                        <div class="cp-why-card-icon"><i class="fa-solid fa-heart"></i></div>
                        <h4 data-i18n-es="Atención Cálida y Compasiva" data-i18n-en="Compassionate Care">Compassionate Care</h4>
                        <p data-i18n-es="Creamos un ambiente estimulante donde cada niño se siente feliz, motivado y respetado." data-i18n-en="We provide a warm, nurturing environment where children feel encouraged, safe, and motivated during every session.">We provide a warm, nurturing environment where children feel encouraged, safe, and motivated during every session.</p>
                    </div>
                    <div class="cp-why-card">
                        <div class="cp-why-card-icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <h4 data-i18n-es="Terapeutas Especialistas" data-i18n-en="Specialized Therapists">Specialized Therapists</h4>
                        <p data-i18n-es="Profesionales formados con vasta experiencia en neurología pediátrica y rehabilitación motriz." data-i18n-en="Our therapists have extensive clinical experience in pediatric neurological conditions and specialized movement therapies.">Our therapists have extensive clinical experience in pediatric neurological conditions and specialized movement therapies.</p>
                    </div>
                    <div class="cp-why-card">
                        <div class="cp-why-card-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
                        <h4 data-i18n-es="Enfoque Individualizado" data-i18n-en="Individualized Approach">Individualized Approach</h4>
                        <p data-i18n-es="Planes a la medida según las habilidades motrices y metas funcionales únicas de cada paciente." data-i18n-en="Every child receives a customized therapy plan tailored to their unique functional needs, abilities, and developmental goals.">Every child receives a customized therapy plan tailored to their unique functional needs, abilities, and developmental goals.</p>
                    </div>
                    <div class="cp-why-card">
                        <div class="cp-why-card-icon"><i class="fa-solid fa-people-roof"></i></div>
                        <h4 data-i18n-es="Colaboración Familiar" data-i18n-en="Family Collaboration">Family Collaboration</h4>
                        <p data-i18n-es="Acompañamos a los padres en todo momento con guía práctica para el hogar." data-i18n-en="We work in close partnership with parents and caregivers, offering home exercise guidance and ongoing supportive strategies.">We work in close partnership with parents and caregivers, offering home exercise guidance and ongoing supportive strategies.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="cp-insurance">
            <div class="cp-insurance-inner">
                <div class="cp-insurance-icon" aria-hidden="true"><i class="fa-solid fa-shield-check"></i></div>
                <div class="cp-insurance-content">
                    <h2 data-i18n-es="Aceptamos Seguros Médicos" data-i18n-en="We Accept Insurance">We Accept Insurance</h2>
                    <p data-i18n-es="Aceptamos una amplia variedad de seguros y programas de salud para asegurar que tu hijo reciba la atención necesaria sin complicaciones financieras." data-i18n-en="We accept a variety of insurance plans to help ensure that children with cerebral palsy can access the care they need without financial concerns. Please contact us for more information about your insurance options.">We accept a variety of insurance plans to help ensure that children with cerebral palsy can access the care they need without financial concerns. Please contact us for more information about your insurance options.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="cp-faq">
            <div class="cp-faq-inner">
                <div class="cp-section-header" style="text-align: center;">
                    <span class="cp-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Preguntas Frecuentes" data-i18n-en="FAQ">FAQ</span></span>
                    <h2 class="cp-section-title" data-i18n-es="Preguntas Frecuentes sobre Parálisis Cerebral" data-i18n-en="Frequently Asked Questions">Frequently Asked Questions</h2>
                </div>
                <div class="cp-faq-list" id="cp-faq-list" role="list">

                    <div class="cp-faq-item" role="listitem">
                        <button class="cp-faq-question" aria-expanded="false" id="cp-faq-q1" aria-controls="cp-faq-a1">
                            <span data-i18n-es="¿Cuál es la mejor terapia física para la parálisis cerebral?" data-i18n-en="What is the best physical therapy for cerebral palsy?">What is the best physical therapy for cerebral palsy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="cp-faq-answer" id="cp-faq-a1" role="region" aria-labelledby="cp-faq-q1">
                            <div class="cp-faq-answer-inner" data-i18n-es="La combinación de Terapia de Neurodesarrollo (NDT / Bobath), estiramientos, fortalecimiento y entrenamiento de marcha funcional adaptado a cada niño." data-i18n-en="The best therapy involves <strong>Neurodevelopmental Therapy (NDT)</strong>, combined with strength exercises, stretching, and functional movement techniques, tailored to each child’s needs.">The best therapy involves <strong>Neurodevelopmental Therapy (NDT)</strong>, combined with strength exercises, stretching, and functional movement techniques, tailored to each child’s needs.</div>
                        </div>
                    </div>

                    <div class="cp-faq-item" role="listitem">
                        <button class="cp-faq-question" aria-expanded="false" id="cp-faq-q2" aria-controls="cp-faq-a2">
                            <span data-i18n-es="¿Cuáles son las 3 terapias clave para la parálisis cerebral?" data-i18n-en="What are 3 treatments that help cope with cerebral palsy?">What are 3 treatments that help cope with cerebral palsy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="cp-faq-answer" id="cp-faq-a2" role="region" aria-labelledby="cp-faq-q2">
                            <div class="cp-faq-answer-inner" data-i18n-es="Las 3 disciplinas fundamentales son la <strong>fisioterapia motriz, la terapia ocupacional y la fonoaudiología / terapia del habla</strong>, trabajando de forma coordinada." data-i18n-en="Three treatments that help include <strong>physical therapy, occupational therapy, and speech therapy</strong>. These therapies work together to improve mobility, communication, and daily life skills.">Three treatments that help include <strong>physical therapy, occupational therapy, and speech therapy</strong>. These therapies work together to improve mobility, communication, and daily life skills.</div>
                        </div>
                    </div>

                    <div class="cp-faq-item" role="listitem">
                        <button class="cp-faq-question" aria-expanded="false" id="cp-faq-q3" aria-controls="cp-faq-a3">
                            <span data-i18n-es="¿Qué tan temprano puede comenzar la terapia?" data-i18n-en="How early can therapy start for children with cerebral palsy?">How early can therapy start for children with cerebral palsy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="cp-faq-answer" id="cp-faq-a3" role="region" aria-labelledby="cp-faq-q3">
                            <div class="cp-faq-answer-inner" data-i18n-es="Puede comenzar desde los primeros meses de vida a través de programas de estimulación temprana e intervención oportuna." data-i18n-en="Therapy can start <strong>as early as birth</strong>. Early intervention is key to improving motor skills and overall development.">Therapy can start <strong>as early as birth</strong>. Early intervention is key to improving motor skills and overall development.</div>
                        </div>
                    </div>

                    <div class="cp-faq-item" role="listitem">
                        <button class="cp-faq-question" aria-expanded="false" id="cp-faq-q4" aria-controls="cp-faq-a4">
                            <span data-i18n-es="¿Cuánto tiempo durará el tratamiento terapéutico?" data-i18n-en="How long will my child need therapy for cerebral palsy?">How long will my child need therapy for cerebral palsy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="cp-faq-answer" id="cp-faq-a4" role="region" aria-labelledby="cp-faq-q4">
                            <div class="cp-faq-answer-inner" data-i18n-es="Varía según el cuadro de cada niño. En general es un acompañamiento evolutivo continuo que se adapta a las diferentes etapas de crecimiento y desarrollo." data-i18n-en="The duration of therapy varies depending on the child’s condition and progress. Some children may need therapy for several months, while others may benefit from ongoing treatment as they grow.">The duration of therapy varies depending on the child’s condition and progress. Some children may need therapy for several months, while others may benefit from ongoing treatment as they grow.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 9. SUCCESS STORIES + TEAM -->
        <section class="cp-success">
            <div class="cp-success-inner">
                <div class="cp-section-header">
                    <span class="cp-section-label"><i class="fa-solid fa-star"></i> <span data-i18n-es="Resultados" data-i18n-en="Results">Results</span></span>
                    <h2 class="cp-section-title" data-i18n-es="Historias de Éxito" data-i18n-en="Success Stories">Success Stories</h2>
                    <p class="cp-section-desc" style="max-width: 540px; margin: 0 auto;" data-i18n-es="Conoce los testimonios de superación de nuestros valientes niños y sus familias." data-i18n-en="Hear from families whose children have experienced meaningful improvements through our specialized therapies.">Hear from families whose children have experienced meaningful improvements through our specialized therapies.</p>
                </div>
                <a href="testimonios.php" class="cp-success-cta" id="cp-cta-testimonials">
                    <i class="fa-solid fa-comments"></i>
                    <span data-i18n-es="¡Lee más historias de éxito de nuestras familias aquí!" data-i18n-en="Read more success stories from our happy clients here!">Read more success stories from our happy clients here!</span>
                </a>
                <div class="cp-team-banner">
                    <div class="cp-team-banner-content">
                        <h2 data-i18n-es="Nuestro Equipo" data-i18n-en="Our Team">Our Team</h2>
                        <p data-i18n-es="Nuestro equipo de fisioterapeutas está profundamente comprometido con el bienestar, la inclusión y el progreso de cada niño." data-i18n-en="Our team of highly trained physical therapists is dedicated to working with children with cerebral palsy. We collaborate closely with families to create customized treatment plans that maximize progress and improve mobility.">Our team of highly trained physical therapists is dedicated to working with children with cerebral palsy. We collaborate closely with families to create customized treatment plans that maximize progress and improve mobility.</p>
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
            var items = document.querySelectorAll('.cp-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.cp-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.cp-faq-question');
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
