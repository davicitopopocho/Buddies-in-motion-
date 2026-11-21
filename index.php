
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buddies In Motion</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicon-180x180.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

    <!-- Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Estilos Principales (global.css con variables y clases utilitarias, style.css con componentes) -->
    <link rel="stylesheet" href="global/global.css?v=<?= filemtime(__DIR__ . '/global/global.css') ?>">
    <link rel="stylesheet" href="styles/style.css?v=<?= filemtime(__DIR__ . '/styles/style.css') ?>">

    <!-- Scripts Globales de Traducción y Formularios -->
    <script src="global/i18n.js" defer></script>
    <script src="global/forms.js" defer></script>
</head>

<body>

    <!-- Header Principal -->
    <header class="site-header">
        <!-- 1. Barra Superior de Contacto y Redes -->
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

                <!-- Acciones a la derecha: Selector de Idioma Moderno y Redes Sociales -->
                <div style="display: flex; align-items: center; gap: 1.25rem;">
                    <!-- Selector de Idioma Moderno en Header -->
                    <div class="lang-selector-pill header-lang" role="group" aria-label="Selector de Idioma Header">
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

        <!-- 2. Segunda Barra de Navegación -->
        <div class="main-header">
            <div class="container header-container">
                <!-- Logotipo Principal -->
                <a href="index.php" class="header-logo" title="Buddies In Motion - Inicio">
                    <img src="img/home/logo.png" alt="Buddies in Motion" class="logo-image">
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
                            <a href="services.php" class="nav-link">Our Services</a>
                        </li>
                        <li class="nav-item">
                            <a href="exercises.php" class="nav-link">Exercises</a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.php" class="nav-link">Contact</a>
                        </li>
                    </ul>

                    <!-- Botón Requerido: Book an Appointment -->
                    <button type="button" class="btn-book-appointment" id="openAppointmentModal">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Book an Appointment</span>
                    </button>

                    <!-- Acceso rápido de contacto (visible solo en menú móvil) -->
                    <div class="mobile-nav-contact" aria-label="Contacto rápido">
                        <a href="tel:3474952219" class="mobile-contact-link">
                            <i class="fa-solid fa-phone"></i>
                            <span>347 495-2219</span>
                        </a>
                        <a href="tel:3474801656" class="mobile-contact-link">
                            <i class="fa-solid fa-phone"></i>
                            <span>347 480-1656</span>
                        </a>
                        <a href="mailto:buddiesinmotion@gmail.com" class="mobile-contact-link">
                            <i class="fa-solid fa-envelope"></i>
                            <span>buddiesinmotion@gmail.com</span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Capa de oscurecimiento (overlay) para menú móvil -->
        <div class="mobile-overlay" id="mobileOverlay"></div>
    </header>

    <!-- 3. Ventana Modal con Encuesta / Formulario de Agendamiento (Fondo: mujer.jpg) -->
    <div class="appointment-modal-backdrop" id="appointmentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/home/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/home/mujer.jpg') center/cover no-repeat;">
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

    <!-- Sección Hero Principal -->
    <main>
        <section class="hero-preview">
            <div class="hero-preview-content">
                <h1 data-i18n-es="Empoderamos a los Niños para Alcanzar su Máximo Potencial" data-i18n-en="We Empower Kids To Reach Their Full Potential">We Empower Kids To Reach Their Full Potential</h1>
                <p data-i18n-es="Descubre nuestros programas especializados y terapias de movimiento, diseñados con dedicación para cada niño." data-i18n-en="Discover our special programs and movement therapies, designed with dedication for each child.">Discover our special programs and movement therapies, designed with dedication for each child.</p>
                <div class="hero-btn-group">
                    <button type="button" class="hero-btn" onclick="document.getElementById('openAppointmentModal').click()">
                        <i class="fa-solid fa-calendar-plus"></i> <span data-i18n-es="Agendar Cita" data-i18n-en="Book Appointment">Agendar Cita</span>
                    </button>
                    <a href="services.php" class="hero-btn hero-btn-secondary" data-i18n-es="Explorar Servicios" data-i18n-en="Explore Services">Explorar Servicios</a>
                </div>
            </div>
        </section>

        <!-- Sección de Accesos Rápidos (Quick Links) -->
        <section id="quick-links" class="quick-links-section">
            <div class="container quick-links-container">
                <div class="quick-links-grid">
                    
                    <!-- Tarjeta 1: About Us (Enlace a la nueva página interna about.php) -->
                    <article class="quick-link-card">
                        <div class="quick-link-head">
                            <div class="quick-link-media">
                                <img src="img/home/mujer.jpg" alt="About Us">
                            </div>
                            <div class="quick-link-icon-wrap">
                                <img src="img/home/icono_cohete-1.png" alt="About Us Icon" class="quick-link-icon">
                            </div>
                            <h3 class="quick-link-title" data-i18n-es="Sobre Nosotros" data-i18n-en="About Us">About Us</h3>
                        </div>
                        <p class="quick-link-desc" data-i18n-es="Nuestro objetivo primordial es acompañar a nuestros pacientes para alcanzar su máximo potencial con doctores especialistas DPT..." data-i18n-en="Our primary goal is to assist our clients in reaching their potential with licensed DPT doctors...">Our primary goal is to assist our clients in reaching their potential with licensed DPT doctors...</p>
                        <a href="about.php" class="quick-link-btn" data-i18n-es="Ver Sobre Nosotros" data-i18n-en="View About Us">View About Us</a>
                    </article>

                    <!-- Tarjeta 2: Services -->
                    <article class="quick-link-card" style="cursor: pointer;" onclick="window.location.href='services.php'">
                        <div class="quick-link-head">
                            <div class="quick-link-media">
                                <img src="img/testimonios/nino_2_testimonio.jpg" alt="Services">
                            </div>
                            <div class="quick-link-icon-wrap">
                                <img src="img/home/icono_therapy.png" alt="Services Icon" class="quick-link-icon">
                            </div>
                            <h3 class="quick-link-title" data-i18n-es="Servicios" data-i18n-en="Services">Services</h3>
                        </div>
                        <p class="quick-link-desc" data-i18n-es="Utilizamos una variedad de enfoques terapéuticos avanzados para ayudar a nuestros pacientes a lograr cada meta..." data-i18n-en="We utilize a variety of treatment approach to help our patients achieve their goals...">We utilize a variety of treatment approach to help our patients achieve their goals...</p>
                        <a href="services.php" class="quick-link-btn" data-i18n-es="Ver Servicios" data-i18n-en="View Services">View Services</a>
                    </article>

                    <!-- Tarjeta 3: Testimonials -->
                    <article class="quick-link-card" style="cursor: pointer;" onclick="window.location.href='testimonios.php'">
                        <div class="quick-link-head">
                            <div class="quick-link-media">
                                <img src="img/home/primertestimonio.jpg" alt="Testimonials">
                            </div>
                            <div class="quick-link-icon-wrap">
                                <img src="img/home/icono_estrella.png" alt="Testimonials Icon" class="quick-link-icon">
                            </div>
                            <h3 class="quick-link-title" data-i18n-es="Testimonios" data-i18n-en="Testimonials">Testimonials</h3>
                        </div>
                        <p class="quick-link-desc" data-i18n-es="Lo que dicen las familias sobre nuestro compromiso constante para brindar la atención de más alto nivel." data-i18n-en="What other's are saying about our efforts to provide the highest standard of care.">What other's are saying about our efforts to provide the highest standard of care.</p>
                        <a href="testimonios.php" class="quick-link-btn" data-i18n-es="Ver Todos" data-i18n-en="See All">See All</a>
                    </article>

                </div>
            </div>
        </section>

        <!-- Sección About Us -->
