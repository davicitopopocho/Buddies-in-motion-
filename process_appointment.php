<?php
/**
 * BUDDIES IN MOTION - REDIRECCIÓN Y DESPACHADOR DE AGENDAMIENTO VÍA SENDMAIL
 * Archivo: process_appointment.php
 * 
 * Despacha de forma transparente las solicitudes de agendamiento y contacto 
 * al motor principal de Gmail SMTP ubicado en sendmail/sendmail.php.
 */

require_once __DIR__ . '/sendmail/sendmail.php';
