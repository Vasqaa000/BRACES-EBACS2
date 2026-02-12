<?php

namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;
use Google_Service_Calendar_EventDateTime;
use App\Core\Encryption;
use App\Core\Database;

class GoogleCalendarService
{
    private $client;
    private $service;
    private $enabled;

    public function __construct()
    {
        $this->enabled = false;

        try {
            $db = Database::getInstance();
            $results = $db->fetchAll("SELECT `key`, `value` FROM settings WHERE `key` IN ('google_client_id','google_client_secret_enc','google_refresh_token_enc')");
            $settings = [];
            foreach ($results as $row) {
                $settings[$row['key']] = $row['value'];
            }

            $clientId = $settings['google_client_id'] ?? null;
            $clientSecretEnc = $settings['google_client_secret_enc'] ?? null;
            $refreshTokenEnc = $settings['google_refresh_token_enc'] ?? null;

            if (!empty($clientId) && !empty($clientSecretEnc) && !empty($refreshTokenEnc)) {
                $clientSecret = Encryption::decrypt($clientSecretEnc);
                $this->configure($clientId, $clientSecret, $refreshTokenEnc);
                return;
            }
        } catch (\Exception $e) {
        }

        $clientId = getenv('GOOGLE_CLIENT_ID');
        $clientSecret = getenv('GOOGLE_CLIENT_SECRET');
        $refreshToken = getenv('GOOGLE_REFRESH_TOKEN_ENC');

        if (!empty($clientId) && !empty($clientSecret) && !empty($refreshToken)) {
            $this->configure($clientId, $clientSecret, $refreshToken);
        }
    }

    private function configure($clientId, $clientSecret, $encryptedRefreshToken)
    {
        try {
            $this->client = new Google_Client();
            $this->client->setClientId($clientId);
            $this->client->setClientSecret($clientSecret);
            $this->client->setAccessType('offline');
            $this->client->addScope(Google_Service_Calendar::CALENDAR);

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
            $this->client->setHttpClient($httpClient);

            $refreshToken = Encryption::decrypt($encryptedRefreshToken);
            $this->client->refreshToken($refreshToken);

            $this->service = new Google_Service_Calendar($this->client);
            $this->enabled = true;
        } catch (\Exception $e) {
            error_log("Google Calendar configuration error: " . $e->getMessage());
        }
    }

    public function isEnabled()
    {
        return $this->enabled;
    }