<section id="about" class="about-section">
    <div class="container about-container">
        
        <!-- Columna Izquierda: Texto y CTA -->
        <div class="about-content">
            <span class="about-badge" data-i18n-es="Sobre Nuestra Clínica" data-i18n-en="About Our Clinic">About Our Clinic</span>
            <h2 class="about-title" data-i18n-es="Atención Especializada para el Desarrollo Motor de su Hijo(a)" data-i18n-en="Specialized Care for Your Child's Motor Development">Specialized Care for Your Child's Motor Development</h2>
            
            <p class="about-text" data-i18n-es="En nuestra clínica de terapia física pediátrica, transformamos el futuro de sus hijos brindando un apoyo especializado y cercano. Nos especializamos en el tratamiento de tortícolis, retrasos en el desarrollo motor, escoliosis y más. Nuestro equipo altamente capacitado guía a cada niño con un plan individualizado." data-i18n-en="At our pediatric physical therapy clinic, we transform the future of your children by offering specialized and caring support. We specialize in treating torticollis, motor development delays, scoliosis, and more. Our highly skilled team guides each child with a personalized plan.">
                At our pediatric physical therapy clinic, we transform the future of your children by offering specialized and caring support. We specialize in treating torticollis, motor development delays, scoliosis, and more. Our highly skilled team guides each child with a personalized plan.
            </p>
            
            <p class="about-text" data-i18n-es="Imagine a su hijo recuperando la movilidad, la confianza y desarrollando habilidades motoras y posturales óptimas. En nuestra clínica, cada niño avanza con empatía y resultados visibles." data-i18n-en="Imagine your child regaining mobility, confidence, and developing motor and postural skills. At our clinic, every child advances with empathy and visible results.">
                Imagine your child regaining mobility, confidence, and developing motor and postural skills. At our clinic, every child advances with empathy and visible results.
            </p>
            
            <p class="about-text highlight-text" data-i18n-es="Le invitamos a agendar una consulta hoy mismo. Descubra cómo nuestro enfoque especializado puede respaldar a su hijo en un desarrollo saludable. ¡Contáctenos y dé el primer paso!" data-i18n-en="We invite you to book a consultation today. Discover how our specialized approach can support your child in a healthy development. Contact us and take the first step!">
                We invite you to book a consultation today. Discover how our specialized approach can support your child in a healthy development. Contact us and take the first step!
            </p>
            
            <div class="about-cta">
                <button type="button" class="btn-book-appointment" onclick="document.getElementById('openAppointmentModal').click()">
                    <i class="fa-solid fa-calendar-plus"></i>
                    <span data-i18n-es="Agendar una Consulta" data-i18n-en="Book a Consultation">Book a Consultation</span>
                </button>
            </div>
        </div>

        <!-- Columna Derecha: Imagen ilustrativa -->
        <div class="about-image-wrapper">
            <div class="about-image-card">
                <img src="img/home/mujer.jpg" alt="Pediatric Physical Therapy" class="about-img" loading="lazy">
            </div>
        </div>

    </div>
