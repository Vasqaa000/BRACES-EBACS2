<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Core\Database;
use App\Core\Encryption;

class EmailService
{
    private $mailer;
    private $enabled;
    private $settings;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->enabled = false;
        $this->loadSettings();
        
        if (!empty($this->settings['smtp_host'])) {
            $this->configure();
        }
    }

    private function loadSettings()
    {
        $db = Database::getInstance();
        $sql = "SELECT `key`, `value` FROM settings WHERE `key` IN ('smtp_host', 'smtp_port', 'smtp_username', 'smtp_password_enc', 'smtp_from_email', 'smtp_from_name')";
        $results = $db->fetchAll($sql);
        
        $this->settings = [];
        foreach ($results as $row) {
            $this->settings[$row['key']] = $row['value'];
        }
    }

    private function configure()
    {
        try {
            $this->mailer->isSMTP();
            $this->mailer->Host = $this->settings['smtp_host'];
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $this->settings['smtp_username'];
            
            // Decrypt password
            $encryptedPassword = $this->settings['smtp_password_enc'] ?? '';
            $this->mailer->Password = !empty($encryptedPassword) 
                ? Encryption::decrypt($encryptedPassword) 
                : '';
            
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = $this->settings['smtp_port'] ?? 587;
            $this->mailer->CharSet = 'UTF-8';
            
            // Fix SSL certificate verification issues
            $this->mailer->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            
            // Enable verbose debug output for troubleshooting (comment out in production)
            // $this->mailer->SMTPDebug = 2;
            // $this->mailer->Debugoutput = function($str, $level) {
            //     error_log("SMTP Debug level $level; message: $str");
            // };

            $this->enabled = true;
        } catch (Exception $e) {
            error_log("Email configuration error: " . $e->getMessage());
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
     * @param string $fromEmail From email address (optional)
     * @param string $fromName From name (optional)
     * @return bool Success status
     */
    public function send($to, $subject, $body, $fromEmail = null, $fromName = null)
    {
        if (!$this->enabled) {
            error_log("Email service not configured. Email not sent to: $to");
            return false;
        }

        try {
            // Clear any previous addresses
            $this->mailer->clearAddresses();
            $this->mailer->clearReplyTos();
            
            $this->mailer->setFrom(
                $fromEmail ?: ($this->settings['smtp_from_email'] ?? $this->settings['smtp_username']),
                $fromName ?: ($this->settings['smtp_from_name'] ?? 'BRACES - Barangay Records, Actions, & Civil E-Services System')
            );
            
            $this->mailer->addAddress($to);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();
            error_log("Email sent successfully to: $to");
            return true;
        } catch (Exception $e) {
            error_log("Email send error to $to: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    /**
     * Send OTP email
     * 
     * @param string $to Recipient email
     * @param string $otp OTP code
     * @param string $userName User's name
     * @return bool Success status
     */
    public function sendOTP($to, $otp, $userName)
    {
        $subject = "BRACES Password Reset OTP";
        
        $body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <h2 style='color: #333;'>Password Reset Request</h2>
                <p>Hello <strong>$userName</strong>,</p>
                <p>You have requested to reset your password. Please use the following One-Time Password (OTP) to proceed:</p>
                <div style='background-color: #f5f5f5; padding: 20px; text-align: center; margin: 20px 0;'>
                    <h1 style='color: #667eea; font-size: 36px; letter-spacing: 5px; margin: 0;'>$otp</h1>
                </div>
                <p><strong>Important:</strong></p>
                <ul>
                    <li>This OTP is valid for 15 minutes</li>
                    <li>Do not share this code with anyone</li>
                    <li>If you didn't request this, please ignore this email</li>
                </ul>
                <hr style='border: none; border-top: 1px solid #ddd; margin: 30px 0;'>
                <p style='color: #666; font-size: 12px;'>This is an automated email from BRACES (Barangay Records, Actions, & Civil E-Services System).</p>
            </div>
        ";

        return $this->send($to, $subject, $body);
    }

    /**
     * Send appointment notification to staff
     * 
     * @param string $to Recipient email (staff member)
     * @param array $appointment Appointment data
     * @param string|null $googleEventId Google Calendar event ID (optional)
     * @return bool Success status
     */
    public function sendAppointmentNotification($to, $appointment, $googleEventId = null)
    {
        $subject = "Appointment Assignment: " . $appointment['title'];
        
        $startDateTime = date('F d, Y g:i A', strtotime($appointment['start_datetime']));
        $endDateTime = date('F d, Y g:i A', strtotime($appointment['end_datetime']));
        
        // Build persons list
        $personsList = '';
        if (!empty($appointment['persons'])) {
            $personNames = array_map(function($p) {
                return $p['first_name'] . ' ' . $p['last_name'];
            }, $appointment['persons']);
            $personsList = '<p><strong>Persons:</strong> ' . implode(', ', $personNames) . '</p>';
        }
        
        // Google Calendar link
        $calendarLink = '';
        if ($googleEventId) {
            $calendarLink = "
                <div style='margin: 20px 0;'>
                    <a href='https://calendar.google.com/calendar/event?eid={$googleEventId}' 
                       style='background-color: #4285f4; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;'>
                        View in Google Calendar
                    </a>
                </div>
            ";
        }
        
        $body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <h2 style='color: #333;'>You've Been Assigned to an Appointment</h2>
                
                <div style='background-color: #f5f5f5; padding: 20px; border-left: 4px solid #4285f4; margin: 20px 0;'>
                    <h3 style='margin: 0 0 10px 0; color: #4285f4;'>{$appointment['title']}</h3>
                    <p style='margin: 5px 0;'><strong>Start:</strong> {$startDateTime}</p>
                    <p style='margin: 5px 0;'><strong>End:</strong> {$endDateTime}</p>
                    " . (!empty($appointment['location']) ? "<p style='margin: 5px 0;'><strong>Location:</strong> {$appointment['location']}</p>" : "") . "
                </div>
                
                " . (!empty($appointment['description']) ? "<p><strong>Description:</strong><br>{$appointment['description']}</p>" : "") . "
                
                {$personsList}
                
                {$calendarLink}
                
                <hr style='border: none; border-top: 1px solid #ddd; margin: 30px 0;'>
                <p style='color: #666; font-size: 12px;'>
                    This appointment has been added to your Google Calendar and you will receive reminders.
                    <br>If you have any questions, please contact the barangay office.
                </p>
                <p style='color: #666; font-size: 12px;'>This is an automated email from BRACES (Barangay Records, Actions, & Civil E-Services System).</p>
            </div>
        ";

        return $this->send($to, $subject, $body);
    }
}
