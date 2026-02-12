<?php

namespace App\Controllers;

use App\Models\Person;
use App\Models\Document;
use App\Models\User;

class PersonController
{
    private $personModel;
    private $documentModel;

    public function __construct()
    {
        $this->personModel = new Person();
        $this->documentModel = new Document();
    }

    public function index()
    {
        $search = $_GET['search'] ?? null;
        $page = $_GET['page'] ?? 1;
        $tab = $_GET['tab'] ?? 'active'; // active or deleted
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $filters = [
            'address' => $_GET['address'] ?? null,
            'created_by' => $_GET['created_by'] ?? null,
            'deleted_by' => $_GET['deleted_by'] ?? null
        ];

        if ($tab === 'deleted') {
            $persons = $this->personModel->getDeleted($search, $limit, $offset, $filters);
            $totalCount = $this->personModel->count($search, $filters, true);
        } else {
            $persons = $this->personModel->getAll($search, $limit, $offset, $filters);
            $totalCount = $this->personModel->count($search, $filters, false);
        }
        
        $totalPages = ceil($totalCount / $limit);

        // Get all users for filters
        $userModel = new User();
        $users = $userModel->getAllUsers();

        require __DIR__ . '/../Views/persons/index.php';
    }

    public function view($id)
    {
        $person = $this->personModel->findById($id);
        
        if (!$person) {
            $_SESSION['error'] = 'Person not found.';
            header('Location: /persons');
            exit;
        }

        $documents = $this->documentModel->getByPersonId($id);
        
        require __DIR__ . '/../Views/persons/view.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validate consent
                if (empty($_POST['consent_given'])) {
                    throw new \Exception('Consent must be given to create a person record.');
                }

                // Check for duplicates
                if (!empty($_POST['first_name']) && !empty($_POST['last_name']) && !empty($_POST['birthdate'])) {
                    $duplicates = $this->personModel->checkDuplicate(
                        $_POST['first_name'],
                        $_POST['last_name'],
                        $_POST['birthdate']
                    );
                    
                    if (!empty($duplicates)) {
                        $_SESSION['warning'] = 'A person with the same name and birthdate already exists. Please verify before proceeding.';
                        $_SESSION['duplicates'] = $duplicates;
                    }
                }

                // Handle photo upload
                $photoPath = null;
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../../public/uploads/persons/';
                    $fileName = uniqid('person_') . '_' . basename($_FILES['photo']['name']);
                    $photoPath = 'uploads/persons/' . $fileName;
                    
                    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName)) {
                        throw new \Exception('Failed to upload photo.');
                    }
                }

                $data = [
                    'first_name' => $_POST['first_name'] ?? '',
                    'middle_name' => $_POST['middle_name'] ?? '',
                    'last_name' => $_POST['last_name'] ?? '',
                    'suffix' => $_POST['suffix'] ?? '',
                    'birthdate' => $_POST['birthdate'] ?? null,
                    'gender' => $_POST['gender'] ?? 'Male',
                    'barangay' => $_POST['barangay'] ?? '',
                    'municipality' => $_POST['municipality'] ?? '',
                    'province' => $_POST['province'] ?? '',
                    'contact_number' => $_POST['contact_number'] ?? '',
                    'valid_id_type' => $_POST['valid_id_type'] ?? '',
                    'valid_id_number' => $_POST['valid_id_number'] ?? '',
                    'email' => $_POST['email'] ?? null,
                    'photo_path' => $photoPath,
                    'consent_given' => 1
                ];

                $personId = $this->personModel->create($data);
                $_SESSION['success'] = 'Person created successfully.';
                header('Location: /persons/' . $personId);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        require __DIR__ . '/../Views/persons/create.php';
    }

    public function edit($id)
    {
        $person = $this->personModel->findById($id);
        
        if (!$person) {
            $_SESSION['error'] = 'Person not found.';
            header('Location: /persons');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Handle photo upload
                $photoPath = $person['photo_path']; // Keep existing photo by default
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../../public/uploads/persons/';
                    $fileName = uniqid('person_') . '_' . basename($_FILES['photo']['name']);
                    $photoPath = 'uploads/persons/' . $fileName;
                    
                    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName)) {
                        throw new \Exception('Failed to upload photo.');
                    }
                    
                    // Delete old photo if exists
                    if ($person['photo_path'] && file_exists(__DIR__ . '/../../public/' . $person['photo_path'])) {
                        unlink(__DIR__ . '/../../public/' . $person['photo_path']);
                    }
                }

                $data = [
                    'first_name' => $_POST['first_name'] ?? '',
                    'middle_name' => $_POST['middle_name'] ?? '',
                    'last_name' => $_POST['last_name'] ?? '',
                    'suffix' => $_POST['suffix'] ?? '',
                    'birthdate' => $_POST['birthdate'] ?? null,
                    'gender' => $_POST['gender'] ?? 'Male',
                    'barangay' => $_POST['barangay'] ?? '',
                    'municipality' => $_POST['municipality'] ?? '',
                    'province' => $_POST['province'] ?? '',
                    'contact_number' => $_POST['contact_number'] ?? '',
                    'valid_id_type' => $_POST['valid_id_type'] ?? '',
                    'valid_id_number' => $_POST['valid_id_number'] ?? '',
                    'email' => $_POST['email'] ?? null,
                    'photo_path' => $photoPath
                ];

                $this->personModel->update($id, $data);
                $_SESSION['success'] = 'Person updated successfully.';
                header('Location: /persons/' . $id);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        require __DIR__ . '/../Views/persons/edit.php';
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Verify passcode
                $passcode = $_POST['passcode'] ?? '';
                $userModel = new User();
                $currentUser = $userModel->findById($_SESSION['user_id']);
                
                if (!$userModel->verifyPassword($passcode, $currentUser['password_hash'])) {
                    throw new \Exception('Invalid passcode. Person deletion cancelled.');
                }
                
                // Get deleted by name
                $deletedBy = $currentUser['first_name'] . ' ' . $currentUser['last_name'];
                
                $this->personModel->delete($id, $deletedBy);
                $_SESSION['success'] = 'Person has been deleted successfully.';
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        header('Location: /persons');
        exit;
    }

    public function restore($id)
    {
        try {
            $this->personModel->restore($id);
            $_SESSION['success'] = 'Person has been restored successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /persons?tab=deleted');
        exit;
    }

    public function checkDuplicate()
    {
        $firstName = $_GET['first_name'] ?? '';
        $lastName = $_GET['last_name'] ?? '';
        $birthdate = $_GET['birthdate'] ?? '';
        $excludeId = $_GET['exclude_id'] ?? null;

        $duplicates = $this->personModel->checkDuplicate($firstName, $lastName, $birthdate, $excludeId);
        
        header('Content-Type: application/json');
        echo json_encode(['duplicates' => $duplicates]);
        exit;
    }

    public function apiSearch()
    {
        $search = $_GET['q'] ?? '';
        // Only return non-deleted persons for selection
        $persons = $this->personModel->getAll($search, 10, 0, []);
        
        header('Content-Type: application/json');
        echo json_encode($persons);
        exit;
    }
}