</section>
<!-- Sección de Tarjetas Interactivas con Imagen -->
<section id="interactive-cards" class="cards-section">
    <div class="cards-container">
        
        <!-- Encabezado de la sección -->
        <div class="cards-header">
            <span class="about-badge" data-i18n-es="NUESTROS SERVICIOS" data-i18n-en="OUR SERVICES">OUR SERVICES</span>
            <h2 class="cards-title" data-i18n-es="Nuestros Programas de Especialidad" data-i18n-en="Our Specialty Programs">Our Specialty Programs</h2>
        </div>

        <!-- Grid de Tarjetas Cuadradas con Imagen -->
        <div class="cards-grid">
            
            <!-- Tarjeta 01 -->
            <a href="torticollis.php" class="design-card" aria-label="Ver tratamiento de Torticollis Care">
                <img src="img/home/TORTICOLLIS.jpg" alt="Torticollis Care" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">01</div>
                    <span class="card-name" data-i18n-es="Cuidado de Tortícolis" data-i18n-en="Torticollis Care">Torticollis Care</span>
                </div>
            </a>

            <!-- Tarjeta 02 -->
            <a href="flatfloot.php" class="design-card" aria-label="Ver tratamiento de flatfoot">
                <img src="img/home/FLATFOOT.png" alt="flatfoot" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">02</div>
                    <span class="card-name" data-i18n-es="Terapia de Pie Plano" data-i18n-en="Flatfoot Therapy">Flatfoot Therapy</span>
                </div>
            </a>

            <!-- Tarjeta 03 -->
            <a href="scoliosis.php" class="design-card" aria-label="Ver tratamiento de Scoliosis Therapy">
                <img src="img/home/SCOLIOSIS.jpg" alt="Scoliosis Therapy" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">03</div>
                    <span class="card-name" data-i18n-es="Terapia de Escoliosis" data-i18n-en="Scoliosis Therapy">Scoliosis Therapy</span>
                </div>
            </a>

            <!-- Tarjeta 04 -->
            <a href="cerebral_palsy.php" class="design-card" aria-label="Ver tratamiento de cerebral palsy">
                <img src="img/home/CEREBRAL_PALSY.png" alt="cerebral palsy" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">04</div>
                    <span class="card-name" data-i18n-es="Parálisis Cerebral" data-i18n-en="Cerebral Palsy Care">Cerebral Palsy Care</span>
                </div>
            </a>

            <!-- Tarjeta 05 -->
            <a href="spam_pain.php" class="design-card" aria-label="Ver tratamiento de spasm pain">
                <img src="img/home/SPASM_PAIN.jpg" alt="spasm pain" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">05</div>
                    <span class="card-name" data-i18n-es="Espasmos y Dolor" data-i18n-en="Spasm & Pain Relief">Spasm & Pain Relief</span>
                </div>
            </a>

            <!-- Tarjeta 06 -->
            <a href="w_siting.php" class="design-card" aria-label="Ver tratamiento de w-sitting">
                <img src="img/home/W_SITTING.png" alt="w-sitting" class="card-bg-img" loading="lazy">
                <div class="card-overlay"></div>
                <div class="card-content">
                    <div class="card-number-badge">06</div>
                    <span class="card-name" data-i18n-es="Corrección Postura en W" data-i18n-en="W-Sitting Correction">W-Sitting Correction</span>
                </div>
            </a>

        </div>

    </div>