    /**
     * Create a calendar event
     * 
     * @param array $appointment Appointment data
     * @return string|null Google Event ID or null on failure
     */
    public function createEvent($appointment)
    {
        if (!$this->enabled) {
            return null;
        }

        try {
            // Build description with persons info
            $description = $appointment['description'] ?? '';
            if (!empty($appointment['persons'])) {
                $personNames = array_map(function($p) {
                    return $p['first_name'] . ' ' . $p['last_name'];
                }, $appointment['persons']);
                $description .= "\n\nPersons: " . implode(', ', $personNames);
            }

            // Ensure we interpret stored datetimes explicitly as Asia/Manila to avoid
            // server default timezone offsets when building ISO8601 strings.
            $tz = new \DateTimeZone('Asia/Manila');
            $startDt = new \DateTime($appointment['start_datetime'], $tz);
            $endDt = new \DateTime($appointment['end_datetime'], $tz);

            $eventData = [
                'summary' => $appointment['title'],
                'description' => $description,
                'location' => $appointment['location'] ?? '',
                'start' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $startDt->format(DATE_RFC3339),
                    'timeZone' => 'Asia/Manila',
                ]),
                'end' => new Google_Service_Calendar_EventDateTime([
                    'dateTime' => $endDt->format(DATE_RFC3339),
                    'timeZone' => 'Asia/Manila',
                ]),
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60],
                        ['method' => 'popup', 'minutes' => 30],
                    ],
                ],
            ];

            // Add attendees (staff members and persons with emails)
            $attendees = [];
            
            // Add staff members
            if (!empty($appointment['staff'])) {
                foreach ($appointment['staff'] as $user) {
                    if (!empty($user['email'])) {
                        $attendees[] = [
                            'email' => $user['email'],
                            'displayName' => ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''),
                            'responseStatus' => 'needsAction'
                        ];
                    }
                }
            }
            
            // Add persons with emails (for contact purposes)
            if (!empty($appointment['persons'])) {
                foreach ($appointment['persons'] as $person) {
                    if (!empty($person['email'])) {
                        $attendees[] = [
                            'email' => $person['email'],
                            'displayName' => ($person['first_name'] ?? '') . ' ' . ($person['last_name'] ?? ''),
                            'responseStatus' => 'accepted',
                            'optional' => true
                        ];
                    }
                }
            }
            
            if (!empty($attendees)) {
                $eventData['attendees'] = $attendees;
                $eventData['guestsCanModify'] = false;
                $eventData['guestsCanInviteOthers'] = false;
                $eventData['guestsCanSeeOtherGuests'] = true;
            }

            $event = new Google_Service_Calendar_Event($eventData);

            $calendarId = 'primary';
            $createdEvent = $this->service->events->insert($calendarId, $event, [
                'sendUpdates' => 'all' // Send email invitations to attendees
            ]);
            
            return $createdEvent->getId();
        } catch (\Exception $e) {
            error_log("Google Calendar create event error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update a calendar event
     * 
     * @param string $eventId Google Event ID
     * @param array $appointment Updated appointment data
     * @return bool Success status
     */
    public function updateEvent($eventId, $appointment)
    {
        if (!$this->enabled || empty($eventId)) {
            return false;
        }

        try {
            $calendarId = 'primary';
            $event = $this->service->events->get($calendarId, $eventId);

            // Build description with persons info
            $description = $appointment['description'] ?? '';
            if (!empty($appointment['persons'])) {
                $personNames = array_map(function($p) {
                    return $p['first_name'] . ' ' . $p['last_name'];
                }, $appointment['persons']);
                $description .= "\n\nPersons: " . implode(', ', $personNames);
            }

            $event->setSummary($appointment['title']);
            $event->setDescription($description);
            $event->setLocation($appointment['location'] ?? '');

            // Use explicit Asia/Manila timezone when updating as well
            $tz = new \DateTimeZone('Asia/Manila');
            $startDt = new \DateTime($appointment['start_datetime'], $tz);
            $endDt = new \DateTime($appointment['end_datetime'], $tz);

            $start = new Google_Service_Calendar_EventDateTime([
                'dateTime' => $startDt->format(DATE_RFC3339),
                'timeZone' => 'Asia/Manila',
            ]);
            $event->setStart($start);

            $end = new Google_Service_Calendar_EventDateTime([
                'dateTime' => $endDt->format(DATE_RFC3339),
                'timeZone' => 'Asia/Manila',
            ]);
            $event->setEnd($end);

            // Update attendees (staff members and persons with emails)
            $attendees = [];
            
            // Add staff members
            if (!empty($appointment['staff'])) {
                foreach ($appointment['staff'] as $user) {
                    if (!empty($user['email'])) {
                        $attendees[] = [
                            'email' => $user['email'],
                            'displayName' => ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''),
                            'responseStatus' => 'needsAction'
                        ];
                    }
                }
            }
            
            // Add persons with emails (for contact purposes)
            if (!empty($appointment['persons'])) {
                foreach ($appointment['persons'] as $person) {
                    if (!empty($person['email'])) {
                        $attendees[] = [
                            'email' => $person['email'],
                            'displayName' => ($person['first_name'] ?? '') . ' ' . ($person['last_name'] ?? ''),
                            'responseStatus' => 'accepted',
                            'optional' => true
                        ];
                    }
                }
            }
            
            if (!empty($attendees)) {
                $event->setAttendees($attendees);
            }

            $this->service->events->update($calendarId, $eventId, $event, [
                'sendUpdates' => 'all' // Send updates to attendees
            ]);
            return true;
        } catch (\Exception $e) {
            error_log("Google Calendar update event error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a calendar event
     * 
     * @param string $eventId Google Event ID
     * @return bool Success status
     */
    public function deleteEvent($eventId)
    {
        if (!$this->enabled || empty($eventId)) {
            return false;
        }

        try {
            $calendarId = 'primary';
            $this->service->events->delete($calendarId, $eventId);
            return true;
        } catch (\Exception $e) {
            error_log("Google Calendar delete event error: " . $e->getMessage());
            return false;
        }
    }
}

