<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services & Physical Therapy - Buddies In Motion</title>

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
    <link rel="stylesheet" href="styles/services.css?v=<?= filemtime(__DIR__ . '/styles/services.css') ?>">
</head>

<body>

    <!-- ==========================================================================
       HEADER PRINCIPAL DEL SITIO
       (Mantiene la navegación existente sin agregar Services al menú)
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
                    <img src="img/services/logo.png" alt="Buddies in Motion" class="logo-image">
                </a>

                <!-- Botón Hamburguesa para Móvil -->
                <button class="mobile-toggle" id="mobileToggle" aria-label="Abrir menú de navegación" aria-expanded="false">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>

                <!-- Menú de Navegación Principal (Conserva los enlaces originales sin modificar el menú) -->
                <nav class="main-nav" id="mainNav">
                    <ul class="nav-list">
                        <li class="nav-item">
                           <!-- <a href="index.php" class="nav-link" data-i18n-es="Inicio" data-i18n-en="Home">Inicio</a> -->
                        </li>
                        <li class="nav-item">
                            <!-- <a href="about.php" class="nav-link" data-i18n-es="About Us" data-i18n-en="About Us">About Us</a>-->
                        </li>
                        <li class="nav-item">
                            <a href="services.php" class="nav-link is-active" data-i18n-es="Our Services" data-i18n-en="Our Services">Our Services</a>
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

        <!-- Capa de oscurecimiento para menú móvil -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>

    <!-- 3. Ventana Modal con Encuesta / Formulario de Agendamiento (Fondo: mujer.jpg) -->
    <div class="appointment-modal-backdrop" id="appointmentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/services/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/services/mujer.jpg') center/cover no-repeat;">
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
           1. HERO BANNER DE SERVICIOS
           ========================================================================== -->
        <section class="services-hero-banner">
            <div class="services-hero-container">
                <span class="services-badge-hero" data-i18n-es="Programas Clínicos Especializados" data-i18n-en="Specialized Clinical Programs">
                    <i class="fa-solid fa-star"></i> Programas Clínicos Especializados
                </span>
                <h1 class="services-hero-title" data-i18n-es="Physical Therapy & Our Services" data-i18n-en="Physical Therapy & Our Services">
                    Physical Therapy & Our Services
                </h1>
                <p class="services-hero-desc" data-i18n-es="Tratamientos pediátricos de fisioterapia personalizados con Doctores en Fisioterapia (DPT), enfocados en devolver la movilidad, coordinación y alegría a cada niño." data-i18n-en="Personalized pediatric physical therapy treatments with licensed Doctors in Physical Therapy (DPT), focused on restoring mobility, coordination, and joyful movement to every child.">
                    Tratamientos pediátricos de fisioterapia personalizados con Doctores en Fisioterapia (DPT), enfocados en devolver la movilidad, coordinación y alegría a cada niño.
                </p>
                <div class="breadcrumb-nav">
                    <a href="index.php" data-i18n-es="<i class='fa-solid fa-house'></i> Inicio" data-i18n-en="<i class='fa-solid fa-house'></i> Home">
                        <i class="fa-solid fa-house"></i> Inicio
                    </a>
                    <span class="separator">/</span>
                    <span class="current-crumb" data-i18n-es="Services" data-i18n-en="Services">Services</span>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
           2. SECCIÓN INTRODUCTORIA CLÍNICA (Acreditación DPT)
           ========================================================================== -->
        <section class="services-intro-section">
            <div class="services-intro-container">
                <div class="services-lead-card">
                    <span class="intro-tagline" data-i18n-es="Excelencia Médica en Rehabilitación Infantil" data-i18n-en="Clinical Excellence in Pediatric Care">Excelencia Médica en Rehabilitación Infantil</span>
                    <h2 data-i18n-es="Doctores Especialistas en Fisioterapia Pediátrica" data-i18n-en="Licensed Doctors in Pediatric Physical Therapy">Doctores Especialistas en Fisioterapia Pediátrica</h2>
                    <p data-i18n-es="Our therapists are Doctors in Physical Therapy, experts in surgical/non-surgical sports, neurological, and orthopedic cases for all ages. Diseñamos planes terapéuticos basados en evidencia científica para restaurar la función, confianza y movilidad de los más pequeños." data-i18n-en="Our therapists are Doctors in Physical Therapy, experts in surgical/non-surgical sports, neurological, and orthopedic cases for all ages. We design evidence-based, compassionate care plans to restore function, confidence, and mobility.">
                        Our therapists are Doctors in Physical Therapy, experts in surgical/non-surgical sports, neurological, and orthopedic cases for all ages. Diseñamos planes terapéuticos basados en evidencia científica para restaurar la función, confianza y movilidad de los más pequeños.
                    </p>
                    <p data-i18n-es="Nos enfocamos en el bienestar integral de la familia, asegurando que cada sesión sea motivadora, segura y adaptada al ritmo de desarrollo neuromuscular de tu hijo." data-i18n-en="We focus on the holistic well-being of the family, ensuring every session is motivating, safe, and tailored to your child's neuromuscular development pace.">
                        Nos enfocamos en el bienestar integral de la familia, asegurando que cada sesión sea motivadora, segura y adaptada al ritmo de desarrollo neuromuscular de tu hijo.
                    </p>

                    <!-- Fila de Estadísticas de Confianza -->
                    <div class="services-stats-row">
                        <div class="services-stat-item">
                            <div class="services-stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                            <div class="services-stat-text">
                                <h4 data-i18n-es="Atención 100% Personalizada" data-i18n-en="100% 1-on-1 Dedicated Care">Atención 100% Personalizada</h4>
                                <p data-i18n-es="Evaluación clínica directa con especialistas" data-i18n-en="Direct assessment by licensed specialists">Evaluación clínica directa con especialistas</p>
                            </div>
                        </div>

                        <div class="services-stat-item">
                            <div class="services-stat-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="services-stat-text">
                                <h4 data-i18n-es="Especialistas Certificados DPT" data-i18n-en="Certified DPT Specialists">Especialistas Certificados DPT</h4>
                                <p data-i18n-es="Licenciados con amplia trayectoria clínica en NY" data-i18n-en="Licensed with extensive clinical career in NY">Licenciados con amplia trayectoria clínica en NY</p>
                            </div>
                        </div>

                        <div class="services-stat-item">
                            <div class="services-stat-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                            <div class="services-stat-text">
                                <h4 data-i18n-es="Terapia Basada en Evidencia" data-i18n-en="Evidence-Based Therapy">Terapia Basada en Evidencia</h4>
                                <p data-i18n-es="Metodologías avanzadas y calidez humana" data-i18n-en="Advanced techniques and clinical warmth">Metodologías avanzadas y calidez humana</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
           3. SECCIÓN PRINCIPAL: IMAGEN DE LA NIÑA CON PARALLAX CONTENIDO + INFORMACIÓN
           (Requisitos 5, 6 y 7: Imagen de img/services/ con movimiento confinado)
           ========================================================================== -->
        <section class="services-interactive-section">
            <div class="services-interactive-grid">
                
                <!-- Columna Izquierda: Marco de la Imagen con Parallax Contenido -->
                <div class="services-image-column">
                    <div class="parallax-image-frame" aria-label="Imagen de paciente infantil en fisioterapia">
                        <!-- Imagen de la niña confinado dentro del marco -->
                        <img src="img/services/services_W_SITTING.png" alt="Niña en terapia de movimiento y postura" class="parallax-contained-img">
                        <div class="parallax-frame-overlay"></div>

                        <!-- Insignia Flotante Superior -->
                        <div class="floating-badge floating-badge-top">
                            <div class="floating-badge-icon"><i class="fa-solid fa-child-reaching"></i></div>
                            <div>
                                <h4 class="floating-badge-title" data-i18n-es="Desarrollo Motor Óptimo" data-i18n-en="Optimal Motor Growth">Desarrollo Motor Óptimo</h4>
                                <p class="floating-badge-sub" data-i18n-es="Terapia del movimiento" data-i18n-en="Movement therapy">Terapia del movimiento</p>
                            </div>
                        </div>

                        <!-- Insignia Flotante Inferior -->
                        <div class="floating-badge floating-badge-bottom">
                            <div class="floating-badge-icon"><i class="fa-solid fa-circle-check"></i></div>
                            <div>
                                <h4 class="floating-badge-title" data-i18n-es="Evaluación Integral 1 a 1" data-i18n-en="1-on-1 Clinical Assessment">Evaluación Integral 1 a 1</h4>
                                <p class="floating-badge-sub" data-i18n-es="Seguimiento constante" data-i18n-en="Constant milestone tracking">Seguimiento constante</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Información y Enfoque de Tratamiento -->
                <div class="services-content-column">
                    <span class="section-badge" data-i18n-es="Enfoque Clínico Integral" data-i18n-en="Clinical Treatment Approach">
                        <i class="fa-solid fa-dna"></i> Enfoque Clínico Integral
                    </span>
                    <h2 data-i18n-es="We utilize a variety of treatment approach to help our patients achieve their goals" data-i18n-en="We utilize a variety of treatment approach to help our patients achieve their goals">
                        We utilize a variety of treatment approach to help our patients achieve their goals
                    </h2>
                    <p data-i18n-es="Cada niño posee un ritmo de crecimiento, tono muscular y coordinación único. En Buddies in Motion combinamos evaluación biomecánica avanzada, ejercicios lúdicos y técnicas especializadas para corregir desbalances posturales, fortalecer el tono axial y facilitar los hitos motores fundamentales." data-i18n-en="Every child has a unique rhythm of physical growth, muscle tone, and coordination. At Buddies in Motion, we combine advanced biomechanical evaluation, playful exercise, and specialized techniques to correct postural imbalances, strengthen axial tone, and achieve fundamental motor milestones.">
                        Cada niño posee un ritmo de crecimiento, tono muscular y coordinación único. En Buddies in Motion combinamos evaluación biomecánica avanzada, ejercicios lúdicos y técnicas especializadas para corregir desbalances posturales, fortalecer el tono axial y facilitar los hitos motores fundamentales.
                    </p>

                    <div class="services-features-list">
                        <div class="services-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Planes adaptados a casos ortopédicos, neuromotores y del desarrollo temprano." data-i18n-en="Plans tailored to orthopedic, neuromotor, and early developmental cases.">Planes adaptados a casos ortopédicos, neuromotores y del desarrollo temprano.</span>
                        </div>
                        <div class="services-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Reeducación neuromuscular y corrección postural funcional sin dolor." data-i18n-en="Neuromuscular re-education and functional postural correction without pain.">Reeducación neuromuscular y corrección postural funcional sin dolor.</span>
                        </div>
                        <div class="services-feature-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span data-i18n-es="Participación activa y asesoramiento continuo a los padres para el hogar." data-i18n-en="Active participation and continuous parent guidance for home carryover.">Participación activa y asesoramiento continuo a los padres para el hogar.</span>
                        </div>
                    </div>

                    <div class="services-cta-row">
                        <a href="#modalities" class="btn-services-primary">
                            <i class="fa-solid fa-list-check"></i>
                            <span data-i18n-es="Ver 12 Modalidades" data-i18n-en="View 12 Modalities">Ver 12 Modalidades</span>
                        </a>
                        <a href="#interactive-cards" class="btn-services-secondary">
                            <i class="fa-solid fa-shapes"></i>
                            <span data-i18n-es="Our Specialty Programs" data-i18n-en="Our Specialty Programs">Our Specialty Programs</span>
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <!-- ==========================================================================
           4. SECCIÓN "OUR SPECIALTY PROGRAMS"
           (Requisito 4: Reutilización idéntica de la sección e imágenes del Home)
           ========================================================================== -->
        <section id="interactive-cards" class="cards-section">
            <div class="cards-container">
                
                <!-- Encabezado de la sección -->
                <div class="cards-header">
                    <span class="about-badge" data-i18n-es="OUR SERVICES" data-i18n-en="OUR SERVICES">OUR SERVICES</span>
                    <h2 class="cards-title" data-i18n-es="Our Specialty Programs" data-i18n-en="Our Specialty Programs">Our Specialty Programs</h2>
                </div>

                <!-- Grid de Tarjetas Cuadradas con Imagen (Reutiliza las imágenes de img/explorar_servicios/) -->
                <div class="cards-grid">
                    
                    <!-- Tarjeta 01: Torticollis Care -->
                    <a href="torticollis.php" class="design-card" aria-label="Ver tratamiento de Torticollis Care">
                        <img src="img/explorar_servicios/TORTICOLLIS.jpg" alt="Torticollis Care" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">01</div>
                            <span class="card-name" data-i18n-es="Cuidado de Tortícolis" data-i18n-en="Torticollis Care">Torticollis Care</span>
                        </div>
                    </a>

                    <!-- Tarjeta 02: flatfoot -->
                    <a href="flatfloot.php" class="design-card" aria-label="Ver tratamiento de flatfoot">
                        <img src="img/explorar_servicios/FLATFOOT.png" alt="flatfoot" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">02</div>
                            <span class="card-name" data-i18n-es="Terapia de Pie Plano" data-i18n-en="Flatfoot Therapy">Flatfoot Therapy</span>
                        </div>
                    </a>

                    <!-- Tarjeta 03: Scoliosis Therapy -->
                    <a href="scoliosis.php" class="design-card" aria-label="Ver tratamiento de Scoliosis Therapy">
                        <img src="img/explorar_servicios/SCOLIOSIS.jpg" alt="Scoliosis Therapy" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">03</div>
                            <span class="card-name" data-i18n-es="Terapia de Escoliosis" data-i18n-en="Scoliosis Therapy">Scoliosis Therapy</span>
                        </div>
                    </a>

                    <!-- Tarjeta 04: cerebral palsy -->
                    <a href="cerebral_palsy.php" class="design-card" aria-label="Ver tratamiento de cerebral palsy">
                        <img src="img/explorar_servicios/CEREBRAL_PALSY.png" alt="cerebral palsy" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">04</div>
                            <span class="card-name" data-i18n-es="Parálisis Cerebral" data-i18n-en="Cerebral Palsy Care">Cerebral Palsy Care</span>
                        </div>
                    </a>

                    <!-- Tarjeta 05: spasm pain -->
                    <a href="spam_pain.php" class="design-card" aria-label="Ver tratamiento de spasm pain">
                        <img src="img/explorar_servicios/SPASM_PAIN.jpg" alt="spasm pain" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">05</div>
                            <span class="card-name" data-i18n-es="Espasmos y Dolor" data-i18n-en="Spasm & Pain Relief">Spasm & Pain Relief</span>
                        </div>
                    </a>

                    <!-- Tarjeta 06: w-sitting -->
                    <a href="w_siting.php" class="design-card" aria-label="Ver tratamiento de w-sitting">
                        <img src="img/explorar_servicios/W_SITTING.png" alt="w-sitting" class="card-bg-img">
                        <div class="card-overlay"></div>
                        <div class="card-content">
                            <div class="card-number-badge">06</div>
                            <span class="card-name" data-i18n-es="Corrección Postura en W" data-i18n-en="W-Sitting Correction">W-Sitting Correction</span>
                        </div>
                    </a>

                </div>

            </div>
        </section>

        <!-- ==========================================================================
           5. CATÁLOGO COMPLETO: LAS 12 MODALIDADES Y TÉCNICAS TERAPÉUTICAS
           (Requisito 3: Mantener y modernizar toda la información original)
           ========================================================================== -->
        <section id="modalities" class="modalities-section">
            <div class="modalities-container">
                
                <div class="modalities-header">
                    <span class="about-badge" data-i18n-es="TÉCNICAS & METODOLOGÍAS" data-i18n-en="TECHNIQUES & MODALITIES">TÉCNICAS & METODOLOGÍAS</span>
                    <h2 class="modalities-title" data-i18n-es="Comprehensive Treatment Approaches" data-i18n-en="Comprehensive Treatment Approaches">
                        Comprehensive Treatment Approaches
                    </h2>
                    <p class="modalities-subtitle" data-i18n-es="Abordajes clínicos de vanguardia implementados por nuestros Doctores en Fisioterapia para alcanzar los objetivos de salud de tu hijo." data-i18n-en="Cutting-edge clinical approaches implemented by our Doctors in Physical Therapy to reach your child's health and mobility goals.">
                        Abordajes clínicos de vanguardia implementados por nuestros Doctores en Fisioterapia para alcanzar los objetivos de salud de tu hijo.
                    </p>
                </div>

                <!-- Cuadrícula de 12 Técnicas Terapéuticas -->
                <div class="modalities-grid">
                    
                    <!-- 01. Schroth Method -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-bone"></i></div>
                        <h3 data-i18n-es="Schroth Method for Scoliosis Treatment" data-i18n-en="Schroth Method for Scoliosis Treatment">Schroth Method for Scoliosis Treatment</h3>
                        <p data-i18n-es="Terapia tridimensional especializada para corregir la curvatura espinal, mejorar la capacidad respiratoria y estabilizar la postura de forma no quirúrgica." data-i18n-en="Specialized 3D therapy to correct spinal curvature, improve breathing capacity, and stabilize posture non-operatively.">Terapia tridimensional especializada para corregir la curvatura espinal, mejorar la capacidad respiratoria y estabilizar la postura de forma no quirúrgica.</p>
                    </div>

                    <!-- 02. TMR -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-person-running"></i></div>
                        <h3 data-i18n-es="TMR (Total Motion Release)" data-i18n-en="TMR (Total Motion Release)">TMR (Total Motion Release)</h3>
                        <p data-i18n-es="Metodología innovadora que restablece la movilidad y elimina restricciones corporales tratando movimientos opuestos de forma gentil y libre de dolor." data-i18n-en="Innovative methodology restoring mobility and eliminating restrictions by treating opposite motions gently and pain-free.">Metodología innovadora que restablece la movilidad y elimina restricciones corporales tratando movimientos opuestos de forma gentil y libre de dolor.</p>
                    </div>

                    <!-- 03. Kinesio Taping -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-bandage"></i></div>
                        <h3 data-i18n-es="Kinesio Taping" data-i18n-en="Kinesio Taping">Kinesio Taping</h3>
                        <p data-i18n-es="Aplicación de vendaje neuromuscular elástico que asiste la activación muscular, corrige la alineación articular y estimula la propiocepción infantil." data-i18n-en="Neuromuscular elastic taping application supporting muscle activation, joint alignment, and enhancing pediatric proprioception.">Aplicación de vendaje neuromuscular elástico que asiste la activación muscular, corrige la alineación articular y estimula la propiocepción infantil.</p>
                    </div>

                    <!-- 04. Sensory Integration -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-brain"></i></div>
                        <h3 data-i18n-es="Sensory Integration" data-i18n-en="Sensory Integration">Sensory Integration</h3>
                        <p data-i18n-es="Estimulación estructurada para optimizar el procesamiento sensorial, la respuesta vestibular y la coordinación motriz en el entorno cotidiano." data-i18n-en="Structured stimulation optimizing sensory processing, vestibular responses, and motor coordination in everyday environments.">Estimulación estructurada para optimizar el procesamiento sensorial, la respuesta vestibular y la coordinación motriz en el entorno cotidiano.</p>
                    </div>

                    <!-- 05. Myofascial Release -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-hand-holding-heart"></i></div>
                        <h3 data-i18n-es="Myofascial Release" data-i18n-en="Myofascial Release">Myofascial Release</h3>
                        <p data-i18n-es="Técnica manual suave para liberar tensiones en el tejido fascial, aliviando espasmos musculares y devolviendo la elasticidad natural a los músculos." data-i18n-en="Gentle manual technique to release fascial tissue tension, relieving muscle spasms and restoring natural muscular elasticity.">Técnica manual suave para liberar tensiones en el tejido fascial, aliviando espasmos musculares y devolviendo la elasticidad natural a los músculos.</p>
                    </div>

                    <!-- 06. Gait Training -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-shoe-prints"></i></div>
                        <h3 data-i18n-es="Gait Training" data-i18n-en="Gait Training">Gait Training</h3>
                        <p data-i18n-es="Entrenamiento y reeducación de la marcha para corregir patrones al caminar (pie plano, marcha en puntillas) y consolidar el equilibrio dinámico." data-i18n-en="Gait re-education and walking training to correct patterns (flatfoot, toe walking) and consolidate dynamic balance.">Entrenamiento y reeducación de la marcha para corregir patrones al caminar (pie plano, marcha en puntillas) y consolidar el equilibrio dinámico.</p>
                    </div>

                    <!-- 07. Vestibular Stimulation -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-arrows-spin"></i></div>
                        <h3 data-i18n-es="Vestibular Stimulation" data-i18n-en="Vestibular Stimulation">Vestibular Stimulation</h3>
                        <p data-i18n-es="Ejercicios guiados con columpios, pelotas y superficies dinámicas para desarrollar la estabilidad cefálica, orientación espacial y equilibrio." data-i18n-en="Guided exercises with swings, therapy balls, and dynamic surfaces to develop head control, spatial orientation, and balance.">Ejercicios guiados con columpios, pelotas y superficies dinámicas para desarrollar la estabilidad cefálica, orientación espacial y equilibrio.</p>
                    </div>

                    <!-- 08. Facial Palsy Treatment -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-face-smile"></i></div>
                        <h3 data-i18n-es="Facial Palsy Treatment" data-i18n-en="Facial Palsy Treatment">Facial Palsy Treatment</h3>
                        <p data-i18n-es="Rehabilitación neuromotora facial suave enfocada en estimular la simetría muscular, la masticación, el cierre ocular y la gesticulación expresiva." data-i18n-en="Gentle facial neuromotor rehabilitation focused on stimulating muscle symmetry, chewing, eye closure, and expressive gesturing.">Rehabilitación neuromotora facial suave enfocada en estimular la simetría muscular, la masticación, el cierre ocular y la gesticulación expresiva.</p>
                    </div>

                    <!-- 09. Injury Prevention -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3 data-i18n-es="Injury Prevention" data-i18n-en="Injury Prevention">Injury Prevention</h3>
                        <p data-i18n-es="Programas preventivos de fortalecimiento postural y educación ergonómica que protegen a niños y jóvenes activos contra lesiones articulares." data-i18n-en="Preventative postural strengthening and ergonomic education programs protecting active youth against joint and tendon strain.">Programas preventivos de fortalecimiento postural y educación ergonómica que protegen a niños y jóvenes activos contra lesiones articulares.</p>
                    </div>

                    <!-- 10. McKenzie Method -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-arrows-up-down"></i></div>
                        <h3 data-i18n-es="McKenzie Method" data-i18n-en="McKenzie Method">McKenzie Method</h3>
                        <p data-i18n-es="Evaluación y tratamiento mecánico espinal protocolizado que empodera al paciente mediante movimientos repetitivos para centralizar el dolor." data-i18n-en="Protocolized mechanical spinal assessment and treatment empowering patients through directional movements to resolve pain.">Evaluación y tratamiento mecánico espinal protocolizado que empodera al paciente mediante movimientos repetitivos para centralizar el dolor.</p>
                    </div>

                    <!-- 11. Pre-Operative Preparation -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-heart-pulse"></i></div>
                        <h3 data-i18n-es="Pre-Operative Preparation" data-i18n-en="Pre-Operative Preparation">Pre-Operative Preparation</h3>
                        <p data-i18n-es="Acondicionamiento físico previo a procedimientos ortopédicos pediátricos para optimizar la fuerza, reducir complicaciones y acelerar el alta." data-i18n-en="Physical pre-conditioning prior to pediatric orthopedic procedures to optimize strength, reduce complications, and accelerate recovery.">Acondicionamiento físico previo a procedimientos ortopédicos pediátricos para optimizar la fuerza, reducir complicaciones y acelerar el alta.</p>
                    </div>

                    <!-- 12. Return to Sport -->
                    <div class="modality-card">
                        <div class="modality-icon-wrapper"><i class="fa-solid fa-medal"></i></div>
                        <h3 data-i18n-es="Return to Sport" data-i18n-en="Return to Sport">Return to Sport</h3>
                        <p data-i18n-es="Entrenamiento funcional específico de transición deportiva para garantizar un retorno atlético seguro, ágil y con máxima confianza." data-i18n-en="Sport-specific functional transition training ensuring an agile, safe, and confident return to athletic activity.">Entrenamiento funcional específico de transición deportiva para garantizar un retorno atlético seguro, ágil y con máxima confianza.</p>
                    </div>

                </div>

                <!-- Declaración de Compromiso Institucional (Pledge original) -->
                <div class="clinical-pledge-card">
                    <div class="pledge-content-box">
                        <span class="pledge-tagline" data-i18n-es="Nuestro Compromiso Con Tu Familia" data-i18n-en="Our Clinical Commitment To Your Family">
                            <i class="fa-solid fa-hand-holding-medical"></i> Nuestro Compromiso Con Tu Familia
                        </span>
                        <h3 class="pledge-title" data-i18n-es="&ldquo;You will be treated respectfully with the highest level of professional care.&rdquo;" data-i18n-en="&ldquo;You will be treated respectfully with the highest level of professional care.&rdquo;">
                            &ldquo;You will be treated respectfully with the highest level of professional care.&rdquo;
                        </h3>
                    </div>
                    <div class="pledge-icon-wrap" aria-hidden="true">
                        <i class="fa-solid fa-award"></i>
                    </div>
                </div>

            </div>
    </main>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    <script src="media/services.js?v=<?= filemtime(__DIR__ . '/media/services.js') ?>" defer></script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