</section>

        <!-- Sección de Seguros (INSURANCE TAKEN) -->
        <section id="insurance" class="insurance-section">
            <div class="container insurance-container">
                
                <!-- Encabezado estilizado con marco de borde blanco -->
                <div class="insurance-header-box">
                    <h2 class="insurance-title" data-i18n-es="SEGUROS MÉDICOS ACEPTADOS" data-i18n-en="INSURANCE TAKEN">INSURANCE TAKEN</h2>
                </div>

                <!-- Cuadrícula legible distribuida en 3 columnas -->
                <div class="insurance-columns-container">
                    
                    <!-- Columna 1: Metroplus, Aetna, Bcbs, Fidelis -->
                    <div class="insurance-col">
                        <ul class="insurance-list">
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Metroplus</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Aetna</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Bcbs</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Fidelis</span></li>
                        </ul>
                    </div>

                    <!-- Columna 2: Healthfirst, Medicaid, Medicare, Emblemhealth -->
                    <div class="insurance-col">
                        <ul class="insurance-list">
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Healthfirst</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Medicaid</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Medicare</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Emblemhealth</span></li>
                        </ul>
                    </div>

                    <!-- Columna 3: Work Compensation, No-Fault, HIP -->
                    <div class="insurance-col">
                        <ul class="insurance-list">
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>Work Compensation</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>No-Fault</span></li>
                            <li class="insurance-item"><i class="fa-solid fa-circle-check"></i> <span>HIP</span></li>
                        </ul>
                    </div>

                </div>
            </div>
        </section>

        <!-- Sección de Testimonios (TESTIMONIALS) -->
        <section id="testimonials" class="testimonials-section">
            <div class="container testimonials-container">
                
                <!-- Banner de Encabezado Púrpura -->
                <div class="testimonials-header-banner">
                    <h2 class="testimonials-banner-title" data-i18n-es="TESTIMONIOS" data-i18n-en="TESTIMONIALS">TESTIMONIALS</h2>
                    <div class="testimonials-banner-underline"></div>
                </div>

                <!-- Tres tarjetas modernas alineadas horizontalmente que dirigen a la página interna -->
                <div class="testimonials-grid">
                    
                    <!-- Primera Tarjeta: Mom -->
                    <article class="testimonial-card" style="cursor: pointer;" onclick="window.location.href='testimonios.php'" title="Click to view all testimonials">
                        <!-- 1. Foto circular del paciente/familiar -->
                        <div class="testimonial-photo-wrap">
                            <img src="img/home/primertestimonio.jpg" alt="Foto testimonio Mom" class="testimonial-photo" onerror="this.src='img/home/primertestimonio.png'">
                        </div>
                        <!-- Caja de contenido blanca -->
                        <div class="testimonial-content-box">
                            <!-- 2. Ícono de comillas -->
                            <div class="testimonial-quote-badge" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                            <!-- 3. Texto del testimonio -->
                            <p class="testimonial-quote-text" data-i18n-es="&ldquo;Mi familia y yo estamos muy agradecidos con la Dra. Sánchez. Nuestro bebé nació prematuro y tenía dificultades menores del desarrollo debido a bajo tono muscular. La Dra. Sánchez trabajó con él y vimos una mejoría notable en muy poco tiempo. El personal y el ambiente son súper amables y cálidos. ¡Muy recomendados!&rdquo;" data-i18n-en="&ldquo;My family and I are so grateful to Dr. Sánchez. Our baby was born a preemie and had very minor developmental issues related to low muscle tone. Dr. Sánchez worked with him and we are seeing such improvement in a very short time. Her office staff is friendly, and the environment is super warm to families. Highly recommend!&rdquo;">
                                "My family and I are so grateful to Dr. Sánchez. Our baby was born a preemie and had very minor developmental issues related to low muscle tone. Dr. Sánchez worked with him and we are seeing such improvement in a very short time. Her office staff is friendly, and the environment is super warm to families. Highly recommend!"
                            </p>
                            <!-- 4. Autor -->
                            <div class="testimonial-author" data-i18n-es="Mamá" data-i18n-en="Mom">Mom</div>
                        </div>
                    </article>

                    <!-- Segunda Tarjeta: Nathaniel Torrado -->
                    <article class="testimonial-card" style="cursor: pointer;" onclick="window.location.href='testimonios.php'" title="Click to view all testimonials">
                        <!-- 1. Foto circular del paciente/familiar -->
                        <div class="testimonial-photo-wrap">
                            <img src="img/home/segundo_testimonio.jpg" alt="Foto testimonio Nathaniel Torrado" class="testimonial-photo" onerror="this.src='img/home/segundo_testimonio.png'">
                        </div>
                        <!-- Caja de contenido blanca -->
                        <div class="testimonial-content-box">
                            <!-- 2. Ícono de comillas -->
                            <div class="testimonial-quote-badge" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                            <!-- 3. Texto del testimonio -->
                            <p class="testimonial-quote-text" data-i18n-es="&ldquo;Cuando mi médico me dijo por primera vez que mi hijo tenía tortícolis, me preocupé mucho. Buscando fisioterapeuta conocí Buddies In Motion. Estoy sumamente feliz con el progreso de mi hijo; la doctora y todo el equipo son muy cálidos y acogedores, me dieron mucha tranquilidad. Recomiendo la clínica a todos.&rdquo;" data-i18n-en="&ldquo;When my Doctor first told me my son had torticollis, I was really worried. After searching for a physical therapist, I came across Buddies In Motion. I am extremely happy with my son's progress; the Doctor and the staff are very warm and welcoming, making me feel at ease. I would recommend the office to everyone.&rdquo;">
                                "When my Doctor first told me my son had torticollis, I was really worried. After searching for a physical therapist, I came across Buddies In Motion. I am extremely happy with my son's progress; the Doctor and the staff are very warm and welcoming, making me feel at ease. I would recommend the office to everyone."
                            </p>
                            <!-- 4. Autor -->
                            <div class="testimonial-author">Nathaniel Torrado</div>
                        </div>
                    </article>

                    <!-- Tercera Tarjeta: Maher Siddik -->
                    <article class="testimonial-card" style="cursor: pointer;" onclick="window.location.href='testimonios.php'" title="Click to view all testimonials">
                        <!-- 1. Foto circular del paciente/familiar -->
                        <div class="testimonial-photo-wrap">
                            <img src="img/home/tercer_testimonio.jpg" alt="Foto testimonio Maher Siddik" class="testimonial-photo" onerror="this.src='img/home/tercer_testimonio.png'">
                        </div>
                        <!-- Caja de contenido blanca -->
                        <div class="testimonial-content-box">
                            <!-- 2. Ícono de comillas -->
                            <div class="testimonial-quote-badge" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                            <!-- 3. Texto del testimonio -->
                            <p class="testimonial-quote-text" data-i18n-es="&ldquo;Me encanta Buddies in Motion. La mejoría que vi en mi hijo en pocas semanas fue maravillosa. El personal es muy amable y servicial, y la terapeuta es fantástica. Siento que mi hijo está en el mejor lugar posible para su terapia (marcha en puntillas).&rdquo;" data-i18n-en="&ldquo;I really like Buddies in Motion; the improvement I saw in my son within a few weeks was amazing. The staff there are really friendly and helpful, and the therapist is absolutely wonderful. I feel my son is in the best place possible for his therapy (walking on his toes).&rdquo;">
                                "I really like Buddies in Motion; the improvement I saw in my son within a few weeks was amazing. The staff there are really friendly and helpful, and the therapist is absolutely wonderful. I feel my son is in the best place possible for his therapy (walking on his toes)."
                            </p>
                            <!-- 4. Autor -->
                            <div class="testimonial-author">Maher Siddik</div>
                        </div>
                    </article>
                </div>

                <!-- Botón CTA para ver todos los testimonios -->
                <div style="text-align: center; margin-top: 2.5rem;">
                    <a href="testimonios.php" class="quick-link-btn" style="display: inline-flex; align-items: center; gap: 0.6rem; background: var(--purple-card); color: #ffffff; padding: 0.9rem 2.4rem; border-radius: 50px; font-weight: 700; font-size: 1rem; text-decoration: none; box-shadow: var(--shadow-card-purple); transition: var(--transition);">
                        <i class="fa-solid fa-comments"></i>
                        <span data-i18n-es="Ver Todos los Testimonios" data-i18n-en="See All Testimonials">See All Testimonials</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Sección Combinada: Mascot + Address -->
