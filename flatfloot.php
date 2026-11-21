<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flatfoot Physical Therapy in Queens, NY - Buddies In Motion</title>
    <meta name="description" content="Specialized physical therapy for pediatric and flexible flatfoot in Queens, NY. Improve foot strength, alignment, and mobility. Call (347) 495-2219.">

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
    <link rel="stylesheet" href="styles/flatfoot.css?v=<?= filemtime(__DIR__ . '/styles/flatfoot.css') ?>">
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
                    <img src="img/flatfloot/logo.png" alt="Buddies in Motion" class="logo-image">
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/flatfloot/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/flatfloot/mujer.jpg') center/cover no-repeat;">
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
        <section class="ff-hero" aria-label="Flatfoot Treatment">
            <div class="ff-hero-bg" aria-hidden="true"></div>
            <div class="ff-hero-inner">
                <span class="ff-badge"><i class="fa-solid fa-shoe-prints"></i> <span data-i18n-es="Fisioterapia Pediátrica" data-i18n-en="Pediatric Physical Therapy">Pediatric Physical Therapy</span></span>
                <h1 class="ff-hero-title" data-i18n-es="Fisioterapia para Pie Plano en Queens, NY" data-i18n-en="Flatfoot Physical Therapy in Queens, NY">Flatfoot Physical Therapy in Queens, NY</h1>
                <p class="ff-hero-subtitle" data-i18n-es="Tratamientos especializados para pie plano pediátrico y flexible diseñados para fortalecer el arco plantar, corregir la alineación y mejorar la marcha." data-i18n-en="Specialized pediatric and flexible flatfoot treatments designed to strengthen arch support, correct alignment, and enhance mobility.">Specialized pediatric and flexible flatfoot treatments designed to strengthen arch support, correct alignment, and enhance mobility.</p>
                <nav class="ff-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php"><span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="sep">/</span>
                    <a href="services.php" data-i18n-es="Servicios" data-i18n-en="Services">Services</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Pie Plano" data-i18n-en="Flatfoot">Flatfoot</span>
                </nav>
            </div>
        </section>

        <!-- 2. INTRO -->
        <section class="ff-intro">
            <div class="ff-intro-inner">
                <div class="ff-intro-image">
                    <img src="img/flatfloot/kid_pies.jpg" alt="Child with flat feet receiving physical therapy" loading="lazy">
                    <div class="ff-intro-image-label">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span data-i18n-es="Alineación del Pie Pediátrico" data-i18n-en="Pediatric Foot Alignment">Pediatric Foot Alignment</span>
                    </div>
                </div>
                <div class="ff-intro-content">
                    <span class="ff-section-label"><i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Cuidado Podal Especializado" data-i18n-en="Specialized Foot Care">Specialized Foot Care</span></span>
                    <h2><span data-i18n-es="Cuidado Integral para el " data-i18n-en="Comprehensive Care for ">Comprehensive Care for </span><span data-i18n-es="Pie Plano Infantil" data-i18n-en="Pediatric Flatfoot">Pediatric Flatfoot</span></h2>
                    <p data-i18n-es="El pie plano suele preocupar a las familias cuando los arcos de los pies parecen ausentes al pararse. Esta condición puede generar fatiga, molestias al caminar o inestabilidad. En nuestro centro en Queens, nos especializamos en el tratamiento de pie plano flexible mediante ejercicios de fortalecimiento, alineación biomecánica y plantillas para asegurar una marcha cómoda y sin dolor." data-i18n-en="Flatfoot can be a concern for parents when they notice their child’s arches appear lower or absent while standing. This common condition, also known as pediatric flatfoot, can sometimes cause discomfort, fatigue, or difficulties with walking and balance. At our physical therapy center in Queens, we specialize in the treatment of flatfoot, using personalized techniques to improve foot strength, alignment, and overall function. Our approach focuses on flexible flatfoot treatment, ensuring that each child receives the right care to enhance mobility and prevent future complications.">Flatfoot can be a concern for parents when they notice their child’s arches appear lower or absent while standing. This common condition, also known as pediatric flatfoot, can sometimes cause discomfort, fatigue, or difficulties with walking and balance. At our physical therapy center in Queens, we specialize in the treatment of flatfoot, using personalized techniques to improve foot strength, alignment, and overall function. Our approach focuses on flexible flatfoot treatment, ensuring that each child receives the right care to enhance mobility and prevent future complications.</p>
                    <button type="button" class="ff-cta-btn btn-book-appointment" id="ff-intro-cta">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <span data-i18n-es="¡Solicitar una Cita!" data-i18n-en="Request an Appointment!">Request an Appointment!</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3. LOCATION & MAP -->
        <section class="ff-location">
            <div class="ff-location-inner">
                <div class="ff-section-header">
                    <span class="ff-section-label"><i class="fa-solid fa-location-dot"></i> <span data-i18n-es="Encuéntranos" data-i18n-en="Find Us">Find Us</span></span>
                    <h2 class="ff-section-title" data-i18n-es="Tratamiento de Pie Plano cerca de Jackson Heights en Queens, NY: Nuestras Sedes" data-i18n-en="Flatfoot Treatment near Jackson Heights in Queens, NY: Our Locations">Flatfoot Treatment near Jackson Heights in Queens, NY: Our Locations</h2>
                    <p class="ff-section-desc" data-i18n-es="Convenientemente ubicados cerca de Jackson Heights, Queens. Brindamos fisioterapia infantil de la más alta calidad para mejorar la salud biomecánica de tu familia." data-i18n-en="Conveniently located near Jackson Heights, Queens. We are dedicated to providing accessible, high-quality physical therapy for children and families.">Conveniently located near Jackson Heights, Queens. We are dedicated to providing accessible, high-quality physical therapy for children and families.</p>
                </div>
                <div class="ff-location-grid">
                    <div class="ff-map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12089.318377311361!2d-73.876619!3d40.754775!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25fbca82be88d%3A0x71ef3f3ecb793fdf!2sBuddies%20In%20Motion%20Pediatric%20and%20adult%20Physical%20Therapy!5e0!3m2!1sen!2sco!4v1739821625739!5m2!1sen!2sco"
                            title="Buddies In Motion Location Map"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="ff-hours-card">
                        <div class="ff-hours-title">
                            <i class="fa-solid fa-clock"></i>
                            <span data-i18n-es="Horarios de Atención" data-i18n-en="Office hours">Office hours</span>
                        </div>
                        <p class="ff-hours-note" data-i18n-es="Nos comprometemos a atenderte dentro de los 15 minutos de tu hora programada:" data-i18n-en="We are committed to treating you within 15 minutes of your scheduled appointment time:">We are committed to treating you within 15 minutes of your scheduled appointment time:</p>
                        <ul class="ff-hours-list">
                            <li><span class="day-name" data-i18n-es="Lunes a Viernes" data-i18n-en="Monday to Friday">Monday to Friday</span><span class="day-time">11:00 AM – 8:00 PM</span></li>
                            <li><span class="day-name" data-i18n-es="Sábado" data-i18n-en="Saturday">Saturday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                            <li><span class="day-name" data-i18n-es="Domingo" data-i18n-en="Sunday">Sunday</span><span class="day-time closed" data-i18n-es="Cerrado" data-i18n-en="Closed">Closed</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. COMMON CAUSES -->
        <section class="ff-causes">
            <div class="ff-causes-inner">
                <div class="ff-section-header">
                    <span class="ff-section-label"><i class="fa-solid fa-triangle-exclamation"></i> <span data-i18n-es="Comprendiendo el Pie Plano" data-i18n-en="Understanding Flat Feet">Understanding Flat Feet</span></span>
                    <h2 class="ff-section-title" data-i18n-es="Algunas de las Causas Comunes Son:" data-i18n-en="Some of the common causes are:">Some of the common causes are:</h2>
                    <p class="ff-section-desc" data-i18n-es="El pie plano puede originarse por diversos factores del desarrollo o genéticos. Identificar la causa permite diseñar el plan terapéutico más efectivo." data-i18n-en="Flatfoot can arise from multiple developmental, hereditary, or lifestyle factors. Identifying the underlying cause helps us build an effective treatment plan.">Flatfoot can arise from multiple developmental, hereditary, or lifestyle factors. Identifying the underlying cause helps us build an effective treatment plan.</p>
                </div>
                <div class="ff-causes-grid">

                    <!-- Cause 1 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-person-walking"></i>
                        </div>
                        <h3 data-i18n-es="Desarrollo incompleto del arco" data-i18n-en="Poor arch development">Poor arch development</h3>
                        <p data-i18n-es="En ocasiones el arco plantar no se forma completamente durante los primeros años de la infancia, requiriendo estimulación motora." data-i18n-en="Sometimes the arch of the foot does not fully develop in childhood, which can cause flat feet.">Sometimes the arch of the foot does not fully develop in childhood, which can cause flat feet.</p>
                    </div>

                    <!-- Cause 2 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-dna"></i>
                        </div>
                        <h3 data-i18n-es="Factores genéticos e hiperlaxitud" data-i18n-en="Genetic factors">Genetic factors</h3>
                        <p data-i18n-es="Una predisposición hereditaria puede hacer que los ligamentos sean más flexibles y elásticos, favoreciendo la caída del arco del pie." data-i18n-en="A hereditary predisposition can cause the ligaments to be more flexible, which contributes to flat feet. If there is no pain or problems with walking, treatment is not usually required.">A hereditary predisposition can cause the ligaments to be more flexible, which contributes to flat feet. If there is no pain or problems with walking, treatment is not usually required.</p>
                    </div>

                    <!-- Cause 3 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-bandage"></i>
                        </div>
                        <h3 data-i18n-es="Lesión o traumatismo" data-i18n-en="Injury or trauma">Injury or trauma</h3>
                        <p data-i18n-es="Lesiones como fracturas o distensiones del tendón tibial posterior pueden comprometer el arco y generar dolor al apoyar." data-i18n-en="Foot injuries, such as fractures or tendon tears, can cause the arch to fall. Treatment for flat feet may include rest, ice, physical therapy, and in severe cases, surgery.">Foot injuries, such as fractures or tendon tears, can cause the arch to fall. Treatment for flat feet may include rest, ice, physical therapy, and in severe cases, surgery.</p>
                    </div>

                    <!-- Cause 4 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-dumbbell"></i>
                        </div>
                        <h3 data-i18n-es="Músculos débiles del pie y tobillo" data-i18n-en="Weak foot muscles">Weak foot muscles</h3>
                        <p data-i18n-es="La debilidad muscular intrínseca del pie impide el sostén adecuado del arco. Los ejercicios dirigidos fortalecen la bóveda plantar." data-i18n-en="Weakness in the foot and ankle muscles can prevent arch support. Treatment for flatfoot may include strengthening exercises and pediatric flatfoot treatment in children.">Weakness in the foot and ankle muscles can prevent arch support. Treatment for flatfoot may include strengthening exercises and pediatric flatfoot treatment in children.</p>
                    </div>

                    <!-- Cause 5 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-shoe-prints"></i>
                        </div>
                        <h3 data-i18n-es="Calzado inadecuado" data-i18n-en="Improper footwear">Improper footwear</h3>
                        <p data-i18n-es="Usar zapatos sin soporte de arco o con suelas excesivamente planas puede empeorar la pronación. Se recomienda calzado ergonómico y estructurado." data-i18n-en="Wearing shoes without adequate support, such as flip-flops or flats, can contribute to flat feet. It is recommended to wear shoes with arch support and stable soles.">Wearing shoes without adequate support, such as flip-flops or flats, can contribute to flat feet. It is recommended to wear shoes with arch support and stable soles.</p>
                    </div>

                    <!-- Cause 6 -->
                    <div class="ff-cause-card">
                        <div class="ff-cause-icon">
                            <i class="fa-solid fa-arrows-spin"></i>
                        </div>
                        <h3 data-i18n-es="Sobrecarga o estrés repetitivo" data-i18n-en="Overuse or repetitive stress">Overuse or repetitive stress</h3>
                        <p data-i18n-es="La carga física prolongada sin el soporte biomecánico adecuado puede debilitar los tendones plantares. La terapia física y ortesis corrigen este esfuerzo." data-i18n-en="Repetitive stress on the feet can cause the arch to collapse over time. Treatment for flatfoot may include rest, use of orthotics, and physical therapy.">Repetitive stress on the feet can cause the arch to collapse over time. Treatment for flatfoot may include rest, use of orthotics, and physical therapy.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- 5. HOW DO WE TREAT FLATFOOT -->
        <section class="ff-treatment">
            <div class="ff-treatment-inner">
                <div>
                    <div class="ff-section-header">
                        <span class="ff-section-label"><i class="fa-solid fa-stethoscope"></i> <span data-i18n-es="Proceso de Tratamiento" data-i18n-en="Our Treatment Process">Our Treatment Process</span></span>
                        <h2 class="ff-section-title" data-i18n-es="¿Cómo Tratamos el Pie Plano?" data-i18n-en="How Do We Treat Flatfoot?">How Do We Treat Flatfoot?</h2>
                        <p class="ff-section-desc" data-i18n-es="Nuestros protocolos terapéuticos combinan ejercicios dirigidos, soporte ortopédico y técnicas modernas de rehabilitación biomecánica." data-i18n-en="Our tailored therapeutic protocols combine targeted exercise, arch support, and modern rehabilitation techniques.">Our tailored therapeutic protocols combine targeted exercise, arch support, and modern rehabilitation techniques.</p>
                    </div>
                    <div class="ff-treatment-steps">

                        <!-- Step 1 -->
                        <div class="ff-step">
                            <div class="ff-step-number">01</div>
                            <div class="ff-step-body">
                                <h4 data-i18n-es="Enfoque Integral" data-i18n-en="Comprehensive approach">Comprehensive approach</h4>
                                <p data-i18n-es="Abordamos el pie plano integrando ejercicios de fortalecimiento, estiramientos de pantorrilla y valoración de soportes ortopédicos." data-i18n-en="We take a holistic approach to treat flatfoot, combining physical therapy with customized exercises, stretches, and orthotic support.">We take a holistic approach to treat flatfoot, combining physical therapy with customized exercises, stretches, and orthotic support.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="ff-step">
                            <div class="ff-step-number">02</div>
                            <div class="ff-step-body">
                                <h4 data-i18n-es="Técnicas Avanzadas" data-i18n-en="Advanced techniques">Advanced techniques</h4>
                                <p data-i18n-es="Utilizamos equipos terapéuticos y dinámicas propioceptivas modernas para estimular los arcos y optimizar el equilibrio." data-i18n-en="We use the latest therapeutic techniques and equipment to promote recovery and prevent further complications from flatfoot.">We use the latest therapeutic techniques and equipment to promote recovery and prevent further complications from flatfoot.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="ff-step">
                            <div class="ff-step-number">03</div>
                            <div class="ff-step-body">
                                <h4 data-i18n-es="Atención Personalizada" data-i18n-en="Personalized care">Personalized care</h4>
                                <p data-i18n-es="Cada paciente recibe un plan diseñado exclusivamente para sus requerimientos, ya sea pie plano flexible o casos con molestia postural." data-i18n-en="Each patient, especially children, receives a tailored treatment plan that addresses their unique needs, whether it's flexible flatfoot treatment or addressing more severe cases.">Each patient, especially children, receives a tailored treatment plan that addresses their unique needs, whether it's flexible flatfoot treatment or addressing more severe cases.</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="ff-step">
                            <div class="ff-step-number">04</div>
                            <div class="ff-step-body">
                                <h4 data-i18n-es="Comodidad y Accesibilidad" data-i18n-en="Convenience and accessibility">Convenience and accessibility</h4>
                                <p data-i18n-es="Ofrecemos horarios flexibles y un entorno cálido que brinda una experiencia sin estrés para toda la familia." data-i18n-en="We provide flexible scheduling and a comfortable, accessible environment for all our patients, ensuring a stress-free experience for families seeking pediatric flatfoot treatment in Queens, NY.">We provide flexible scheduling and a comfortable, accessible environment for all our patients, ensuring a stress-free experience for families seeking pediatric flatfoot treatment in Queens, NY.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="ff-treatment-aside">
                    <div class="ff-treatment-img">
                        <img src="img/flatfloot/FLATFOOT.png" alt="Flatfoot physical therapy and rehabilitation" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHY CHOOSE US -->
        <section class="ff-why">
            <div class="ff-why-inner">
                <div class="ff-section-header">
                    <span class="ff-section-label"><i class="fa-solid fa-award"></i> <span data-i18n-es="La Diferencia de Buddies In Motion" data-i18n-en="The Buddies In Motion Difference">The Buddies In Motion Difference</span></span>
                    <h2 class="ff-section-title" data-i18n-es="¿Por Qué Elegirnos?" data-i18n-en="Why Choose Us?">Why Choose Us?</h2>
                    <p class="ff-section-desc" data-i18n-es="Técnicas comprobadas de fisioterapia para ayudar a niños y adultos a restaurar una óptima biomecánica del pie." data-i18n-en="Proven physical therapy techniques to help children and adults restore optimal foot biomechanics.">Proven physical therapy techniques to help children and adults restore optimal foot biomechanics.</p>
                </div>
                <div class="ff-why-content-box">
                    <div class="ff-why-icon-badge">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <p data-i18n-es="En Buddies in Motion, nuestro equipo de fisioterapeutas altamente capacitados utiliza técnicas comprobadas para abordar el pie plano en niños y adultos. Brindamos atención individualizada para mejorar la fuerza, la flexibilidad y la movilidad general, garantizando los mejores resultados para cada paciente." data-i18n-en="At Buddies in Motion, our team of highly trained physical therapists uses proven techniques to address flatfoot in children and adults. We provide individualized care to improve strength, flexibility, and overall mobility, ensuring that you get the best possible results for your condition.">At Buddies in Motion, our team of highly trained physical therapists uses proven techniques to address flatfoot in children and adults. We provide individualized care to improve strength, flexibility, and overall mobility, ensuring that you get the best possible results for your condition.</p>
                </div>
            </div>
        </section>

        <!-- 7. INSURANCE -->
        <section class="ff-insurance">
            <div class="ff-insurance-inner">
                <div class="ff-insurance-icon">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <div class="ff-insurance-content">
                    <h2 data-i18n-es="Aceptamos Seguros Médicos" data-i18n-en="We Accept Insurance">We Accept Insurance</h2>
                    <p data-i18n-es="Aceptamos una amplia variedad de seguros médicos para que accedas a los tratamientos de pie plano que necesitas sin contratiempos financieros. Contáctanos para verificar tu cobertura." data-i18n-en="We accept a range of insurance plans to help you access the flatfoot treatments you need without financial concerns. Contact us to learn more about your options.">We accept a range of insurance plans to help you access the flatfoot treatments you need without financial concerns. Contact us to learn more about your options.</p>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="ff-faq">
            <div class="ff-faq-inner">
                <div class="ff-section-header" style="text-align: center;">
                    <span class="ff-section-label"><i class="fa-solid fa-circle-question"></i> <span data-i18n-es="Preguntas y Respuestas" data-i18n-en="Questions &amp; Answers">Questions &amp; Answers</span></span>
                    <h2 class="ff-section-title" data-i18n-es="Preguntas Frecuentes" data-i18n-en="Frequently Asked Questions">Frequently Asked Questions</h2>
                    <p class="ff-section-desc" style="margin: 0 auto;" data-i18n-es="Respuestas a dudas comunes sobre causas de pie plano, fisioterapia, plantillas personalizadas y evolución a largo plazo." data-i18n-en="Answers to common inquiries about flat feet causes, physical therapy, custom insoles, and long-term recovery.">Answers to common inquiries about flat feet causes, physical therapy, custom insoles, and long-term recovery.</p>
                </div>
                <div class="ff-faq-list" role="list">

                    <!-- FAQ 1 -->
                    <div class="ff-faq-item" role="listitem">
                        <button class="ff-faq-question" aria-expanded="false" id="ff-faq-q1" aria-controls="ff-faq-a1">
                            <span data-i18n-es="¿Cuál es el mejor método para corregir el pie plano?" data-i18n-en="What is the best method to fix flat feet?">What is the best method to fix flat feet?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ff-faq-answer" id="ff-faq-a1" role="region" aria-labelledby="ff-faq-q1">
                            <div class="ff-faq-answer-inner" data-i18n-es="Depende de la severidad y la causa; suele incluir plantillas a la medida, calzado adecuado, estiramientos, fisioterapia específica o cirugía en casos severos." data-i18n-en="The best method depends on the severity and cause, and may include custom insoles, appropriate footwear, stretches, physical therapy, or surgery.">The best method depends on the severity and cause, and may include custom insoles, appropriate footwear, stretches, physical therapy, or surgery.</div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="ff-faq-item" role="listitem">
                        <button class="ff-faq-question" aria-expanded="false" id="ff-faq-q2" aria-controls="ff-faq-a2">
                            <span data-i18n-es="¿Puede la fisioterapia ayudar con el pie plano?" data-i18n-en="Can physical therapy help with flat feet?">Can physical therapy help with flat feet?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ff-faq-answer" id="ff-faq-a2" role="region" aria-labelledby="ff-faq-q2">
                            <div class="ff-faq-answer-inner" data-i18n-es="La fisioterapia es de gran ayuda para fortalecer la musculatura plantar y del tobillo, además de mejorar la flexibilidad y coordinación biomecánica." data-i18n-en="Physical therapy can be of great help in improving foot strength and flexibility through exercises, physical agents, and manual techniques.">Physical therapy can be of great help in improving foot strength and flexibility through exercises, physical agents, and manual techniques.</div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="ff-faq-item" role="listitem">
                        <button class="ff-faq-question" aria-expanded="false" id="ff-faq-q3" aria-controls="ff-faq-a3">
                            <span data-i18n-es="¿Son efectivas las plantillas ortopédicas personalizadas?" data-i18n-en="Are custom insoles effective for flat feet treatment?">Are custom insoles effective for flat feet treatment?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ff-faq-answer" id="ff-faq-a3" role="region" aria-labelledby="ff-faq-q3">
                            <div class="ff-faq-answer-inner" data-i18n-es="Sí, redistribuyen la presión del pie, mejoran la postura de las piernas y disminuyen molestias causadas por la pronación excesiva." data-i18n-en="Custom insoles are effective as they help improve posture and redistribute pressure on the feet, decreasing the pain caused by flat feet and making their treatment more effective.">Custom insoles are effective as they help improve posture and redistribute pressure on the feet, decreasing the pain caused by flat feet and making their treatment more effective.</div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="ff-faq-item" role="listitem">
                        <button class="ff-faq-question" aria-expanded="false" id="ff-faq-q4" aria-controls="ff-faq-a4">
                            <span data-i18n-es="¿Cuánto tiempo toma corregir el pie plano con fisioterapia?" data-i18n-en="How long does it take to correct flat feet with physical therapy?">How long does it take to correct flat feet with physical therapy?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ff-faq-answer" id="ff-faq-a4" role="region" aria-labelledby="ff-faq-q4">
                            <div class="ff-faq-answer-inner" data-i18n-es="El tiempo varía según la edad y condiciones del paciente, observándose notorias mejorías y arcos más fuertes con terapia constante de 6 meses a 1 año." data-i18n-en="The time varies depending on the severity and individual needs, but improvement is usually seen with consistent therapy for six months to a year.">The time varies depending on the severity and individual needs, but improvement is usually seen with consistent therapy for six months to a year.</div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="ff-faq-item" role="listitem">
                        <button class="ff-faq-question" aria-expanded="false" id="ff-faq-q5" aria-controls="ff-faq-a5">
                            <span data-i18n-es="¿Puede el pie plano causar dolor en otras partes del cuerpo?" data-i18n-en="Can flat feet cause pain in other parts of the body?">Can flat feet cause pain in other parts of the body?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                        <div class="ff-faq-answer" id="ff-faq-a5" role="region" aria-labelledby="ff-faq-q5">
                            <div class="ff-faq-answer-inner" data-i18n-es="Sí, el pie plano puede generar molestias en rodillas, caderas y espalda baja debido a la alteración del eje postural y la distribución de peso." data-i18n-en="Flat feet can cause pain in areas such as the back, knees and ankles due to altered posture and pressure distribution.">Flat feet can cause pain in areas such as the back, knees and ankles due to altered posture and pressure distribution.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 9. SUCCESS STORIES + TEAM -->
        <section class="ff-success">
            <div class="ff-success-inner">
                <div class="ff-section-header">
                    <span class="ff-section-label"><i class="fa-solid fa-star"></i> <span data-i18n-es="Resultados y Logros" data-i18n-en="Results &amp; Milestones">Results &amp; Milestones</span></span>
                    <h2 class="ff-section-title" data-i18n-es="Historias de Éxito" data-i18n-en="Success Stories">Success Stories</h2>
                    <p class="ff-section-desc" style="max-width: 540px; margin: 0 auto;" data-i18n-es="Conoce testimonios de familias que han presenciado avances notables en la marcha y estabilidad de sus pequeños." data-i18n-en="Hear from parents and families who have seen significant improvements in their child's mobility, arch strength, and comfort.">Hear from parents and families who have seen significant improvements in their child's mobility, arch strength, and comfort.</p>
                </div>
                <a href="testimonios.php" class="ff-success-cta" id="ff-cta-testimonials">
                    <i class="fa-solid fa-comments"></i>
                    <span data-i18n-es="¡Lee más historias de éxito de nuestros pacientes aquí!" data-i18n-en="Read more success stories from our happy clients here!">Read more success stories from our happy clients here!</span>
                </a>
                <div class="ff-team-banner">
                    <div class="ff-team-banner-content">
                        <h2 data-i18n-es="Nuestro Equipo" data-i18n-en="Our Team">Our Team</h2>
                        <p data-i18n-es="Nuestros fisioterapeutas son expertos en el tratamiento de pie plano y trastornos de la marcha, diseñando planes terapéuticos a la medida para potenciar el movimiento." data-i18n-en="Our physical therapists are experts in treating flatfoot and other related conditions. We work closely with patients to create personalized treatment plans designed to improve foot health and mobility.">Our physical therapists are experts in treating flatfoot and other related conditions. We work closely with patients to create personalized treatment plans designed to improve foot health and mobility.</p>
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
            var items = document.querySelectorAll('.ff-faq-item');
            items.forEach(function (item) {
                var btn = item.querySelector('.ff-faq-question');
                if (!btn) return;
                btn.addEventListener('click', function () {
                    var isOpen = item.classList.contains('open');
                    items.forEach(function (i) {
                        i.classList.remove('open');
                        var b = i.querySelector('.ff-faq-question');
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
