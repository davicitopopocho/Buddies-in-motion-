<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Buddies In Motion</title>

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
    <link rel="stylesheet" href="styles/about.css?v=<?= filemtime(__DIR__ . '/styles/about.css') ?>">

    <!-- Scripts Globales de Traducción y Formularios -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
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
                    <a href="tel:3474952219" class="contact-item" title="Llamar al 347 495-2219">
                        <i class="fa-solid fa-phone"></i>
                        <span>347 495-2219</span>
                    </a>
                    <span class="phone-divider">|</span>
                    <a href="tel:3474801656" class="contact-item" title="Llamar al 347 480-1656">
                        <span>347 480-1656</span>
                    </a>
                    <a href="mailto:buddiesinmotion@gmail.com" class="contact-item" title="Enviar correo">
                        <i class="fa-solid fa-envelope"></i>
                        <span>buddiesinmotion@gmail.com</span>
                    </a>
                </div>

                <!-- Acciones a la derecha: Selector de Idioma y Redes Sociales -->
                <div style="display: flex; align-items: center; gap: 1.25rem;">
                    <!-- Selector de Idioma Moderno en Header -->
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

                    <!-- Redes sociales -->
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

        <!-- 2. Segunda Barra de Navegación -->
        <div class="main-header">
            <div class="container header-container">
                <!-- Logotipo Principal -->
                <a href="index.php" class="header-logo" title="Buddies In Motion - Inicio">
                    <img src="img/About/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>

                <!-- Botón Hamburguesa para Móvil -->
                <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menú de navegación" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>

                <!-- Menú de Navegación Principal -->
                <nav class="main-nav" id="mainNav">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <!-- <a href="index.php" class="nav-link" data-i18n-es="Inicio" data-i18n-en="Home">Inicio</a>-->
                        </li>
                        <li class="nav-item active">
                            <!--<a href="about.php" class="nav-link" data-i18n-es="About Us" data-i18n-en="About Us">About Us</a>-->
                        </li>
                        <li class="nav-item">
                            <a href="services.php" class="nav-link" data-i18n-es="Our Services" data-i18n-en="Our Services">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="exercises.php" class="nav-link" data-i18n-es="Exercises" data-i18n-en="Exercises">Exercises</a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.php" class="nav-link" data-i18n-es="Contact" data-i18n-en="Contact">Contact</a>
                        </li>
                    </ul>

                    <!-- Botón Requerido: Book an Appointment -->
                    <button type="button" class="btn-book-appointment" id="openAppointmentModal">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="Book an Appointment" data-i18n-en="Book an Appointment">Book an Appointment</span>
                    </button>
                </nav>
            </div>
        </div>

        <!-- Capa de oscurecimiento (overlay) para menú móvil -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>

    <!-- ==========================================================================
       MODAL DE AGENDAMIENTO Y ENCUESTA CLÍNICA INTERACTIVA
       ========================================================================== -->
    <div class="appointment-modal-backdrop" id="appointmentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/About/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/About/mujer.jpg') center/cover no-repeat;">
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
    
    <!-- ==========================================================================
       MAIN CONTENT: ABOUT US
       ========================================================================== -->
    <main>

        <!-- 1. Banner Hero de la Página Interna -->
        <section class="about-hero-banner">
            <div class="about-hero-container">
                <div class="about-badge-hero">
                    <i class="fa-solid fa-award"></i>
                    <span data-i18n-es="Sobre Buddies in Motion" data-i18n-en="About Buddies In Motion">Sobre Buddies in Motion</span>
                </div>
                <h1 class="about-hero-title" data-i18n-es="Doctores Especialistas en Fisioterapia Pediátrica" data-i18n-en="Doctors in Physical Therapy Dedicated to Pediatric Care">Doctores Especialistas en Fisioterapia Pediátrica</h1>
                <p class="about-hero-desc" data-i18n-es="Transformamos el presente y futuro motor de los niños con tratamientos especializados basados en evidencia clínica, calidez humana y un enfoque familiar personalizado." data-i18n-en="We transform children's motor development and future through evidenced-based therapy, compassionate care, and personalized family support.">Transformamos el presente y futuro motor de los niños con tratamientos especializados basados en evidencia clínica, calidez humana y un enfoque familiar personalizado.</p>
                <div class="breadcrumb-nav">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Inicio</span></a>
                    <span class="separator">/</span>
                    <span class="current-crumb" data-i18n-es="About Us" data-i18n-en="About Us">About Us</span>
                </div>
            </div>
        </section>

        <!-- 2. Filosofía Clínica ("We Treat You With Respect") -->
        <section class="about-intro-section">
            <div class="about-intro-container">
                <div class="intro-lead-card">
                    <span class="intro-tagline" data-i18n-es="Nuestra Filosofía de Cuidado" data-i18n-en="Our Core Philosophy">Nuestra Filosofía de Cuidado</span>
                    <h2 data-i18n-es="Te Tratamos con el Máximo Respeto y Calidez Humana" data-i18n-en="We Treat You With Utmost Respect & Dignity">Te Tratamos con el Máximo Respeto y Calidez Humana</h2>
                    <p data-i18n-es="Nuestros terapeutas son <strong>Doctores en Fisioterapia (DPT)</strong> con una formación exhaustiva y profunda, plenamente cualificados para tratar una amplia gama de condiciones ortopédicas, neurológicas y deportivas, tanto en pacientes pediátricos como en adultos." data-i18n-en="Our therapists are <strong>Doctors in Physical Therapy</strong> with extensive and profound training, fully qualified to treat a wide spectrum of sports, neurological, and orthopedic conditions for both pediatrics and adults.">Nuestros terapeutas son <strong>Doctores en Fisioterapia (DPT)</strong> con una formación exhaustiva y profunda, plenamente cualificados para tratar una amplia gama de condiciones ortopédicas, neurológicas y deportivas, tanto en pacientes pediátricos como en adultos.</p>
                    <p data-i18n-es="Todos nuestros profesionales cuentan con <strong>licencia y certificación oficial del Estado de Nueva York</strong>, garantizando que cada sesión clínica cumpla con los más rigurosos estándares de excelencia y seguridad para tus hijos." data-i18n-en="All of our therapists are <strong>certified and state licensed</strong>, ensuring that every clinical session meets the highest standards of safety, empathy, and rehabilitative excellence.">Todos nuestros profesionales cuentan con <strong>licencia y certificación oficial del Estado de Nueva York</strong>, garantizando que cada sesión clínica cumpla con los más rigurosos estándares de excelencia y seguridad para tus hijos.</p>

                    <!-- Métricas de Confianza -->
                    <div class="intro-stats-row">
                        <div class="intro-stat-item">
                            <div class="intro-stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                            <div class="intro-stat-text">
                                <h4 data-i18n-es="Doctores DPT" data-i18n-en="DPT Doctors">Doctores DPT</h4>
                                <p data-i18n-es="100% Certificados con licencia estatal" data-i18n-en="100% Certified & State Licensed">100% Certificados con licencia estatal</p>
                            </div>
                        </div>
                        <div class="intro-stat-item">
                            <div class="intro-stat-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="intro-stat-text">
                                <h4 data-i18n-es="Práctica Basada en Evidencia" data-i18n-en="Evidence-Based (EBP)">Práctica Basada en Evidencia</h4>
                                <p data-i18n-es="Metodologías clínicas modernas y probadas" data-i18n-en="Modern, clinically proven therapies">Metodologías clínicas modernas y probadas</p>
                            </div>
                        </div>
                        <div class="intro-stat-item">
                            <div class="intro-stat-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                            <div class="intro-stat-text">
                                <h4 data-i18n-es="Enfoque Integral Infantil" data-i18n-en="Child-Centered Care">Enfoque Integral Infantil</h4>
                                <p data-i18n-es="Rehabilitación motriz mediante el juego y estímulo" data-i18n-en="Motor rehab through engaging play">Rehabilitación motriz mediante el juego y estímulo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SECCIÓN DE IMAGEN CON EFECTO PARALLAX ESTRICTAMENTE CONFINADO -->
        <section class="about-interactive-experience" id="experience-section">
            <div class="about-interactive-grid">
                
                <!-- Columna Izquierda: Información de Especialidad -->
                <div class="experience-content">
                    <span class="section-badge">
                        <i class="fa-solid fa-stethoscope"></i>
                        <span data-i18n-es="Especialistas Pediátricos" data-i18n-en="Pediatric Specialists">Especialistas Pediátricos</span>
                    </span>
                    <h2 data-i18n-es="Un Espacio Cálido y Seguro Diseñado para los Logros de tu Hijo" data-i18n-en="A Welcoming, Safe Space Designed for Your Child's Breakthroughs">Un Espacio Cálido y Seguro Diseñado para los Logros de tu Hijo</h2>
                    <p data-i18n-es="En Buddies In Motion comprendemos que cada niño avanza a su propio ritmo. Nuestro gimnasio terapéutico cuenta con equipamiento pediátrico de vanguardia donde los ejercicios se integran naturalmente con actividades lúdicas que fortalecen la musculatura, restauran la simetría postural y despiertan su confianza." data-i18n-en="At Buddies In Motion, we understand that every child progresses at their own pace. Our specialized pediatric gym combines state-of-the-art therapeutic equipment with engaging activities that build strength, restore postural symmetry, and foster joyful confidence.">En Buddies In Motion comprendemos que cada niño avanza a su propio ritmo. Nuestro gimnasio terapéutico cuenta con equipamiento pediátrico de vanguardia donde los ejercicios se integran naturalmente con actividades lúdicas que fortalecen la musculatura, restauran la simetría postural y despiertan su confianza.</p>
                    
                    <div class="experience-features-list">
                        <div class="experience-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Corrección de pie plano (flatfoot), marcha en puntillas y soporte de arco plantar." data-i18n-en="Flatfoot correction, toe-walking rehabilitation, and arch support therapy.">Corrección de pie plano (flatfoot), marcha en puntillas y soporte de arco plantar.</span>
                        </div>
                        <div class="experience-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Terapia suave para tortícolis congénita y plagiocefalia desde los primeros meses." data-i18n-en="Gentle therapy for infant torticollis, head tilt, and postural alignment.">Terapia suave para tortícolis congénita y plagiocefalia desde los primeros meses.</span>
                        </div>
                        <div class="experience-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Tratamiento neuro-desarrollador para parálisis cerebral, escoliosis y tono muscular bajo." data-i18n-en="Neuro-developmental therapies for cerebral palsy, scoliosis, and hypotonia.">Tratamiento neuro-desarrollador para parálisis cerebral, escoliosis y tono muscular bajo.</span>
                        </div>
                    </div>

                    <div class="experience-cta-group">
                        <button type="button" class="btn-book-appointment btn-trigger-appointment">
                            <i class="fa-solid fa-calendar-plus"></i>
                            <span data-i18n-es="Agendar una Evaluación" data-i18n-en="Schedule an Evaluation">Agendar una Evaluación</span>
                        </button>
                        <a href="tel:3474952219" class="btn-google-maps" style="background: var(--bg-surface); color: var(--text-dark); border: 1px solid var(--border-subtle);">
                            <i class="fa-solid fa-phone" style="color: var(--primary-berry);"></i>
                            <span>(347) 495-2219</span>
                        </a>
                    </div>
                </div>

                <!-- Columna Derecha: Imagen con Movimiento Parallax 100% Contenido -->
                <div class="experience-image-column">
                    <div class="parallax-image-frame" id="parallaxImageFrame" aria-label="Fotografía del área clínica de Buddies In Motion">
                        
                        <!-- Insignia Superior Flotante -->
                        <div class="floating-badge floating-badge-top">
                            <div class="badge-icon-box">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div class="badge-text-box">
                                <h5 data-i18n-es="Doctores Licenciados" data-i18n-en="Licensed Doctors">Doctores Licenciados</h5>
                                <p data-i18n-es="Especialistas en Pediatría DPT" data-i18n-en="Pediatric DPT Specialists">Especialistas en Pediatría DPT</p>
                            </div>
                        </div>

                        <!-- Imagen con efecto Parallax: se mueve verticalmente confinada por overflow:hidden -->
                        <img src="img/About/about_FLATFOOT.png" alt="Especialistas de Fisioterapia Infantil Buddies In Motion" class="parallax-contained-img" loading="lazy">

                        <!-- Capa de gradiente sutil inferior -->
                        <div class="parallax-frame-overlay"></div>

                        <!-- Insignia Inferior Flotante -->
                        <div class="floating-badge floating-badge-bottom">
                            <div class="badge-icon-box">
                                <i class="fa-solid fa-shield-heart"></i>
                            </div>
                            <div class="badge-text-box">
                                <h5 data-i18n-es="Gimnasio Clínico Seguro" data-i18n-en="Safe Clinical Gym">Gimnasio Clínico Seguro</h5>
                                <p data-i18n-es="Equipamiento adaptado para cada edad" data-i18n-en="Child-friendly equipment for every age">Equipamiento adaptado para cada edad</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- 4. LOS 4 PILARES DE ATENCIÓN (TIME, COMFORT, RESULTS, FAMILY) -->
        <section class="about-pillars-section">
            <div class="about-pillars-container">
                <div class="pillars-header">
                    <span class="section-badge">
                        <i class="fa-solid fa-cubes-stacked"></i>
                        <span data-i18n-es="Pilares de Excelencia" data-i18n-en="Pillars of Excellence">Pilares de Excelencia</span>
                    </span>
                    <h2 data-i18n-es="¿Por Qué las Familias Confían en Nosotros?" data-i18n-en="Why Families Trust Buddies In Motion">¿Por Qué las Familias Confían en Nosotros?</h2>
                    <p data-i18n-es="Entendemos los retos cotidianos de los padres y el valor del tiempo en el desarrollo de un niño. Por eso construimos nuestra clínica sobre cuatro principios fundamentales." data-i18n-en="We understand parents' busy schedules and how precious every milestone is. Our practice is built on four unwavering commitments.">Entendemos los retos cotidianos de los padres y el valor del tiempo en el desarrollo de un niño. Por eso construimos nuestra clínica sobre cuatro principios fundamentales.</p>
                </div>

                <div class="pillars-grid">
                    <!-- Pilar 1: Time is Valuable -->
                    <article class="pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <h3 data-i18n-es="El Tiempo es Valioso" data-i18n-en="Time is Valuable">El Tiempo es Valioso</h3>
                        <p data-i18n-es="Sabemos lo difícil que es ausentarse del trabajo o la escuela. Contamos con <strong>horarios nocturnos extendidos y atención los sábados</strong>. Minimizamos las esperas a menos de 15 minutos y ofrecemos citas el mismo día." data-i18n-en="We value your schedule. We offer <strong>late evening hours and Saturday appointments</strong>, keep waiting times to the bare minimum, and accommodate same-day consultations.">Sabemos lo difícil que es ausentarse del trabajo o la escuela. Contamos con <strong>horarios nocturnos extendidos y atención los sábados</strong>. Minimizamos las esperas a menos de 15 minutos y ofrecemos citas el mismo día.</p>
                    </article>

                    <!-- Pilar 2: Visibility & Comfort -->
                    <article class="pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-child-reaching"></i>
                        </div>
                        <h3 data-i18n-es="Espacios y Comodidad" data-i18n-en="Visibility & Comfort">Espacios y Comodidad</h3>
                        <p data-i18n-es="Nuestra clínica cuenta con áreas amplias, luminosas y adaptadas al confort infantil. Los niños se ejercitan en un ambiente estimulante mientras los padres disfrutan de salas de espera cómodas y relajantes." data-i18n-en="Our spacious office features a comfortable child-friendly waiting and treatment gym, alongside quiet, dedicated areas designed for parent comfort and visibility.">Nuestra clínica cuenta con áreas amplias, luminosas y adaptadas al confort infantil. Los niños se ejercitan en un ambiente estimulante mientras los padres disfrutan de salas de espera cómodas y relajantes.</p>
                    </article>

                    <!-- Pilar 3: Better and Faster Results -->
                    <article class="pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h3 data-i18n-es="Resultados Rápidos y Efectivos" data-i18n-en="Better & Faster Results">Resultados Rápidos y Efectivos</h3>
                        <p data-i18n-es="Aplicamos <strong>Práctica Basada en la Evidencia (EBP)</strong> y mantenemos comunicación fluida y constante con los pediatras y médicos referentes, logrando mejores resultados mediante un verdadero trabajo en equipo." data-i18n-en="We apply <strong>Evidence-Based Practice (EBP)</strong> and maintain close communication with your referring pediatricians, achieving superior functional outcomes through cohesive teamwork.">Aplicamos <strong>Práctica Basada en la Evidencia (EBP)</strong> y mantenemos comunicación fluida y constante con los pediatras y médicos referentes, logrando mejores resultados mediante un verdadero trabajo en equipo.</p>
                    </article>

                    <!-- Pilar 4: Family is Important -->
                    <article class="pillar-card">
                        <div class="pillar-icon-box">
                            <i class="fa-solid fa-people-roof"></i>
                        </div>
                        <h3 data-i18n-es="La Familia es Primero" data-i18n-en="Family is Important To Us">La Familia es Primero</h3>
                        <p data-i18n-es="Somos una clínica de fisioterapia con corazón y vocación familiar. En Buddies In Motion, tu hijo y tú serán recibidos, escuchados y cuidados con el mismo amor y dedicación que a nuestra propia familia." data-i18n-en="We are a family-oriented physical therapy clinic run by family. At Buddies In Motion, you and your child are always treated with warmth, empathy, and family respect.">Somos una clínica de fisioterapia con corazón y vocación familiar. En Buddies In Motion, tu hijo y tú serán recibidos, escuchados y cuidados con el mismo amor y dedicación que a nuestra propia familia.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- 5. MISIÓN CLÍNICA Y BENEFICIOS DE LA FISIOTERAPIA -->
        <section class="about-mission-section" id="mission">
            <div class="about-mission-container">
                
                <!-- Declaración de Misión -->
                <div class="mission-statement-card">
                    <div class="mission-quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                    <h2 data-i18n-es="Nuestra Misión Institucional" data-i18n-en="Our Clinic's Mission">Nuestra Misión Institucional</h2>
                    <p data-i18n-es="&ldquo;Nuestro objetivo primordial es ayudar a cada niño y paciente a alcanzar su máximo potencial funcional en el entorno más respetuoso, seguro y motivador posible. La combinación única de terapeutas multi-lingües altamente experimentados, tecnología avanzada y un entorno culturalmente sensible nos permite lograr resultados duraderos en el menor tiempo.&rdquo;" data-i18n-en="&ldquo;Our primary goal is to assist individuals and children in reaching their full potential in the most mutually respectful environment possible. The center’s unique combination of experienced multi-lingual therapists, multiple modalities, and culturally sensitive setting significantly contributes to achieving the best functional outcomes within the most time-sensitive paradigms.&rdquo;">&ldquo;Nuestro objetivo primordial es ayudar a cada niño y paciente a alcanzar su máximo potencial funcional en el entorno más respetuoso, seguro y motivador posible. La combinación única de terapeutas multi-lingües altamente experimentados, tecnología avanzada y un entorno culturalmente sensible nos permite lograr resultados duraderos en el menor tiempo.&rdquo;</p>
                </div>

                <!-- Cuadrícula de Beneficios Clínicos -->
                <div class="benefits-header">
                    <h3 data-i18n-es="Beneficios Comprobados de Nuestra Terapia Física" data-i18n-en="Proven Benefits of Pediatric Physical Therapy">Beneficios Comprobados de Nuestra Terapia Física</h3>
                    <p data-i18n-es="Intervención temprana y programas personalizados diseñados para cada etapa del crecimiento" data-i18n-en="Early intervention and tailored programs for every stage of development">Intervención temprana y programas personalizados diseñados para cada etapa del crecimiento</p>
                </div>

                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-hand-holding-medical"></i></div>
                        <h4 data-i18n-es="Alivio del Dolor y Espasmos" data-i18n-en="Reducing Muscle & Joint Pain">Alivio del Dolor y Espasmos</h4>
                        <p data-i18n-es="Técnicas miofasciales suaves que disminuyen la tensión muscular y restauran el confort." data-i18n-en="Gentle techniques to soothe muscle tension and restore daily comfort.">Técnicas miofasciales suaves que disminuyen la tensión muscular y restauran el confort.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-person-running"></i></div>
                        <h4 data-i18n-es="Movilidad y Flexibilidad" data-i18n-en="Improving Mobility & Flexibility">Movilidad y Flexibilidad</h4>
                        <p data-i18n-es="Ampliación del rango articular y elasticidad para movimientos libres y coordinados." data-i18n-en="Expanding range of motion and joint flexibility for effortless movement.">Ampliación del rango articular y elasticidad para movimientos libres y coordinados.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-shield-halved"></i></div>
                        <h4 data-i18n-es="Prevención de Cirugías" data-i18n-en="Avoiding Invasive Surgery">Prevención de Cirugías</h4>
                        <p data-i18n-es="La intervención motriz temprana a menudo evita procedimientos quirúrgicos invasivos." data-i18n-en="Timely conservative therapy can prevent the need for invasive surgeries.">La intervención motriz temprana a menudo evita procedimientos quirúrgicos invasivos.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-arrows-down-to-people"></i></div>
                        <h4 data-i18n-es="Equilibrio y Prevención de Caídas" data-i18n-en="Balance & Fall Prevention">Equilibrio y Prevención de Caídas</h4>
                        <p data-i18n-es="Ejercicios propioceptivos que fortalecen la estabilidad y la marcha del niño." data-i18n-en="Proprioceptive exercises that strengthen stability and steady gait.">Ejercicios propioceptivos que fortalecen la estabilidad y la marcha del niño.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-baseball-bat-ball"></i></div>
                        <h4 data-i18n-es="Retorno al Juego y Deportes" data-i18n-en="Returning to Sports & Play">Retorno al Juego y Deportes</h4>
                        <p data-i18n-es="Rehabilitación activa para que vuelvan a correr, saltar y divertirse con sus amigos." data-i18n-en="Active rehabilitation so kids can sprint, play, and thrive alongside peers.">Rehabilitación activa para que vuelvan a correr, saltar y divertirse con sus amigos.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-heart-circle-check"></i></div>
                        <h4 data-i18n-es="Recuperación Post-Quirúrgica" data-i18n-en="Optimal Post-Surgical Healing">Recuperación Post-Quirúrgica</h4>
                        <p data-i18n-es="Protocolos seguros y progresivos para una cicatrización y rehabilitación óptima." data-i18n-en="Safe, phased protocols ensuring optimal functional healing after surgery.">Protocolos seguros y progresivos para una cicatrización y rehabilitación óptima.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-children"></i></div>
                        <h4 data-i18n-es="Hitos Motores del Desarrollo" data-i18n-en="Developmental Milestones">Hitos Motores del Desarrollo</h4>
                        <p data-i18n-es="Gateo, sedestación, marcha y coordinación adaptadas a cada etapa biológica." data-i18n-en="Crawling, sitting, walking, and coordination tailored to age-appropriate stages.">Gateo, sedestación, marcha y coordinación adaptadas a cada etapa biológica.</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper"><i class="fa-solid fa-star"></i></div>
                        <h4 data-i18n-es="Autonomía y Autoestima" data-i18n-en="Confidence & Independence">Autonomía y Autoestima</h4>
                        <p data-i18n-es="Cada logro físico fortalece la seguridad emocional del niño y su familia." data-i18n-en="Every physical victory empowers your child's confidence and happiness.">Cada logro físico fortalece la seguridad emocional del niño y su familia.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- 6. SECCIÓN DE SEGUROS ACEPTADOS -->
        <section class="about-insurance-section" id="insurance">
            <div class="about-insurance-container">
                <div class="insurance-headline-wrap">
                    <span class="about-badge" data-i18n-es="COBERTURA MÉDICA" data-i18n-en="HEALTH COVERAGE">COBERTURA MÉDICA</span>
                    <h2 data-i18n-es="Seguros Médicos Aceptados" data-i18n-en="Insurances Accepted">Seguros Médicos Aceptados</h2>
                    <p data-i18n-es="Trabajamos con los principales planes de salud y redes médicas de Nueva York" data-i18n-en="We partner with New York's leading healthcare networks and insurance plans">Trabajamos con los principales planes de salud y redes médicas de Nueva York</p>
                </div>

                <div class="insurance-tags-grid">
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Metroplus</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Aetna</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>BCBS (Blue Cross)</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Fidelis Care</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Healthfirst</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Medicaid</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Medicare</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>EmblemHealth</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>Workers' Compensation</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>No-Fault</span></div>
                    <div class="insurance-tag-item"><i class="fa-solid fa-shield-check"></i> <span>HIP</span></div>
                </div>

                <div class="insurance-note-box">
                    <p><i class="fa-solid fa-info-circle" style="color: var(--primary-berry); margin-right: 6px;"></i> <span data-i18n-es="¿No ves tu seguro en la lista? Llámanos al <strong>(347) 495-2219</strong> para verificar tu cobertura sin costo y orientarte en tu idioma." data-i18n-en="Don't see your insurance listed? Call us at <strong>(347) 495-2219</strong> to verify your benefits for free with our bilingual staff.">¿No ves tu seguro en la lista? Llámanos al <strong>(347) 495-2219</strong> para verificar tu cobertura sin costo y orientarte en tu idioma.</span></p>
                </div>
            </div>
        </section>

        <!-- 7. BANNER DE LLAMADO A LA ACCIÓN (CTA) -->
        <section class="about-cta-banner">
            <div class="about-cta-container">
                <h2 data-i18n-es="¿Listo para Potenciar el Futuro de tu Hijo?" data-i18n-en="Ready to Empower Your Child's Movement Journey?">¿Listo para Potenciar el Futuro de tu Hijo?</h2>
                <p data-i18n-es="Agenda una consulta con nuestros doctores especialistas en fisioterapia pediátrica. Estamos aquí para acompañar a tu familia en cada paso del camino." data-i18n-en="Schedule a consultation with our pediatric physical therapy doctors. We are here to support your family every step of the way.">Agenda una consulta con nuestros doctores especialistas en fisioterapia pediátrica. Estamos aquí para acompañar a tu familia en cada paso del camino.</p>
                
                <div class="cta-button-row">
                    <button type="button" class="btn-cta-light btn-trigger-appointment">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span data-i18n-es="Agendar Cita / Encuesta" data-i18n-en="Book an Appointment">Agendar Cita / Encuesta</span>
                    </button>
                    <a href="tel:3474952219" class="btn-cta-outline">
                        <i class="fa-solid fa-phone"></i>
                        <span data-i18n-es="Llamar Directamente" data-i18n-en="Call Directly">Llamar Directamente</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    <script src="media/about.js?v=<?= filemtime(__DIR__ . '/media/about.js') ?>" defer></script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
