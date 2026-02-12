<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Core\Encryption;

class MailService
{
    private $mailer;
    private $enabled;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->enabled = false;

        // Check if SMTP is configured
        $smtpHost = getenv('SMTP_HOST');
        if (!empty($smtpHost)) {
            $this->configure();
        }
    }

    private function configure()
    {
        try {
            $this->mailer->isSMTP();
            $this->mailer->Host = getenv('SMTP_HOST');
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = getenv('SMTP_USERNAME');
            
            // Decrypt password
            $encryptedPassword = getenv('SMTP_PASSWORD_ENC');
            $this->mailer->Password = !empty($encryptedPassword) 
                ? Encryption::decrypt($encryptedPassword) 
                : '';
            
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = getenv('SMTP_PORT') ?: 587;
            $this->mailer->CharSet = 'UTF-8';

            $this->enabled = true;
        } catch (Exception $e) {
            error_log("Mail configuration error: " . $e->getMessage());
        }
    }

    public function isEnabled()
    {
        return $this->enabled;
    }

    /**
     * Send email
     * 
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param string $fromEmail From email address
     * @param string $fromName From name
     * @return bool Success status
     */
    public function send($to, $subject, $body, $fromEmail = null, $fromName = null)
    {
        if (!$this->enabled) {
            error_log("Mail service not configured. Email not sent.");
            return false;
        }

        try {
            $this->mailer->setFrom(
                $fromEmail ?: getenv('SMTP_USERNAME'),
                $fromName ?: getenv('APP_NAME') ?: 'Barangay Documents'
            );
            $this->mailer->addAddress($to);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail send error: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    /**
     * Send appointment reminder
     * 
     * @param array $appointment Appointment data
     * @param string $recipientEmail Recipient email
     * @return bool Success status
     */
    public function sendAppointmentReminder($appointment, $recipientEmail)
    {
        $subject = "Appointment Reminder: " . $appointment['title'];
        
        $body = "
            <h2>Appointment Reminder</h2>
            <p><strong>Title:</strong> {$appointment['title']}</p>
            <p><strong>Date & Time:</strong> {$appointment['start_datetime']}</p>
            <p><strong>Location:</strong> " . ($appointment['location'] ?? 'N/A') . "</p>
            <p><strong>Description:</strong> " . ($appointment['description'] ?? 'N/A') . "</p>
            <hr>
            <p>Please be on time for your appointment.</p>
        ";

        return $this->send($recipientEmail, $subject, $body);
    }
}

