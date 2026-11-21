<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Buddies In Motion</title>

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
    <link rel="stylesheet" href="styles/testimonios.css?v=<?= filemtime(__DIR__ . '/styles/testimonios.css') ?>">
</head>

<body>

    <!-- ==========================================================================
       HEADER PRINCIPAL DEL SITIO
       (Mantiene la navegación y estilo del sitio sin selector de idioma)
       ========================================================================== -->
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

        <!-- 2. Segunda Barra de Navegación -->
        <div class="main-header">
            <div class="container header-container">
                <!-- Logotipo Principal -->
                <a href="index.php" class="header-logo" title="Buddies In Motion - Inicio">
                    <img src="img/galeria/logo.png" alt="Buddies in Motion" class="logo-image">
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/testimonios/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/testimonios/mujer.jpg') center/cover no-repeat;">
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
           1. HERO BANNER DE TESTIMONIOS
           ========================================================================== -->
        <section class="testimonials-hero-banner">
            <div class="testimonials-hero-container">
                <span class="testimonials-badge-hero">
                    <i class="fa-solid fa-heart-pulse"></i> <span data-i18n-es="Experiencias de Familias y Pacientes" data-i18n-en="Patient &amp; Family Experiences">Patient &amp; Family Experiences</span>
                </span>
                <h1 class="testimonials-hero-title" data-i18n-es="TESTIMONIOS" data-i18n-en="TESTIMONIALS">
                    TESTIMONIALS
                </h1>
                <p class="testimonials-hero-desc" data-i18n-es="Historias reales de superación, alegría y logros alcanzados por niños y sus familias en Buddies in Motion." data-i18n-en="Real stories of improvement, joy, and developmental milestones achieved by children and their families with Buddies in Motion.">
                    Real stories of improvement, joy, and developmental milestones achieved by children and their families with Buddies in Motion.
                </p>
                <div class="breadcrumb-nav">
                    <a href="index.php"><i class="fa-solid fa-house"></i> <span data-i18n-es="Inicio" data-i18n-en="Home">Home</span></a>
                    <span class="separator">/</span>
                    <span class="current" data-i18n-es="Testimonios" data-i18n-en="Testimonials">Testimonials</span>
                </div>
            </div>
        </section>

        <!-- ==========================================================================
           2. SECCIÓN PRINCIPAL CON LOS TESTIMONIOS ORIGINALES
           ========================================================================== -->
        <section class="testimonials-main-section">
            <div class="testimonials-wrapper">

                <!-- Encabezado de la Sección -->
                <div class="testimonials-section-header">
                    <span class="testimonials-subbadge">
                        <i class="fa-solid fa-star"></i> <span data-i18n-es="Experiencias Reales" data-i18n-en="Real Experiences">Real Experiences</span>
                    </span>
                    <h2 class="testimonials-section-title" data-i18n-es="Lo que dicen las familias sobre nuestro compromiso y excelencia en el cuidado." data-i18n-en="What others are saying about our efforts to provide the highest standard of care.">
                        What others are saying about our efforts to provide the highest standard of care.
                    </h2>
                    <p class="testimonials-section-intro" data-i18n-es="Descubre las vivencias auténticas de padres que confiaron en nosotros para el desarrollo físico y motor de sus hijos." data-i18n-en="Discover the genuine experiences of parents who entrusted us with their children's motor and physical development.">
                        Discover the genuine experiences of parents who entrusted us with their children's motor and physical development.
                    </p>
                    <div class="testimonials-divider-line"></div>
                </div>

                <!-- Cuadrícula de Testimonios con Fotografías Protagonistas -->
                <div class="testimonials-cards-grid">

                    <!-- Testimonio 1: Marianne B. -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_1_testimonios.jpg" alt="Testimonio de Marianne B. en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Marianne B.</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Cuidado Pediátrico" data-i18n-en="Pediatric Care">Pediatric Care</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Mi hijo fue remitido a Buddies in Motion tras ser diagnosticado con tortícolis. Tenía poco más de 7 meses. Como madre estaba nerviosa, pero al entrar sentí una gran calidez. MaryLuz fue excepcionalmente cariñosa y paciente. Nos enseñó ejercicios para hacer en casa y en un mes de estiramientos diarios y visitas semanales, ¡el cambio fue enorme! Muy recomendados." data-i18n-en="My son was referred to Buddies in Motion after he was diagnosed with torticollis. He was a little over 7 months old, and he was at a very fidgety age! I was a nervous mom, but upon entering Buddies in Motion, I had a warm feeling about the space and staff. I found MaryLuz to exceptionally warn and caring with the children she was working with, and instantly became less hesitant about treatment. She was nurturing and gentle with my son and reassured me that we can improve his neck and that we had to work as a team in order to do so. She taught both me and my husband exercises to work on with him at him, and within a month of daily stretches in the house and weekly visits to the facility, there was a huge difference! We were so happy with the services, experience, and outcome and highly recommend Buddies in Motion for any Physical Therapy needs.">My son was referred to Buddies in Motion after he was diagnosed with torticollis. He was a little over 7 months old, and he was at a very fidgety age! I was a nervous mom, but upon entering Buddies in Motion, I had a warm feeling about the space and staff. I found MaryLuz to exceptionally warn and caring with the children she was working with, and instantly became less hesitant about treatment. She was nurturing and gentle with my son and reassured me that we can improve his neck and that we had to work as a team in order to do so. She taught both me and my husband exercises to work on with him at him, and within a month of daily stretches in the house and weekly visits to the facility, there was a huge difference! We were so happy with the services, experience, and outcome and highly recommend Buddies in Motion for any Physical Therapy needs.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 2: Angel J. -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_2_testimonio.jpg" alt="Testimonio de Angel J. en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Angel J.</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Terapia Pediátrica" data-i18n-en="Pediatric Therapy">Pediatric Therapy</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Les recomiendo a todos acudir a la fisioterapia pediátrica de Buddies In Motion, es el mejor lugar. Ayudaron a mis hijos a sentirse más seguros de sí mismos. Como padre, siento que hice algo maravilloso por mis hijos al llevarlos allí." data-i18n-en="I recommend all of you to go to Buddies In Motion pediatric physical therapy since it’s the best place. They helped my kids feel more secure about themselves. As a parent, I also feel like I did something great for my kids and myself by taking them to be treated there.">I recommend all of you to go to Buddies In Motion pediatric physical therapy since it’s the best place. They helped my kids feel more secure about themselves. As a parent, I also feel like I did something great for my kids and myself by taking them to be treated there.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 3: Nathaniel Torrado -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_3_testimonio.jpg" alt="Testimonio de Nathaniel Torrado en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Nathaniel Torrado</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Tratamiento Tortícolis" data-i18n-en="Torticollis Care">Torticollis Care</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Cuando el médico me dijo por primera vez que mi hijo tenía tortícolis, estaba muy preocupada. Tras buscar terapeutas, encontré Buddies In Motion. Estoy sumamente feliz con el progreso de mi hijo; la doctora y el personal son muy cálidos y nos hicieron sentir en confianza." data-i18n-en="When my Doctor first told me my son had torticollis, I was really worried after searching for a physical therapist, I came across Buddies In Motion. I am extremely happy with my son’s progress, the Doctor and the staff are very warm and welcoming they made me feel more at ease. I would recommend the office to everyone.">When my Doctor first told me my son had torticollis, I was really worried after searching for a physical therapist, I came across Buddies In Motion. I am extremely happy with my son’s progress, the Doctor and the staff are very warm and welcoming they made me feel more at ease. I would recommend the office to everyone.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 4: Mom -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_4_testimonio.jpg" alt="Testimonio de Mom en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name" data-i18n-es="Mamá de Paciente" data-i18n-en="Mom">Mom</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Soporte al Desarrollo" data-i18n-en="Developmental Support">Developmental Support</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Mi familia y yo estamos muy agradecidos con la Dra. Sánchez. Nuestro bebé nació prematuro y tenía desafíos de tono muscular bajo. La Dra. Sánchez trabajó con él y hemos visto grandes avances en muy poco tiempo. El ambiente es super amigable y cálido para las familias." data-i18n-en="My family and I are so gratefull to Dr. Sánchez. Our baby was born a preemie and had very minor developmental issues relarted to low muscle tone. Dr. Sánchez worked with him and we are seeing such improvement in a very short time. Her office staff is a the enviromment is surer friendly, and very warm to families. Highly recommend !">My family and I are so gratefull to Dr. Sánchez. Our baby was born a preemie and had very minor developmental issues relarted to low muscle tone. Dr. Sánchez worked with him and we are seeing such improvement in a very short time. Her office staff is a the enviromment is surer friendly, and very warm to families. Highly recommend !</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 5: Maher Siddik -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_5_testimonio.jpg" alt="Testimonio de Maher Siddik en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Maher Siddik</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Terapia de Marcha" data-i18n-en="Gait &amp; Walking Therapy">Gait &amp; Walking Therapy</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Me encanta Buddies in Motion, la mejoría que vi en mi hijo en pocas semanas fue asombrosa. El personal es muy amable y la terapeuta Miss Mary es maravillosa. Siento que mi hijo está en el mejor lugar para su terapia (caminar de puntillas)." data-i18n-en="I really like Buddies in Motion, the improvement I saw in my son within a few weeks was amazing. The staff there are really friendly and helpful, and the therapist. Miss Mary is absolutely wonderful. I feel my son is in the best place possible for his therapy (walking on his toes).">I really like Buddies in Motion, the improvement I saw in my son within a few weeks was amazing. The staff there are really friendly and helpful, and the therapist. Miss Mary is absolutely wonderful. I feel my son is in the best place possible for his therapy (walking on his toes).</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 6: Cindy Hernández -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_6_testimonio.jpg" alt="Testimonio de Cindy Hernández en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Cindy Hernández</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Fortalecimiento Físico" data-i18n-en="Strengthening Therapy">Strengthening Therapy</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Estoy muy contenta de traer a mi hija a Buddies In Motion porque desde que inició sus terapias sus pies han mejorado mucho y ahora tiene más fuerza. Recomiendo a las personas cuyos hijos necesiten terapia que vengan aquí, muy recomendado." data-i18n-en="I am very happy to bring my daughter to Buddies In Motion because since she started her therapies her feet have improved and now she has a bit more strength in her feet. I recommend it to people who have children who need therapy to come to Buddies In Motion, very recommended and they also have therapies for adults.">I am very happy to bring my daughter to Buddies In Motion because since she started her therapies her feet have improved and now she has a bit more strength in her feet. I recommend it to people who have children who need therapy to come to Buddies In Motion, very recommended and they also have therapies for adults.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 7: Estrella Pérez -->
                    <article class="testimonial-card-item">
                        <div class="testimonial-image-container">
                            <img src="img/testimonios/nino_7_testimonio.jpg" alt="Testimonio de Estrella Pérez en Buddies in Motion" class="testimonial-img">
                            <div class="testimonial-image-overlay"></div>
                            <div class="testimonial-quote-bubble" aria-hidden="true">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                        </div>
                        <div class="testimonial-content-wrapper">
                            <div class="testimonial-author-row">
                                <div>
                                    <h3 class="testimonial-author-name">Estrella Pérez</h3>
                                    <div class="testimonial-stars-rating" aria-label="5 de 5 estrellas">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <span class="testimonial-patient-tag" data-i18n-es="Equilibrio y Movilidad" data-i18n-en="Balance &amp; Mobility">Balance &amp; Mobility</span>
                            </div>
                            <div class="testimonial-text-body">
                                <p data-i18n-es="Mi hija se ha beneficiado enormemente de las terapias. Antes solía tropezar con frecuencia y me angustiaba, pero tras varias sesiones casi no tropieza y camina con mucha más confianza y energía. A mi hija le encanta el equipo." data-i18n-en="My daughter has benefited from the therapies at first she did not like the sessions but now she’s eager to come. Before she used to fall frequently and hurt herself and it used to worry me a lot but after taking some sessions she bearly falls and walks w more confidence. At home she now walks every where and has more energy, my daughter loves the staff and she is always traeted well and so am I.">My daughter has benefited from the therapies at first she did not like the sessions but now she’s eager to come. Before she used to fall frequently and hurt herself and it used to worry me a lot but after taking some sessions she bearly falls and walks w more confidence. At home she now walks every where and has more energy, my daughter loves the staff and she is always traeted well and so am I.</p>
                            </div>
                        </div>
                    </article>

                    <!-- Testimonio 8: Testimonials from Satisfied Parents (Tarjeta Destacada sin imagen) -->
                    <article class="testimonial-card-featured">
                        <div class="featured-quote-icon-box" aria-hidden="true">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>
                        <div class="featured-quote-content">
                            <span class="featured-quote-tag">
                                <i class="fa-solid fa-heart"></i> <span data-i18n-es="Logro Destacado" data-i18n-en="Milestone Achievement">Milestone Achievement</span>
                            </span>
                            <div class="featured-quote-text" data-i18n-es="&ldquo;Quiero agradecer infinitamente a Mary. Después de terminar la terapia continuamos con los ejercicios en casa. Mélanie comenzó a caminar a los 9 meses y medio y ustedes marcaron el impacto más positivo en su vida.&rdquo;" data-i18n-en="&ldquo;I wasn’t able to follow up with your Mary, but I want to say thank you soooooo much. After we stopped the therapy we continued with the exercises. Mélanie started walking at 9 1/2 months and you made the biggest impact in her life.&rdquo;">
                                &ldquo;I wasn’t able to follow up with your Mary, but I want to say thank you soooooo much. After we stopped the therapy we continued with the exercises. Mélanie started walking at 9 1/2 months and you made the biggest impact in her life.&rdquo;
                            </div>
                            <div class="featured-quote-author">
                                <i class="fa-solid fa-user-check"></i>
                                <span data-i18n-es="Familia Agradecida" data-i18n-en="Testimonials from Satisfied Parents">Testimonials from Satisfied Parents</span>
                            </div>
                        </div>
                    </article>

                </div>

                <!-- Banner CTA al final de testimonios -->
                <div class="testimonials-cta-banner">
                    <div class="testimonials-cta-container">
                        <h3 class="testimonials-cta-title" data-i18n-es="¿Listo para Apoyar el Crecimiento de tu Hijo(a)?" data-i18n-en="Ready to Support Your Child's Growth?">Ready to Support Your Child's Growth?</h3>
                        <p class="testimonials-cta-desc" data-i18n-es="Únete a nuestra comunidad de familias felices. Agenda una evaluación personalizada con nuestros especialistas en fisioterapia pediátrica." data-i18n-en="Join our community of thriving families. Schedule a personalized consultation with our pediatric physical therapy specialists.">
                            Join our community of thriving families. Schedule a personalized consultation with our pediatric physical therapy specialists.
                        </p>
                        <div class="testimonials-cta-buttons">
                            <button type="button" class="btn-cta-primary btn-book-appointment">
                                <i class="fa-solid fa-calendar-check"></i>
                                <span data-i18n-es="Book an Appointment" data-i18n-en="Book an Appointment">Book an Appointment</span>
                            </button>
                            <a href="index.php" class="btn-cta-secondary">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span data-i18n-es="Volver al Inicio" data-i18n-en="Back to Home">Back to Home</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    
<?php include_once __DIR__ . '/includes/footer.php'; ?>
