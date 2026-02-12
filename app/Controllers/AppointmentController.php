<?php

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Person;
use App\Services\GoogleCalendarService;
use App\Services\EmailService;

class AppointmentController
{
    private $appointmentModel;
    private $personModel;
    private $googleCalendar;
    private $emailService;

    public function __construct()
    {
        $this->appointmentModel = new Appointment();
        $this->personModel = new Person();
        $this->googleCalendar = new GoogleCalendarService();
        $this->emailService = new EmailService();
    }

    public function index()
    {
        // Calendar is now the main appointments page
        require __DIR__ . '/../Views/appointments/calendar.php';
    }

    public function calendar()
    {
        // Redirect to main appointments page
        header('Location: /appointments');
        exit;
    }

    public function apiList()
    {
        $fromDate = $_GET['start'] ?? null;
        $toDate = $_GET['end'] ?? null;

        $filters = [
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        $appointments = $this->appointmentModel->getAll($filters);

        // Format for FullCalendar
        $events = [];
        foreach ($appointments as $appt) {
            $events[] = [
                'id' => $appt['appt_id'],
                'title' => $appt['title'],
                'start' => $appt['start_datetime'],
                'end' => $appt['end_datetime'],
                'description' => $appt['description'] ?? '',
                'location' => $appt['location'] ?? ''
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($events);
        exit;
    }

    public function view($id)
    {
        $appointment = $this->appointmentModel->findById($id);
        
        if (!$appointment) {
            $_SESSION['error'] = 'Appointment not found.';
            header('Location: /appointments');
            exit;
        }

        // Get related persons and staff
        $appointment['persons'] = $this->appointmentModel->getPersons($id);
        $appointment['staff'] = $this->appointmentModel->getStaff($id);

        require __DIR__ . '/../Views/appointments/view.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'person_id' => $_POST['person_id'] ?? null, // Keep for backward compatibility
                    'title' => $_POST['title'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'assigned_staff' => $_POST['assigned_staff'] ?? '',
                    'start_datetime' => $_POST['start_datetime'] ?? '',
                    'end_datetime' => $_POST['end_datetime'] ?? '',
                    'location' => $_POST['location'] ?? ''
                ];

                if (empty($data['title']) || empty($data['start_datetime']) || empty($data['end_datetime'])) {
                    throw new \Exception('Title, start date/time, and end date/time are required.');
                }

                $apptId = $this->appointmentModel->create($data);

                // Add multiple persons if selected
                if (!empty($_POST['person_ids']) && is_array($_POST['person_ids'])) {
                    $this->appointmentModel->addPersons($apptId, $_POST['person_ids']);
                }

                // Add multiple staff if selected
                $staffIds = [];
                if (!empty($_POST['staff_ids']) && is_array($_POST['staff_ids'])) {
                    $staffIds = $_POST['staff_ids'];
                    $this->appointmentModel->addStaff($apptId, $staffIds);
                }

                // Check if user wants to sync with Google Calendar
                $syncGoogleCalendar = isset($_POST['sync_google_calendar']) && $_POST['sync_google_calendar'] == '1';
                
                // Sync to Google Calendar if enabled and user checked the box
                $eventId = null;
                if ($syncGoogleCalendar && $this->googleCalendar->isEnabled()) {
                    $appointment = $this->appointmentModel->findById($apptId);
                    $appointment['persons'] = $this->appointmentModel->getPersons($apptId);
                    $appointment['staff'] = $this->appointmentModel->getStaff($apptId);
                    
                    $eventId = $this->googleCalendar->createEvent($appointment);
                    if ($eventId) {
                        $this->appointmentModel->updateGoogleEventId($apptId, $eventId);
                    }
                }

                // Send email notifications to assigned staff if Google Calendar sync is enabled
                if ($syncGoogleCalendar && !empty($staffIds)) {
                    $appointment = $this->appointmentModel->findById($apptId);
                    $staff = $this->appointmentModel->getStaff($apptId);
                    
                    foreach ($staff as $user) {
                        if (!empty($user['email'])) {
                            $this->emailService->sendAppointmentNotification(
                                $user['email'],
                                $appointment,
                                $eventId
                            );
                            $this->appointmentModel->markStaffEmailSent($apptId, $user['id']);
                        }
                    }
                }

                $_SESSION['success'] = 'Appointment created successfully.';
                
                // Return JSON for AJAX requests
                if (!empty($_POST['ajax'])) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'id' => $apptId]);
                    exit;
                }

                header('Location: /appointments/' . $apptId);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                
                if (!empty($_POST['ajax'])) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
                    exit;
                }
            }
        }

        // Get persons and users for selection
        $persons = $this->personModel->getAll(null, 1000, 0, []);
        $userModel = new \App\Models\User();
        $users = $userModel->getAllUsers();
        
        require __DIR__ . '/../Views/appointments/create.php';
    }

    public function edit($id)
    {
        $appointment = $this->appointmentModel->findById($id);
        
        if (!$appointment) {
            $_SESSION['error'] = 'Appointment not found.';
            header('Location: /appointments');
            exit;
        }

        // Get existing persons and staff
        $appointment['persons'] = $this->appointmentModel->getPersons($id);
        $appointment['staff'] = $this->appointmentModel->getStaff($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'person_id' => $_POST['person_id'] ?? null,
                    'title' => $_POST['title'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'assigned_staff' => $_POST['assigned_staff'] ?? '',
                    'start_datetime' => $_POST['start_datetime'] ?? '',
                    'end_datetime' => $_POST['end_datetime'] ?? '',
                    'location' => $_POST['location'] ?? ''
                ];

                $this->appointmentModel->update($id, $data);

                // Update multiple persons if selected
                if (!empty($_POST['person_ids']) && is_array($_POST['person_ids'])) {
                    $this->appointmentModel->addPersons($id, $_POST['person_ids']);
                }

                // Update multiple staff if selected
                $oldStaffIds = array_column($appointment['staff'], 'id');
                $newStaffIds = [];
                if (!empty($_POST['staff_ids']) && is_array($_POST['staff_ids'])) {
                    $newStaffIds = $_POST['staff_ids'];
                    $this->appointmentModel->addStaff($id, $newStaffIds);
                }

                // Update Google Calendar if enabled
                if ($this->googleCalendar->isEnabled() && !empty($appointment['google_event_id'])) {
                    $updatedAppointment = $this->appointmentModel->findById($id);
                    $updatedAppointment['persons'] = $this->appointmentModel->getPersons($id);
                    $updatedAppointment['staff'] = $this->appointmentModel->getStaff($id);
                    $this->googleCalendar->updateEvent($appointment['google_event_id'], $updatedAppointment);
                }

                // Send email to newly added staff
                $addedStaffIds = array_diff($newStaffIds, $oldStaffIds);
                if (!empty($addedStaffIds)) {
                    $appointment = $this->appointmentModel->findById($id);
                    $allStaff = $this->appointmentModel->getStaff($id);
                    
                    foreach ($allStaff as $user) {
                        if (in_array($user['id'], $addedStaffIds) && !empty($user['email'])) {
                            $this->emailService->sendAppointmentNotification(
                                $user['email'],
                                $appointment,
                                $appointment['google_event_id'] ?? null
                            );
                            $this->appointmentModel->markStaffEmailSent($id, $user['id']);
                        }
                    }
                }

                $_SESSION['success'] = 'Appointment updated successfully.';
                header('Location: /appointments/' . $id);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        $persons = $this->personModel->getAll(null, 1000, 0, []);
        $userModel = new \App\Models\User();
        $users = $userModel->getAllUsers();
        
        require __DIR__ . '/../Views/appointments/edit.php';
    }

    public function delete($id)
    {
        try {
            $appointment = $this->appointmentModel->findById($id);
            
            // Delete from Google Calendar if synced
            if ($this->googleCalendar->isEnabled() && !empty($appointment['google_event_id'])) {
                $this->googleCalendar->deleteEvent($appointment['google_event_id']);
            }

            $this->appointmentModel->delete($id);
            $_SESSION['success'] = 'Appointment deleted successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /appointments');
        exit;
    }

    public function syncCalendar($id)
    {
        try {
            $appointment = $this->appointmentModel->findById($id);
            
            if (!$appointment) {
                $_SESSION['error'] = 'Appointment not found.';
                header('Location: /appointments');
                exit;
            }

            // Check if already synced
            if (!empty($appointment['google_event_id'])) {
                $_SESSION['warning'] = 'This appointment is already synced with Google Calendar.';
                header('Location: /appointments/' . $id);
                exit;
            }

            // Check if Google Calendar is enabled
            if (!$this->googleCalendar->isEnabled()) {
                $_SESSION['error'] = 'Google Calendar integration is not configured. Please contact the administrator.';
                header('Location: /appointments/' . $id);
                exit;
            }

            // Get related data
            $appointment['persons'] = $this->appointmentModel->getPersons($id);
            $appointment['staff'] = $this->appointmentModel->getStaff($id);

            // Sync to Google Calendar
            $eventId = $this->googleCalendar->createEvent($appointment);
            
            if ($eventId) {
                $this->appointmentModel->updateGoogleEventId($id, $eventId);

                // Send email notifications to staff
                $staff = $appointment['staff'];
                if (!empty($staff)) {
                    foreach ($staff as $user) {
                        if (!empty($user['email'])) {
                            $this->emailService->sendAppointmentNotification(
                                $user['email'],
                                $appointment,
                                $eventId
                            );
                            $this->appointmentModel->markStaffEmailSent($id, $user['id']);
                        }
                    }
                }

                $_SESSION['success'] = 'Appointment successfully synced to Google Calendar! Email invitations have been sent to all staff and persons.';
            } else {
                $_SESSION['error'] = 'Failed to sync with Google Calendar. Please try again or contact the administrator.';
            }

        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error syncing to Google Calendar: ' . $e->getMessage();
        }

        header('Location: /appointments/' . $id);
        exit;
    }
}