<section id="contact-address" class="contact-address-section">
    <div class="contact-address-container">
        
        <!-- 1. Sección del Perrito (Mascot Card) -->
        <div class="mascot-card">
            <span class="about-badge" data-i18n-es="Nuestra Mascota" data-i18n-en="Our Mascot">Our Mascot</span>
            
            <div class="mascot-content-wrapper">
                <div class="mascot-speech-bubble">
                    <img src="img/home/contac_us_dog.png" alt="Buddies in Motion Mascot" class="mascot-img" loading="lazy">
                </div>
            </div>
        </div>

        <!-- 2. Sección de Address (Información de Contacto) -->
        <div class="address-card">
            <span class="about-badge" data-i18n-es="Visítanos" data-i18n-en="Visit Us">Visit Us</span>
            <h2 class="address-title" data-i18n-es="Dirección e Información de Contacto" data-i18n-en="Address & Contact Information">Address & Contact Information</h2>
            
            <ul class="address-info-list">
                <!-- Dirección -->
                <li class="address-item">
                    <div class="address-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="address-text">
                        <strong data-i18n-es="Dirección" data-i18n-en="Address">Address</strong>
                        <p>33-47 91 St. – Ground floor Jackson Heights, NY 11372</p>
                    </div>
                </li>

                <!-- Teléfonos -->
                <li class="address-item">
                    <div class="address-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="address-text">
                        <strong data-i18n-es="Teléfonos de Contacto" data-i18n-en="Phone Numbers">Phone Numbers</strong>
                        <p class="address-phones-row">
                            <a href="tel:3474952219">(347) 495-2219</a>
                            <a href="tel:3474801657">(347) 480-1657</a>
                            <a href="tel:9294012696">(929) 401-2696</a>
                        </p>
                    </div>
                </li>

                <!-- Fax -->
                <li class="address-item">
                    <div class="address-icon"><i class="fa-solid fa-fax"></i></div>
                    <div class="address-text">
                        <strong data-i18n-es="Fax" data-i18n-en="Fax">Fax</strong>
                        <p>(347) 242-3733</p>
                    </div>
                </li>

                <!-- Email -->
                <li class="address-item">
                    <div class="address-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="address-text">
                        <strong data-i18n-es="Correo Electrónico" data-i18n-en="Email">Email</strong>
                        <p><a href="mailto:buddiesinmotion@gmail.com">buddiesinmotion@gmail.com</a></p>
                    </div>
                </li>
            </ul>

            <!-- Horario y Compromiso -->
            <div class="address-commitment">
                <i class="fa-solid fa-clock commitment-icon"></i>
                <p data-i18n-es="Nos comprometemos a atenderle dentro de los 15 minutos de su hora de cita programada.<br><strong>Lun-Vie: 11:00 AM a 8:00 PM</strong>" data-i18n-en="We are committed to treating you within 15 minutes of your scheduled appointment time.<br><strong>Mon-Fri: 11:00AM to 8:00PM</strong>">
                    We are committed to treating you within 15 minutes of your scheduled appointment time.<br>
                    <strong>Mon-Fri: 11:00AM to 8:00PM</strong>
                </p>
            </div>

            <!-- Redes Sociales Reorganizadas -->
            <div class="socials-wrapper">
                <span class="socials-title" data-i18n-es="Síguenos y Conéctate" data-i18n-en="Follow & Connect With Us">Follow & Connect With Us</span>
                <div class="social-buttons-row">
                    <a href="https://facebook.com/BuddiesinmotionPT" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-btn" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://google.com" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Google Plus"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-btn" aria-label="Yelp"><i class="fa-brands fa-yelp"></i></a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- SECCIÓN FINAL: VIDEOS, UBICACIÓN Y FOOTER -->
