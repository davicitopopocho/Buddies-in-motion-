<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Buddies In Motion Pediatric Physical Therapy</title>
    <meta name="description" content="Explore our photo and video gallery at Buddies In Motion. Tour our pediatric physical therapy facilities, equipment, and therapy sessions in Queens, NY.">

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
    <link rel="stylesheet" href="styles/gallery.css?v=<?= filemtime(__DIR__ . '/styles/gallery.css') ?>">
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
                        <button type="button" class="lang-btn active" id="btn-lang-en" data-lang="en" aria-label="English">
                            <span class="flag-icon">🇺🇸</span>
                            <span>English</span>
                        </button>
                        <button type="button" class="lang-btn" id="btn-lang-es" data-lang="es" aria-label="Español">
                            <span class="flag-icon">🇪🇸</span>
                            <span>Español</span>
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
                    <img src="img/galeria/logo.png" alt="Buddies in Motion" class="logo-image">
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
                        <span data-i18n-es="Agendar una Cita" data-i18n-en="Book an Appointment">Book an Appointment</span>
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
        <div class="appointment-modal-card" style="background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.98) 100%), url('img/galeria/mujer.jpg');">
            
            <!-- Botón de Cerrar Modal -->
            <button type="button" class="modal-close-btn" id="closeAppointmentModal" aria-label="Cerrar modal">&times;</button>

            <!-- Columna Lateral Izquierda: Presentación Especialista (mujer.jpg) -->
            <div class="modal-specialist-panel" style="background: linear-gradient(180deg, rgba(153, 44, 111, 0.25) 0%, rgba(15, 23, 42, 0.9) 100%), url('img/galeria/mujer.jpg') center/cover no-repeat;">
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
                        <h2 id="modalTitle" data-i18n-es="Agendar una Cita" data-i18n-en="Book an Appointment">Book an Appointment</h2>
                        <p data-i18n-es="Completa la encuesta previa para asignar la sesión ideal a tu niño(a)." data-i18n-en="Complete the preliminary survey so we can tailor the best session for your child.">Completa la encuesta previa para asignar la sesión ideal a tu niño(a).</p>
                    </div>
                    <!-- Selector de Idioma dentro del Modal / Encuesta -->
                    <div class="lang-selector-pill modal-lang" role="group" aria-label="Selector de Idioma Formulario">
                        <button type="button" class="lang-btn active" data-lang="en" aria-label="Switch to English">
                            <span class="flag-icon">🇺🇸</span>
                            <span>English</span>
                        </button>
                        <button type="button" class="lang-btn" data-lang="es" aria-label="Cambiar a Español">
                            <span class="flag-icon">🇪🇸</span>
                            <span>Español</span>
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

        <!-- 1. HERO BANNER -->
        <section class="gal-hero" aria-label="Gallery Hero">
            <div class="gal-hero-bg" aria-hidden="true"></div>
            <div class="gal-hero-inner">
                <span class="gal-badge"><i class="fa-solid fa-images"></i> <span data-i18n-es="Instalaciones y Momentos" data-i18n-en="Facility & Moments">Facility & Moments</span></span>
                <h1 class="gal-hero-title" data-i18n-es="GALERÍA" data-i18n-en="GALLERY">GALLERY</h1>
                <p class="gal-hero-subtitle" data-i18n-es="Conoce nuestros acogedores espacios de fisioterapia pediátrica, modernos equipos de rehabilitación y los logros terapéuticos más inspiradores." data-i18n-en="Tour our welcoming pediatric physical therapy spaces, modern rehabilitation equipment, and heartwarming therapy milestones.">Tour our welcoming pediatric physical therapy spaces, modern rehabilitation equipment, and heartwarming therapy milestones.</p>
                <nav class="gal-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php" data-i18n-es="Inicio" data-i18n-en="Home">Home</a>
                    <span class="sep">/</span>
                    <span class="current" data-i18n-es="Galería" data-i18n-en="Gallery">Gallery</span>
                </nav>
            </div>
        </section>

        <!-- 2. VIDEO SHOWCASE SECTION -->
        <section class="gal-videos-section" aria-label="Video Tours">
            <div class="gal-videos-inner">
                <div class="gal-section-header">
                    <span class="gal-section-label"><i class="fa-solid fa-circle-play"></i> <span data-i18n-es="Videos Destacados" data-i18n-en="Video Highlights">Video Highlights</span></span>
                    <h2 class="gal-section-title" data-i18n-es="Explora Nuestras Instalaciones e Historias" data-i18n-en="Explore Our Facility & Stories">Explore Our Facility & Stories</h2>
                    <p class="gal-section-desc" data-i18n-es="Realiza un recorrido en video por nuestra clínica de rehabilitación en Queens, conoce nuestra ubicación y descubre nuestra práctica." data-i18n-en="Take a video tour inside our Queens rehabilitation clinic, explore our location, and learn more about our practice.">Take a video tour inside our Queens rehabilitation clinic, explore our location, and learn more about our practice.</p>
                </div>
                <div class="gal-videos-grid">

                    <!-- Video 1 -->
                    <div class="gal-video-card">
                        <div class="gal-video-frame">
                            <iframe
                                src="https://www.youtube.com/embed/H-f4YQnEpdE?feature=oembed&rel=0"
                                title="How to get to Buddies in Motion"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="gal-video-info">
                            <i class="fa-solid fa-route"></i>
                            <h3 class="gal-video-title" data-i18n-es="Cómo llegar a Buddies in Motion" data-i18n-en="How to get to Buddies in Motion">How to get to Buddies in Motion</h3>
                        </div>
                    </div>

                    <!-- Video 2 -->
                    <div class="gal-video-card">
                        <div class="gal-video-frame">
                            <iframe
                                src="https://www.youtube.com/embed/RaT-iJ5BxVg?feature=oembed&rel=0"
                                title="Inside Buddies in Motion Physical Therapy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="gal-video-info">
                            <i class="fa-solid fa-hospital-user"></i>
                            <h3 class="gal-video-title" data-i18n-es="Dentro de Buddies in Motion Fisioterapia" data-i18n-en="Inside Buddies in Motion Physical Therapy">Inside Buddies in Motion Physical Therapy</h3>
                        </div>
                    </div>

                    <!-- Video 3 -->
                    <div class="gal-video-card">
                        <div class="gal-video-frame">
                            <iframe
                                src="https://www.youtube.com/embed/kUKUNvZJnTY?feature=oembed&rel=0"
                                title="Where to find us"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="gal-video-info">
                            <i class="fa-solid fa-location-dot"></i>
                            <h3 class="gal-video-title" data-i18n-es="Dónde encontrarnos" data-i18n-en="Where to find us">Where to find us</h3>
                        </div>
                    </div>

                    <!-- Video 4 -->
                    <div class="gal-video-card">
                        <div class="gal-video-frame">
                            <iframe
                                src="https://www.youtube.com/embed/lhFBdcPdK8g?feature=oembed&rel=0"
                                title="03/2/2013 - 6/20/2026 RIP our beloved JAX"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                        <div class="gal-video-info">
                            <i class="fa-solid fa-paw"></i>
                            <h3 class="gal-video-title" data-i18n-es="03/2/2013 - 6/20/2026 QEPD nuestro querido JAX" data-i18n-en="03/2/2013 - 6/20/2026 RIP our beloved JAX">03/2/2013 - 6/20/2026 RIP our beloved JAX</h3>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. PHOTO GALLERY GRID -->
        <section class="gal-photos-section" aria-label="Photo Gallery">
            <div class="gal-photos-inner">
                <div class="gal-section-header">
                    <span class="gal-section-label"><i class="fa-solid fa-camera"></i> <span data-i18n-es="Colección de Fotos" data-i18n-en="Photo Collection">Photo Collection</span></span>
                    <h2 class="gal-section-title" data-i18n-es="Nuestra Práctica en Imágenes" data-i18n-en="Our Practice in Pictures">Our Practice in Pictures</h2>
                    <p class="gal-section-desc" data-i18n-es="Haz clic en cualquier imagen para verla en alta resolución." data-i18n-en="Click on any image to view it in high resolution.">Click on any image to view it in high resolution.</p>
                </div>

                <div class="gal-photos-grid" id="galleryGrid">

                    <!-- Photo 01 -->
                    <div class="gal-photo-item" data-index="0" data-src="img/galeria/galeria_1.jpeg" data-caption="Buddies in Motion Facility">
                        <img src="img/galeria/galeria_1.jpeg" alt="Buddies in Motion Clinic Photo 1" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 02 -->
                    <div class="gal-photo-item" data-index="1" data-src="img/galeria/galeria_2.jpg" data-caption="Therapy Equipment &amp; Play Area">
                        <img src="img/galeria/galeria_2.jpg" alt="Buddies in Motion Clinic Photo 2" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 03 -->
                    <div class="gal-photo-item" data-index="2" data-src="img/galeria/galeria_3.jpg" data-caption="Pediatric Care Space">
                        <img src="img/galeria/galeria_3.jpg" alt="Buddies in Motion Clinic Photo 3" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 04 -->
                    <div class="gal-photo-item" data-index="3" data-src="img/galeria/galeria_4.jpg" data-caption="Sensory &amp; Movement Therapy">
                        <img src="img/galeria/galeria_4.jpg" alt="Buddies in Motion Clinic Photo 4" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 05 -->
                    <div class="gal-photo-item" data-index="4" data-src="img/galeria/galeria_5.jpg" data-caption="Treatment Rooms &amp; Facilities">
                        <img src="img/galeria/galeria_5.jpg" alt="Buddies in Motion Clinic Photo 5" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 06 -->
                    <div class="gal-photo-item" data-index="5" data-src="img/galeria/galeria_6.jpg" data-caption="Physical Therapy Evaluation Area">
                        <img src="img/galeria/galeria_6.jpg" alt="Buddies in Motion Clinic Photo 6" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 07 -->
                    <div class="gal-photo-item" data-index="6" data-src="img/galeria/galeria_7.jpg" data-caption="Rehabilitation &amp; Movement Zone">
                        <img src="img/galeria/galeria_7.jpg" alt="Buddies in Motion Clinic Photo 7" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 08 -->
                    <div class="gal-photo-item" data-index="7" data-src="img/galeria/galeria_8.jpg" data-caption="Active Play &amp; Therapy Modules">
                        <img src="img/galeria/galeria_8.jpg" alt="Buddies in Motion Clinic Photo 8" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 09 -->
                    <div class="gal-photo-item" data-index="8" data-src="img/galeria/galeria_9.jpg" data-caption="Pediatric Physical Therapy Session">
                        <img src="img/galeria/galeria_9.jpg" alt="Buddies in Motion Clinic Photo 9" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 10 -->
                    <div class="gal-photo-item" data-index="9" data-src="img/galeria/galeria_10.jpg" data-caption="Celebration &amp; Milestones">
                        <img src="img/galeria/galeria_10.jpg" alt="Buddies in Motion Clinic Photo 10" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 11 -->
                    <div class="gal-photo-item" data-index="10" data-src="img/galeria/galeria_11.jpg" data-caption="Therapeutic Gymnastics &amp; Swings">
                        <img src="img/galeria/galeria_11.jpg" alt="Buddies in Motion Clinic Photo 11" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 12 -->
                    <div class="gal-photo-item" data-index="11" data-src="img/galeria/galeria_12.jpg" data-caption="Community &amp; Patient Smiles">
                        <img src="img/galeria/galeria_12.jpg" alt="Buddies in Motion Clinic Photo 12" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 13 -->
                    <div class="gal-photo-item" data-index="12" data-src="img/galeria/galeria_13.jpg" data-caption="Specialized Therapy Gym">
                        <img src="img/galeria/galeria_13.jpg" alt="Buddies in Motion Clinic Photo 13" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 14 -->
                    <div class="gal-photo-item" data-index="13" data-src="img/galeria/galeria_14.jpeg" data-caption="Clinic Overview &amp; Warm Environment">
                        <img src="img/galeria/galeria_14.jpeg" alt="Buddies in Motion Clinic Photo 14" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 15 -->
                    <div class="gal-photo-item" data-index="14" data-src="img/galeria/galeria_15.jpg" data-caption="Motor Skills Activity Center">
                        <img src="img/galeria/galeria_15.jpg" alt="Buddies in Motion Clinic Photo 15" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 16 -->
                    <div class="gal-photo-item" data-index="15" data-src="img/galeria/galeria_16.jpeg" data-caption="Joyful Physical Therapy Experience">
                        <img src="img/galeria/galeria_16.jpeg" alt="Buddies in Motion Clinic Photo 16" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 17 -->
                    <div class="gal-photo-item" data-index="16" data-src="img/galeria/galeria_17.jpeg" data-caption="Welcoming Reception &amp; Staff">
                        <img src="img/galeria/galeria_17.jpeg" alt="Buddies in Motion Clinic Photo 17" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 18 -->
                    <div class="gal-photo-item" data-index="17" data-src="img/galeria/galeria_18.jpeg" data-caption="Specialized Pediatric Equipment">
                        <img src="img/galeria/galeria_18.jpeg" alt="Buddies in Motion Clinic Photo 18" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                    <!-- Photo 19 -->
                    <div class="gal-photo-item" data-index="18" data-src="img/galeria/galeria_19.jpeg" data-caption="Dedicated Physical Therapy Team">
                        <img src="img/galeria/galeria_19.jpeg" alt="Buddies in Motion Clinic Photo 19" class="gal-photo-img" loading="lazy">
                        <div class="gal-photo-overlay">
                            <div class="gal-zoom-icon"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                            <span class="gal-photo-tag" data-i18n-es="Ver Foto" data-i18n-en="View Photo">View Photo</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 4. LIGHTBOX MODAL -->
        <div class="gal-lightbox" id="galLightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
            <div class="gal-lightbox-backdrop" id="lightboxBackdrop"></div>
            
            <button class="gal-lightbox-close" id="lightboxClose" aria-label="Close image modal">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <button class="gal-lightbox-btn gal-lightbox-prev" id="lightboxPrev" aria-label="Previous photo">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="gal-lightbox-btn gal-lightbox-next" id="lightboxNext" aria-label="Next photo">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="gal-lightbox-container">
                <div class="gal-lightbox-img-wrap">
                    <img src="" alt="Enlarged photo" class="gal-lightbox-img" id="lightboxImg">
                </div>
                <div class="gal-lightbox-counter" id="lightboxCounter">Photo 1 of 19</div>
            </div>
        </div>

    </main>

    <!-- JAVASCRIPT: Lightbox Modal -->
    <script>

        // 2. Lightbox Gallery Controller
        (function () {
            var items = document.querySelectorAll('.gal-photo-item');
            var lightbox = document.getElementById('galLightbox');
            var lightboxImg = document.getElementById('lightboxImg');
            var lightboxCounter = document.getElementById('lightboxCounter');
            var closeBtn = document.getElementById('lightboxClose');
            var backdrop = document.getElementById('lightboxBackdrop');
            var prevBtn = document.getElementById('lightboxPrev');
            var nextBtn = document.getElementById('lightboxNext');

            if (!items.length || !lightbox || !lightboxImg) return;

            var imagesList = [];
            items.forEach(function (item, index) {
                imagesList.push({
                    src: item.getAttribute('data-src') || '',
                    caption: item.getAttribute('data-caption') || 'Photo'
                });
            });

            var currentIndex = 0;

            function showImage(index) {
                if (index < 0) index = imagesList.length - 1;
                if (index >= imagesList.length) index = 0;
                currentIndex = index;

                lightboxImg.src = imagesList[currentIndex].src;
                lightboxImg.alt = imagesList[currentIndex].caption;
                if (lightboxCounter) {
                    lightboxCounter.textContent = 'Photo ' + (currentIndex + 1) + ' of ' + imagesList.length;
                }
            }

            function openLightbox(index) {
                showImage(index);
                lightbox.classList.add('is-active');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('is-active');
                document.body.style.overflow = '';
            }

            items.forEach(function (item, idx) {
                item.addEventListener('click', function () {
                    openLightbox(idx);
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
            if (backdrop) backdrop.addEventListener('click', closeLightbox);

            if (prevBtn) {
                prevBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    showImage(currentIndex - 1);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    showImage(currentIndex + 1);
                });
            }

            // Keyboard navigation
            document.addEventListener('keydown', function (e) {
                if (!lightbox.classList.contains('is-active')) return;
                if (e.key === 'Escape') {
                    closeLightbox();
                } else if (e.key === 'ArrowLeft') {
                    showImage(currentIndex - 1);
                } else if (e.key === 'ArrowRight') {
                    showImage(currentIndex + 1);
                }
            });
        })();
    </script>

    <!-- Core Scripts -->
    <script src="global/i18n.js?v=<?= filemtime(__DIR__ . '/global/i18n.js') ?>" defer></script>
    <script src="global/forms.js?v=<?= filemtime(__DIR__ . '/global/forms.js') ?>" defer></script>
    
<?php include_once __DIR__ . '/includes/footer.php'; ?>
