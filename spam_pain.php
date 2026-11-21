<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physical Therapy for Spasm and Pain Treatment in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Physical therapy for muscle spasms and pain near Jackson Heights, Queens NY. Personalized treatments, exercises for back and neck spasms, and advanced pain management. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/spam_pain.css?v=<?= filemtime(__DIR__ . '/styles/spam_pain.css') ?>">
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
        <section class="sp-hero" aria-label="Spasm and Pain Treatment">
            <div class="sp-hero-bg" aria-hidden="true"></div>
            <div class="sp-hero-inner">
                <span class="sp-badge"><i class="fa-solid fa-hand-holding-medical"></i> <span data-i18n-es="Fisioterapia Especializada" data-i18n-en="Physical Therapy">Physical Therapy</span></span>
                <h1 class="sp-hero-title" data-i18n-es="Fisioterapia para Tratamiento de Espasmos y Dolor en Queens, NY" data-i18n-en="Physical Therapy for Spasm and Pain Treatment in Queens, NY">Physical Therapy for Spasm and Pain Treatment in Queens, NY</h1>
                <p class="sp-hero-subtitle" data-i18n-es="Tratamientos especializados para aliviar el dolor y restaurar la movilidad mediante ejercicios específicos de fisioterapia y manejo avanzado del dolor." data-i18n-en="Specialized treatments to relieve pain and restore mobility through targeted physical therapy exercises and advanced pain management.">Specialized treatments to relieve pain and restore mobility through targeted physical therapy exercises and advanced pain management.</p>
                <nav class="sp-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Espasmos y Dolor" data-i18n-en="Spasm &amp; Pain">Spasm &amp; Pain</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="sp-intro">
            <div class="sp-intro-inner">
                <div class="sp-intro-image">
                    <img src="img/scoliosis/scoliosis_radio.jpg" alt="Physical therapy for spasm and pain — Buddies In Motion Queens NY">
                    <span class="sp-intro-image-label"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Terapia Especializada" data-i18n-en="Specialized Therapy">Specialized Therapy</span></span>
                </div>
                <div class="sp-intro-content">
                    <h2><span data-i18n-es="Alivio de Espasmos y Dolor " data-i18n-en="Spasm and Pain ">Spasm and Pain </span><span data-i18n-es="en Queens, NY" data-i18n-en="Relief in Queens, NY">Relief in Queens, NY</span></h2>
                    <p data-i18n-es="Los espasmos musculares y el dolor crónico pueden afectar significativamente la vida diaria, dificultando el movimiento y reduciendo el bienestar general. Ya sea que experimente espasmos de espalda, tensión en el cuello o molestias persistentes, nuestro centro de fisioterapia en Queens ofrece tratamientos especializados para aliviar el dolor y restaurar la movilidad." data-i18n-en="Muscle spasms and chronic pain can significantly impact daily life, making movement difficult and reducing overall well-being. Whether you’re experiencing back spasms, neck tension, or persistent discomfort, our physical therapy center in Queens offers specialized treatments to relieve pain and restore mobility.">Muscle spasms and chronic pain can significantly impact daily life, making movement difficult and reducing overall well-being. Whether you’re experiencing back spasms, neck tension, or persistent discomfort, our <strong>physical therapy center in Queens</strong> offers specialized treatments to relieve pain and restore mobility.</p>
                    <p data-i18n-es="A través de ejercicios dirigidos para espasmos cervicales y lumbares, técnicas avanzadas de control del dolor y atención personalizada, ayudamos a los pacientes a recuperar su fuerza y prevenir futuros episodios." data-i18n-en="Through targeted physical therapy exercises for back and neck spasms, advanced pain management techniques, and personalized care, we help patients regain strength and prevent future episodes.">Through targeted physical therapy exercises for back and neck spasms, advanced pain management techniques, and personalized care, we help patients regain strength and prevent future episodes.</p>
                    <button type="button" class="sp-cta-btn btn-book-appointment" id="sp-cta-intro">
                        <i class="fa-solid fa-calendar-check"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="sp-location">
            <div class="sp-location-inner">
                <div class="sp-section-header">
                    <span class="sp-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Nuestra Ubicación" data-i18n-en="Our Location">Our Location</span></span>
                    <h2 class="sp-section-title" data-i18n-es="Tratamiento de Espasmos y Dolor cerca de Jackson Heights en Queens, NY: Nuestras Sedes" data-i18n-en="Spasm and Pain Treatment near Jackson Heights in Queens, NY: Our Locations">Spasm and Pain Treatment near Jackson Heights in Queens, NY: Our Locations</h2>
                    <p class="sp-section-desc" data-i18n-es="Ofrecemos acceso conveniente a servicios de fisioterapia para el alivio de espasmos musculares y dolor en nuestras instalaciones de Queens, equipadas con tecnología moderna para brindar la mejor atención." data-i18n-en="We offer convenient access to physical therapy services for muscle spasms and pain relief at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.">We offer convenient access to physical therapy services for muscle spasms and pain relief at our location in Queens. Our facility is equipped with modern technology to provide the best possible treatment.</p>
                </div>
                <div class="sp-location-grid">
                    <div class="sp-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12089.318377311361!2d-73.876619!3d40.754775!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1739821625739!5m2!1sen!2sco"
                            width="600" height="450" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Buddies In Motion location map">
                        </iframe>
                    </div>
                    <div class="sp-hours-card">
                        <h3 class="sp-hours-title"><i class="fa-solid fa-clock"></i> <span data-i18n-es="Horarios de Atención" data-i18n-en="Office Hours">Office Hours</span></h3>
                        <p class="sp-hours-note" data-i18n-es="Nos comprometemos a atenderte dentro de los 15 minutos de tu hora de cita programada:" data-i18n-en="We are committed to treating you within 15 minutes of your scheduled appointment time:">We are committed to treating you within 15 minutes of your scheduled appointment time:</p>
                        <ul class="sp-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes a Viernes" data-i18n-en="Monday to Friday">Monday to Friday</span><span class="day-time">11:00 AM - 8:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                        <a href="tel:3474952219" class="sp-cta-btn" id="sp-cta-map" style="margin-top: 0.5rem;">
                            <i class="fa-solid fa-phone"></i> <span data-i18n-es="Llamar al (347) 495-2219" data-i18n-en="Call (347) 495-2219">Call (347) 495-2219</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CAUSES -->
        <section class="sp-causes">
            <div class="sp-causes-inner">
                <div class="sp-section-header">
                    <span class="sp-section-label"><i class="fa-solid fa-magnifying-glass"></i> <span data-i18n-es="Comprendiendo la Condición" data-i18n-en="Understanding the Condition">Understanding the Condition</span></span>
                    <h2 class="sp-section-title" data-i18n-es="Algunas de las Causas Más Comunes Son:" data-i18n-en="Some of the Common Causes Are:">Some of the Common Causes Are:</h2>
                </div>
                <div class="sp-causes-grid">

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-dumbbell"></i></div>
                        <h3 data-i18n-es="Sobrecarga o distensión muscular" data-i18n-en="Muscle overuse or strain">Muscle overuse or strain</h3>
                        <p data-i18n-es="El sobreuso muscular puede provocar espasmos y dolor. La fisioterapia ayuda a reducir la inflamación y mejorar la movilidad mediante estiramientos específicos y fortalecimiento progresivo." data-i18n-en="Muscle overuse or strain can cause spasms and pain. Physical therapy for muscle spasms helps reduce inflammation and improve mobility through specific stretches and exercises. Techniques such as manual therapy and progressive strengthening can prevent future injuries.">Muscle overuse or strain can cause spasms and pain. Physical therapy for muscle spasms helps reduce inflammation and improve mobility through specific stretches and exercises. Techniques such as manual therapy and progressive strengthening can prevent future injuries.</p>
                    </div>

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-bolt-lightning"></i></div>
                        <h3 data-i18n-es="Nervios pinzados o comprimidos" data-i18n-en="Pinched nerves">Pinched nerves</h3>
                        <p data-i18n-es="Un nervio pinzado puede causar dolor agudo, hormigueo y debilidad muscular. La fisioterapia se enfoca en liberar la presión con estiramientos, fortalecimiento y terapia manual." data-i18n-en="A pinched nerve can cause sharp pain, tingling, and muscle weakness. Physical therapy for back pain and muscle spasms focuses on relieving pressure with stretching, strengthening, and manual therapy exercises. Therapies such as pain reprocessing therapy can help reduce the perception of pain.">A pinched nerve can cause sharp pain, tingling, and muscle weakness. Physical therapy for back pain and muscle spasms focuses on relieving pressure with stretching, strengthening, and manual therapy exercises. Therapies such as pain reprocessing therapy can help reduce the perception of pain.</p>
                    </div>

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-bone"></i></div>
                        <h3 data-i18n-es="Desalineación de la columna vertebral" data-i18n-en="Spinal misalignment">Spinal misalignment</h3>
                        <p data-i18n-es="La desalineación de la columna puede provocar contracturas musculares y malestar crónico. La terapia incluye ejercicios para mejorar la postura y fortalecer los músculos de soporte." data-i18n-en="Misalignment of the spine can lead to muscle spasms and chronic discomfort. Physical therapy for neck and back pain includes exercises to improve posture and strengthen supporting muscles. Chiropractic techniques and manual therapy may also be used.">Misalignment of the spine can lead to muscle spasms and chronic discomfort. Physical therapy for neck and back pain includes exercises to improve posture and strengthen supporting muscles. Chiropractic techniques and manual therapy may also be used.</p>
                    </div>

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-hand-holding-medical"></i></div>
                        <h3 data-i18n-es="Condiciones crónicas (ej. artritis)" data-i18n-en="Chronic conditions (e.g., arthritis)">Chronic conditions (e.g., arthritis)</h3>
                        <p data-i18n-es="Afecciones como la artritis pueden generar rigidez e inflamación. La fisioterapia para el dolor crónico mejora la movilidad mediante ejercicios de bajo impacto, termoterapia y estiramientos guiados." data-i18n-en="Chronic conditions like arthritis can cause inflammation and muscle spasms. Physical therapy for chronic pain helps improve mobility and reduce stiffness with low-impact exercises, heat therapy, and guided stretches.">Chronic conditions like arthritis can cause inflammation and muscle spasms. Physical therapy for chronic pain helps improve mobility and reduce stiffness with low-impact exercises, heat therapy, and guided stretches.</p>
                    </div>

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-person-walking"></i></div>
                        <h3 data-i18n-es="Mala postura ergonómica" data-i18n-en="Poor posture">Poor posture</h3>
                        <p data-i18n-es="Una postura inadecuada genera tensión muscular constante y dolor recurrente. El tratamiento incluye reeducación postural, fortalecimiento y técnicas de relajación para aliviar la carga muscular." data-i18n-en="Improper posture can lead to muscle tension and persistent pain. Physical therapy for muscle spasms in the neck and back includes postural correction, strengthening exercises, and relaxation techniques to reduce the load on the muscles.">Improper posture can lead to muscle tension and persistent pain. Physical therapy for muscle spasms in the neck and back includes postural correction, strengthening exercises, and relaxation techniques to reduce the load on the muscles.</p>
                    </div>

                    <div class="sp-cause-card">
                        <div class="sp-cause-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3 data-i18n-es="Estrés o tensión emocional" data-i18n-en="Stress or emotional tension">Stress or emotional tension</h3>
                        <p data-i18n-es="El estrés y la ansiedad desencadenan contracturas musculares. Técnicas como la respiración diafragmática, terapia manual y estiramientos ayudan a relajar los tejidos y restaurar el bienestar." data-i18n-en="Stress and anxiety can cause muscle spasms and contractures. Techniques such as physical therapy for neck and shoulder pain, diaphragmatic breathing exercises, and physical therapy help relax muscles and improve mobility. Physical activity such as yoga or pilates can also help reduce tension.">Stress and anxiety can cause muscle spasms and contractures. Techniques such as physical therapy for neck and shoulder pain, diaphragmatic breathing exercises, and physical therapy help relax muscles and improve mobility. Physical activity such as yoga or pilates can also help reduce tension.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. TREATMENT -->
        <section class="sp-treatment">
            <div class="sp-treatment-inner">
                <div>
                    <div class="sp-section-header">
                        <span class="sp-section-label"><i class="fa-solid fa-hand-holding-medical"></i> <span data-i18n-es="Nuestro Enfoque" data-i18n-en="Our Approach">Our Approach</span></span>
                        <h2 class="sp-section-title" data-i18n-es="¿Cómo Tratamos los Espasmos y el Dolor?" data-i18n-en="How Do We Treat Spasms and Pain?">How Do We Treat Spasms and Pain?</h2>
                    </div>
                    <div class="sp-treatment-steps">
                        <div class="sp-step">
                            <div class="sp-step-number">1</div>
                            <div class="sp-step-body">
                                <h4 data-i18n-es="Relajación Muscular Dirigida" data-i18n-en="Targeted Muscle Relaxation">Targeted Muscle Relaxation</h4>
                                <p data-i18n-es="Utilizamos técnicas especializadas para liberar la tensión muscular y aumentar la movilidad, adaptando cada sesión a las necesidades individuales." data-i18n-en="We use specialized techniques to release muscle tightness and enhance mobility, tailoring each approach to the individual’s needs.">We use specialized techniques to release muscle tightness and enhance mobility, tailoring each approach to the individual’s needs.</p>
                            </div>
                        </div>
                        <div class="sp-step">
                            <div class="sp-step-number">2</div>
                            <div class="sp-step-body">
                                <h4 data-i18n-es="Terapia del Neurodesarrollo (NDT)" data-i18n-en="Neurodevelopmental Therapy (NDT)">Neurodevelopmental Therapy (NDT)</h4>
                                <p data-i18n-es="Este método se enfoca en mejorar los patrones de movimiento y el control motor, abordando la actividad muscular anormal y promoviendo una mejor coordinación." data-i18n-en="This method focuses on improving movement patterns and motor control, addressing abnormal muscle activity and promoting better coordination.">This method focuses on improving movement patterns and motor control, addressing abnormal muscle activity and promoting better coordination.</p>
                            </div>
                        </div>
                        <div class="sp-step">
                            <div class="sp-step-number">3</div>
                            <div class="sp-step-body">
                                <h4 data-i18n-es="Estrategias de Posicionamiento Adecuado" data-i18n-en="Proper Positioning Strategies">Proper Positioning Strategies</h4>
                                <p data-i18n-es="Brindamos orientación para mantener una postura correcta durante las actividades diarias y el descanso, reduciendo la sobrecarga y favoreciendo la alineación natural." data-i18n-en="We provide guidance on maintaining correct posture throughout daily activities and rest to minimize muscle strain and support natural alignment.">We provide guidance on maintaining correct posture throughout daily activities and rest to minimize muscle strain and support natural alignment.</p>
                            </div>
                        </div>
                        <div class="sp-step">
                            <div class="sp-step-number">4</div>
                            <div class="sp-step-body">
                                <h4 data-i18n-es="Participación y Educación Familiar" data-i18n-en="Parent Involvement and Education">Parent Involvement and Education</h4>
                                <p data-i18n-es="Capacitamos a las familias y cuidadores con técnicas prácticas, estiramientos y ejercicios para consolidar los avances terapéuticos en casa." data-i18n-en="We equip caregivers with practical techniques, including exercises and stretches, to reinforce therapy progress at home.">We equip caregivers with practical techniques, including exercises and stretches, to reinforce therapy progress at home.</p>
                            </div>
                        </div>
                        <div class="sp-step">
                            <div class="sp-step-number">5</div>
                            <div class="sp-step-body">
                                <h4 data-i18n-es="Estiramientos Suaves y Fortalecimiento" data-i18n-en="Gentle Stretching and Strengthening">Gentle Stretching and Strengthening</h4>
                                <p data-i18n-es="Incorporamos ejercicios indoloros para incrementar la flexibilidad y resistencia muscular, permitiendo movimientos más fluidos y cómodos." data-i18n-en="Our therapy incorporates pain-free exercises designed to improve flexibility and muscle strength, facilitating smoother and more comfortable movement.">Our therapy incorporates pain-free exercises designed to improve flexibility and muscle strength, facilitating smoother and more comfortable movement.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sp-treatment-aside">
                    <div class="sp-treatment-img">
                        <img src="img/scoliosis/SPASM_PAIN.jpg" alt="Muscle spasm and pain therapy at Buddies In Motion" loading="lazy">
                    </div>
                    <div style="background: var(--bg-light); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.75rem; box-shadow: var(--shadow-sm);">
                        <h3 style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.7rem;">
                            <i class="fa-solid fa-calendar-check" style="color: var(--primary-berry); margin-right: 8px;"></i><span data-i18n-es="¿Listo para Sentirte Mejor?" data-i18n-en="Ready for Relief?">Ready for Relief?</span>
                        </h3>
                        <p style="font-family: var(--font-body); font-size: 0.9rem; color: var(--text-secondary); line-height: 1.65; margin-bottom: 1.25rem;" data-i18n-es="Nuestros fisioterapeutas experimentados están listos para diseñar un plan personalizado para ti. Contáctanos hoy mismo." data-i18n-en="Our experienced physical therapists are ready to create a customized treatment plan for you. Contact us today.">
                            Our experienced physical therapists are ready to create a customized treatment plan for you. Contact us today.
                        </p>
                        <button type="button" class="sp-cta-btn btn-book-appointment" id="sp-cta-treatment">
                            <i class="fa-solid fa-arrow-right"></i> <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="sp-why">
            <div class="sp-why-inner">
                <div class="sp-section-header">
                    <span class="sp-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="Por Qué Buddies In Motion" data-i18n-en="Why Buddies In Motion">Why Buddies In Motion</span></span>
                    <h2 class="sp-section-title" data-i18n-es="¿Por Qué Elegirnos?" data-i18n-en="Why Choose Us?">Why Choose Us?</h2>
                    <p class="sp-section-desc" data-i18n-es="En Buddies in Motion, nos especializamos en el tratamiento del dolor y los espasmos musculares con fisioterapia individualizada. Nuestro equipo experimentado trabaja de cerca con cada paciente para aliviar el dolor, mejorar la flexibilidad y restaurar la funcionalidad." data-i18n-en="At Buddies in Motion, we specialize in treating pain and muscle spasms with individualized physical therapy. Our experienced team works closely with each patient to relieve pain, improve flexibility, and restore function. We focus on providing compassionate, targeted care to help you feel your best.">At Buddies in Motion, we specialize in treating pain and muscle spasms with individualized physical therapy. Our experienced team works closely with each patient to relieve pain, improve flexibility, and restore function. We focus on providing compassionate, targeted care to help you feel your best.</p>
                </div>
                <div class="sp-why-grid">
                    <div class="sp-why-card">
                        <div class="sp-why-card-icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <h4 data-i18n-es="Equipo Experimentado" data-i18n-en="Experienced Team">Experienced Team</h4>
                        <p data-i18n-es="Nuestros terapeutas certificados cuentan con amplia trayectoria en el diagnóstico y tratamiento de dolor y tensión neuromuscular." data-i18n-en="Our licensed therapists have extensive experience in diagnosing and treating pain and neuromuscular tension.">Our licensed therapists have extensive experience in diagnosing and treating pain and neuromuscular tension.</p>
                    </div>
                    <div class="sp-why-card">
                        <div class="sp-why-card-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
                        <h4 data-i18n-es="Terapia Individualizada" data-i18n-en="Individualized Therapy">Individualized Therapy</h4>
                        <p data-i18n-es="Cada paciente recibe un programa personalizado diseñado específicamente para abordar su origen de dolor y objetivos particulares." data-i18n-en="Every patient receives a personalized program designed specifically to target their unique pain sources and goals.">Every patient receives a personalized program designed specifically to target their unique pain sources and goals.</p>
                    </div>
                    <div class="sp-why-card">
                        <div class="sp-why-card-icon"><i class="fa-solid fa-person-walking-arrow-loop-left"></i></div>
                        <h4 data-i18n-es="Restauración Funcional" data-i18n-en="Restoring Function">Restoring Function</h4>
                        <p data-i18n-es="Nos enfocamos en restaurar la movilidad natural y cómoda, reduciendo la rigidez y previniendo futuros episodios de dolor." data-i18n-en="We focus on restoring comfortable, natural mobility, reducing stiffness, and preventing future pain episodes.">We focus on restoring comfortable, natural mobility, reducing stiffness, and preventing future pain episodes.</p>
                    </div>
                    <div class="sp-why-card">
                        <div class="sp-why-card-icon"><i class="fa-solid fa-heart"></i></div>
                        <h4 data-i18n-es="Atención Cálida y Compasiva" data-i18n-en="Compassionate Care">Compassionate Care</h4>
                        <p data-i18n-es="Brindamos atención compasiva y de excelencia en un ambiente cálido y seguro para ayudarte a sentirte de la mejor manera." data-i18n-en="We provide compassionate, targeted care in a welcoming, supportive environment to help you feel your absolute best.">We provide compassionate, targeted care in a welcoming, supportive environment to help you feel your absolute best.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="sp-insurance">
            <div class="sp-insurance-inner">
                <div class="sp-insurance-icon" aria-hidden="true"><i class="fa-solid fa-shield-check"></i></div>
                <div class="sp-insurance-content">
                    <h2 data-i18n-es="Aceptamos Seguros Médicos" data-i18n-en="We Accept Insurance">We Accept Insurance</h2>
                    <p data-i18n-es="Aceptamos una amplia variedad de planes de seguro para garantizar que recibas los tratamientos necesarios para espasmos y dolor sin preocupaciones financieras. Contáctanos para conocer tus opciones de cobertura." data-i18n-en="We accept a variety of insurance plans to ensure you can access the pain relief and muscle spasm treatments you need without financial concerns. Contact us for more details about your insurance options.">We accept a variety of insurance plans to ensure you can access the pain relief and muscle spasm treatments you need without financial concerns. Contact us for more details about your insurance options.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="sp-faq">
            <div class="sp-faq-inner">
                <div class="sp-section-header" style="text-align: center;">
                    <span class="sp-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Preguntas Frecuentes" data-i18n-en="FAQ">FAQ</span></span>
                    <h2 class="sp-section-title" data-i18n-es="Preguntas Frecuentes" data-i18n-en="Frequently Asked Questions">Frequently Asked Questions</h2>
                </div>
                <div class="sp-faq-list" id="sp-faq-list" role="list">

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q1" aria-controls="sp-faq-a1">
                            <span data-i18n-es="¿Puede la fisioterapia ayudar con los espasmos musculares?" data-i18n-en="Can physical therapy help spasms?">Can physical therapy help spasms?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a1" role="region" aria-labelledby="sp-faq-q1">
                            <div class="sp-faq-answer-inner" data-i18n-es="Sí, la fisioterapia ayuda estirando músculos acortados, fortaleciendo zonas débiles y utilizando técnicas como masaje terapéutico y electroterapia." data-i18n-en="Yes, physical therapy helps by stretching tight muscles, strengthening weak areas, and using techniques such as massage and electrotherapy.">Yes, physical therapy helps by stretching tight muscles, strengthening weak areas, and using techniques such as massage and electrotherapy.</div>
                        </div>
                    </div>

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q2" aria-controls="sp-faq-a2">
                            <span data-i18n-es="¿Puede la fisioterapia aliviar el dolor crónico?" data-i18n-en="Can physical therapy help with pain?">Can physical therapy help with pain?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a2" role="region" aria-labelledby="sp-faq-q2">
                            <div class="sp-faq-answer-inner" data-i18n-es="La fisioterapia trata el dolor mediante terapia manual, ejercicios terapéuticos y otras técnicas para mejorar la movilidad y disminuir el malestar." data-i18n-en="Physical therapy treats pain through manual therapy, exercises, and other techniques to improve mobility and reduce discomfort.">Physical therapy treats pain through manual therapy, exercises, and other techniques to improve mobility and reduce discomfort.</div>
                        </div>
                    </div>

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q3" aria-controls="sp-faq-a3">
                            <span data-i18n-es="¿Quién trata el dolor mediante medidas de terapia física?" data-i18n-en="Who treats pain by physical therapeutic measures?">Who treats pain by physical therapeutic measures?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a3" role="region" aria-labelledby="sp-faq-q3">
                            <div class="sp-faq-answer-inner" data-i18n-es="Los fisioterapeutas utilizan ejercicios, masajes y técnicas especializadas para controlar y aliviar el dolor efectivamente." data-i18n-en="Physical therapists use exercises, massage, and therapeutic techniques to manage and relieve pain.">Physical therapists use exercises, massage, and therapeutic techniques to manage and relieve pain.</div>
                        </div>
                    </div>

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q4" aria-controls="sp-faq-a4">
                            <span data-i18n-es="¿Cómo reduce la fisioterapia la tensión y previene recaídas?" data-i18n-en="How does physical therapy reduce tension and prevent recurrence?">How does physical therapy reduce tension and prevent recurrence?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a4" role="region" aria-labelledby="sp-faq-q4">
                            <div class="sp-faq-answer-inner" data-i18n-es="Reduce la tensión muscular, restaura la biomecánica corporal y previene la recurrencia con intervenciones y ejercicios personalizados." data-i18n-en="Yes, it reduces muscle tension, restores function, and prevents recurrence with personalized interventions.">Yes, it reduces muscle tension, restores function, and prevents recurrence with personalized interventions.</div>
                        </div>
                    </div>

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q5" aria-controls="sp-faq-a5">
                            <span data-i18n-es="¿Quién está capacitado para tratar el dolor con fisioterapia?" data-i18n-en="Who treats pain through physical therapy?">Who treats pain through physical therapy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a5" role="region" aria-labelledby="sp-faq-q5">
                            <div class="sp-faq-answer-inner" data-i18n-es="Fisioterapeutas certificados y licenciados con enfoque en abordajes manuales y basados en el movimiento." data-i18n-en="Licensed physical therapists specialize in treating pain using hands-on, movement-based approaches.">Licensed physical therapists specialize in treating pain using hands-on, movement-based approaches.</div>
                        </div>
                    </div>

                    <div class="sp-faq-item" role="listitem">
                        <button class="sp-faq-question" aria-expanded="false" id="sp-faq-q6" aria-controls="sp-faq-a6">
                            <span data-i18n-es="¿Puede el fortalecimiento muscular prevenir los espasmos?" data-i18n-en="Can physical therapy improve muscle strength to prevent spasms?">Can physical therapy improve muscle strength to prevent spasms?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="sp-faq-answer" id="sp-faq-a6" role="region" aria-labelledby="sp-faq-q6">
                            <div class="sp-faq-answer-inner" data-i18n-es="Sí, los ejercicios de fortalecimiento mejoran la función y resistencia del músculo, reduciendo notablemente el riesgo de espasmos y lesiones." data-i18n-en="Yes, strengthening exercises improve muscle function, reducing the risk of spasms and injuries.">Yes, strengthening exercises improve muscle function, reducing the risk of spasms and injuries.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 9. SUCCESS STORIES + TEAM -->
        <section class="sp-success">
            <div class="sp-success-inner">
                <div class="sp-section-header">
                    <span class="sp-section-label"><i class="fa-solid fa-star"></i> <span data-i18n-es="Resultados" data-i18n-en="Results">Results</span></span>
                    <h2 class="sp-section-title" data-i18n-es="Historias de Éxito" data-i18n-en="Success Stories">Success Stories</h2>
                    <p class="sp-section-desc" style="max-width: 540px; margin: 0 auto;" data-i18n-es="Conoce testimonios de pacientes y familias que han experimentado un alivio duradero del dolor y recuperado su movilidad." data-i18n-en="Hear from patients and families who have experienced lasting pain relief and renewed movement through our care.">Hear from patients and families who have experienced lasting pain relief and renewed movement through our care.</p>
                </div>
                <a href="testimonios.php" class="sp-success-cta" id="sp-cta-testimonials">
                    <i class="fa-solid fa-comments"></i>
                    <span data-i18n-es="¡Lee más historias de éxito de nuestros pacientes aquí!" data-i18n-en="Read more success stories from our happy clients here!">Read more success stories from our happy clients here!</span>
                </a>
                <div class="sp-team-banner">
                    <div class="sp-team-banner-content">
                        <h2 data-i18n-es="Nuestro Equipo" data-i18n-en="Our Team">Our Team</h2>
                        <p data-i18n-es="Nuestro equipo de fisioterapeutas experimentados está dedicado a brindar un tratamiento efectivo para los espasmos y el dolor. Utilizamos técnicas terapéuticas personalizadas para aliviar el malestar, restaurar la movilidad y mejorar la función general, asegurando la mejor atención para cada paciente." data-i18n-en="Our team of experienced physical therapists is dedicated to providing effective treatment for muscle spasms and pain. We use customized therapy techniques to relieve discomfort, restore mobility, and improve overall function, ensuring the best care for each patient.">Our team of experienced physical therapists is dedicated to providing effective treatment for muscle spasms and pain. We use customized therapy techniques to relieve discomfort, restore mobility, and improve overall function, ensuring the best care for each patient.</p>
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
            var items = document.querySelectorAll('.sp-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.sp-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.sp-faq-question');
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