<footer id="page-footer" class="site-footer">
    <div class="footer-container">
        
        <!-- 1. SECCIÓN DE VIDEOS "CÓMO LLEGAR" -->
        <div class="footer-videos-section">
            <div class="footer-videos-grid">
                
                <!-- Tarjeta Video 1 -->
                <div class="video-card">
                    <h3 class="video-card-title">
                        <i class="fa-solid fa-circle-play"></i> <span data-i18n-es="Cómo llegar a Buddies in Motion" data-i18n-en="How to get to Buddies in Motion">Cómo llegar a Buddies in Motion</span>
                    </h3>
                    <div class="video-embed-wrapper">
                        <iframe src="https://www.youtube.com/embed/H-f4YQnEpdE?si=OaxEww9kH3KXEmNA" title="Cómo llegar a Buddies in Motion - Indicaciones 1" loading="lazy" allowfullscreen></iframe>
                    </div>
                </div>

                <!-- Tarjeta Video 2 -->
                <div class="video-card">
                    <h3 class="video-card-title">
                        <i class="fa-solid fa-circle-play"></i> <span data-i18n-es="Dónde encontrarnos" data-i18n-en="Where to find us">Where to find us</span>
                    </h3>
                    <div class="video-embed-wrapper">
                        <iframe src="https://www.youtube.com/embed/kUKUNvZJnTY?si=KN3DWgVwga7EUARV" title="Cómo llegar a Buddies in Motion - Indicaciones 2" loading="lazy" allowfullscreen></iframe>
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. SECCIÓN DE UBICACIÓN Y MAPA INTEGRADO -->
        <div class="footer-location-section">
            <div class="location-card">
                
                <!-- Lado Izquierdo: Información -->
                <div class="location-info">
                    <span class="about-badge" data-i18n-es="Ubicación" data-i18n-en="Location">Location</span>
                    <h3 class="location-card-title">Buddies in Motion</h3>
                    
                    <div class="location-address-details">
                        <div class="address-icon-box">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <p class="address-text-content">
                            33-47 91 St. – Ground floor<br>
                            Jackson Heights, NY 11372
                        </p>
                    </div>

                    <a href="https://maps.google.com/?q=33-47+91+St+Jackson+Heights+NY+11372" target="_blank" rel="noopener noreferrer" class="btn-google-maps">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span data-i18n-es="Ver en Google Maps" data-i18n-en="View on Google Maps">Ver en Google Maps</span>
                    </a>
                </div>

                <!-- Lado Derecho: Mapa Integrado -->
                <div class="location-map-wrapper">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3021.983944111306!2d-73.8778604!3d40.7513904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25f00222a1ab5%3A0x6bd708453472099!2s33-47%2091st%20St%20Ground%20Floor%2C%20Jackson%20Heights%2C%20NY%2011372!5e0!3m2!1sen!2sus!4v1700000000000" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div>
        </div>

        <!-- 3. BARRA INFERIOR DE CIERRE: LOGO MOUNT SINAI -->
        <div class="footer-bottom-bar">
            <!-- Logo Mount Sinai Conservado -->
            <div class="mount-sinai-brand">
                <img src="img/home/logo_imagen_final_home.png" alt="Mount Sinai - Trusted Rehabilitation Provider Network" class="mount-sinai-logo" loading="lazy">
            </div>
        </div>

    </div>
</footer>

    </main>

    <!-- Script de Interacción -->
    <script src="media/media.js" defer></script>
<?php
if (file_exists(__DIR__ . '/includes/footer.php') && filesize(__DIR__ . '/includes/footer.php') > 0) {
    include_once __DIR__ . '/includes/footer.php';
} else {
    echo '</body></html>';
}
?> 