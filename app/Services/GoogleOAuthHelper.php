<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Encryption;
use App\Core\AuditLog;
use Google_Client;

/**
 * Google OAuth Helper for easy token generation
 */
class GoogleOAuthHelper
{
    private $client;
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Initialize Google Client with credentials
     */
    public function initializeClient($clientId, $clientSecret, $redirectUri = null)
    {
        $this->client = new Google_Client();
        $this->client->setClientId($clientId);
        $this->client->setClientSecret($clientSecret);
        
        if ($redirectUri) {
            $this->client->setRedirectUri($redirectUri);
        } else {
            // Default to current domain
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $this->client->setRedirectUri($protocol . '://' . $host . '/settings/google-oauth-callback');
        }
        
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
        $this->client->addScope(\Google_Service_Calendar::CALENDAR);
        
        // Configure HTTP client SSL verification
        $caPath = ini_get('curl.cainfo');
        $host = $_SERVER['HTTP_HOST'] ?? '';

        // For localhost / development, always disable verification to avoid cURL 60
        if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
            $verify = false;
        } else {
            // For non-local hosts, use CA bundle if available (more secure)
            $verify = true;
            if ($caPath && file_exists($caPath)) {
                $verify = $caPath;
            }
        }
        
        $httpClient = new \GuzzleHttp\Client([
            'verify' => $verify,
        ]);
        $this->client->setHttpClient($httpClient);
        
        return $this->client;
    }

    /**
     * Generate OAuth URL with state token for CSRF protection
     */
    public function getAuthorizationUrl($userId)
    {
        if (!$this->client) {
            throw new \Exception('Client not initialized. Call initializeClient() first.');
        }

        // Generate secure state token
        $stateToken = bin2hex(random_bytes(32));
        
        // Store state in database
        $sql = "INSERT INTO oauth_states (state_token, user_id, expires_at) 
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))";
        $this->db->query($sql, [$stateToken, $userId]);
        
        // Set state in client
        $this->client->setState($stateToken);
        
        // Log OAuth initiation
        AuditLog::log('Google OAuth Started', 'google', 'OAuth flow initiated', 'info', $userId);
        
        return $this->client->createAuthUrl();
    }

    /**
     * Validate state token
     */
    public function validateState($stateToken, $userId)
    {
        $sql = "SELECT * FROM oauth_states 
                WHERE state_token = ? AND user_id = ? AND used = FALSE AND expires_at > NOW()";
        $state = $this->db->fetchOne($sql, [$stateToken, $userId]);
        
        if (!$state) {
            AuditLog::logSecurityEvent('Invalid OAuth State', 'Invalid or expired state token', 'warning');
            return false;
        }
        
        // Mark as used
        $this->db->query("UPDATE oauth_states SET used = TRUE WHERE id = ?", [$state['id']]);
        
        return true;
    }

    /**
     * Exchange authorization code for tokens
     */
    public function exchangeCodeForTokens($code)
    {
        if (!$this->client) {
            throw new \Exception('Client not initialized. Call initializeClient() first.');
        }

        $token = $this->client->fetchAccessTokenWithAuthCode($code);
        
        if (isset($token['error'])) {
            throw new \Exception('Token exchange failed: ' . $token['error']);
        }
        
        return $token;
    }

    /**
     * Test connection with refresh token
     */
    public function testConnection($clientId, $clientSecret, $refreshToken)
    {
        try {
            $startTime = microtime(true);
            
            $client = new Google_Client();
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
            $client->setAccessType('offline');
            
            // Configure HTTP client SSL verification (same logic as initializeClient)
            $caPath = ini_get('curl.cainfo');
            $host = $_SERVER['HTTP_HOST'] ?? '';

            if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
                $verify = false;
            } else {
                $verify = true;
                if ($caPath && file_exists($caPath)) {
                    $verify = $caPath;
                }
            }
            $httpClient = new \GuzzleHttp\Client([
                'verify' => $verify,
            ]);
            $client->setHttpClient($httpClient);
            
            // Try to refresh token
            $client->refreshToken($refreshToken);
            $accessToken = $client->getAccessToken();
            
            if (!$accessToken) {
                return [
                    'success' => false,
                    'message' => 'Failed to refresh access token',
                    'response_time' => round((microtime(true) - $startTime) * 1000)
                ];
            }
            
            // Try to access Calendar API
            $service = new \Google_Service_Calendar($client);
            $calendarList = $service->calendarList->listCalendarList(['maxResults' => 1]);
            
            $responseTime = round((microtime(true) - $startTime) * 1000);
            
            return [
                'success' => true,
                'message' => 'Google Calendar connection successful',
                'response_time' => $responseTime,
                'calendars_found' => count($calendarList->getItems())
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'response_time' => round((microtime(true) - $startTime) * 1000)
            ];
        }
    }

    /**
     * Clean expired OAuth states (maintenance)
     */
    public function cleanExpiredStates()
    {
        $sql = "DELETE FROM oauth_states WHERE expires_at < NOW()";
        return $this->db->query($sql);
    }

    /**
     * Encrypt and format token for storage
     */
    public function encryptRefreshToken($refreshToken)
    {
        return Encryption::encrypt($refreshToken);
    }

    /**
     * Get calendar list for verification
     */
    public function getCalendarList($clientId, $clientSecret, $refreshToken)
    {
        try {
            $client = new Google_Client();
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
            
            // Configure HTTP client SSL verification (same logic as initializeClient)
            $caPath = ini_get('curl.cainfo');
            $verify = false;
            if ($caPath && file_exists($caPath)) {
                $verify = $caPath;
            }
            $host = $_SERVER['HTTP_HOST'] ?? '';
            if (!$verify && (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false)) {
                $verify = false;
            }
            $httpClient = new \GuzzleHttp\Client([
                'verify' => $verify,
            ]);
            $client->setHttpClient($httpClient);
            
            $client->refreshToken($refreshToken);
            
            $service = new \Google_Service_Calendar($client);
            $calendarList = $service->calendarList->listCalendarList();
            
            $calendars = [];
            foreach ($calendarList->getItems() as $calendar) {
                $calendars[] = [
                    'id' => $calendar->getId(),
                    'summary' => $calendar->getSummary(),
                    'primary' => $calendar->getPrimary(),
                    'access_role' => $calendar->getAccessRole()
                ];
            }
            
            return $calendars;
            
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch calendars: ' . $e->getMessage());
        }
    }
}
