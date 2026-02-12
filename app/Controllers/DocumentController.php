<?php

namespace App\Controllers;

use App\Models\Document;
use App\Models\Person;
use App\Models\Template;
use App\Services\PdfService;

class DocumentController
{
    private $documentModel;
    private $personModel;
    private $templateModel;
    private $pdfService;

    public function __construct()
    {
        $this->documentModel = new Document();
        $this->personModel = new Person();
        $this->templateModel = new Template();
        $this->pdfService = new PdfService();
    }

    public function index()
    {
        $tab = $_GET['tab'] ?? 'active'; // active or voided
        
        $filters = [
            'person_id' => $_GET['person_id'] ?? null,
            'from_date' => $_GET['from_date'] ?? null,
            'to_date' => $_GET['to_date'] ?? null,
            'template_id' => $_GET['template_id'] ?? null,
            'issued_by' => $_GET['issued_by'] ?? null,
            'status' => $tab === 'voided' ? 'voided' : ['issued', 'pending'] // Filter by tab
        ];

        $documents = $this->documentModel->getAll($filters);
        
        // Get templates and users for filter dropdowns
        $templates = $this->templateModel->getAll();
        $userModel = new \App\Models\User();
        $users = $userModel->getAllUsers();
        
        // Count voided documents for badge
        $voidedCount = $this->documentModel->countVoided();
        
        require __DIR__ . '/../Views/documents/index.php';
    }

    public function view($id)
    {
        $document = $this->documentModel->findById($id);
        
        if (!$document) {
            $_SESSION['error'] = 'Document not found.';
            header('Location: /documents');
            exit;
        }

        require __DIR__ . '/../Views/documents/view.php';
    }

    public function newDocument()
    {
        $templates = $this->templateModel->getActive(); // Only show active templates
        $persons = $this->personModel->getAll(null, 100, 0);
        
        // Fetch selected person's data if person_id is provided
        $selectedPerson = null;
        if (!empty($_GET['person_id'])) {
            $selectedPerson = $this->personModel->findById($_GET['person_id']);
        }
        
        // Get current user's full name for "issued by" field
        $userModel = new \App\Models\User();
        $currentUser = $userModel->findById($_SESSION['user_id']);
        $currentUserFullName = $currentUser['first_name'] . ' ' . $currentUser['last_name'];
        
        require __DIR__ . '/../Views/documents/new.php';
    }

    public function preview()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /documents/new');
            exit;
        }

        $templateId = $_POST['template_id'] ?? null;
        $personId = $_POST['person_id'] ?? null;

        $template = $this->templateModel->findById($templateId);
        $person = $personId ? $this->personModel->findById($personId) : null;

        if (!$template) {
            $_SESSION['error'] = 'Template not found.';
            header('Location: /documents/new');
            exit;
        }

        // Prepare data for replacement
        $data = [];
        foreach ($_POST as $key => $value) {
            if ($key !== 'template_id' && $key !== 'person_id') {
                $data[$key] = $value;
            }
        }

        // Add person data if available
        if ($person) {
            $data = array_merge($data, [
                'first_name' => $person['first_name'],
                'middle_name' => $person['middle_name'],
                'last_name' => $person['last_name'],
                'suffix' => $person['suffix'],
                'birthdate' => $person['birthdate'],
                'gender' => $person['gender'],
                'barangay' => $person['barangay'],
                'municipality' => $person['municipality'],
                'province' => $person['province'],
                'contact_number' => $person['contact_number']
            ]);
        }

        // Add default fields
        $data['issued_on'] = $data['issued_on'] ?? date('F d, Y');
        $data['issued_by'] = $data['issued_by'] ?? ($_SESSION['display_name'] ?? 'Administrator');

        $html = $this->pdfService->replaceTokens($template['html_content'], $data);

        require __DIR__ . '/../Views/documents/preview.php';
    }

    public function generate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /documents/new');
            exit;
        }

        try {
            $templateId = $_POST['template_id'] ?? null;
            $personId = $_POST['person_id'] ?? null;

            $template = $this->templateModel->findById($templateId);
            
            if (!$template) {
                throw new \Exception('Template not found.');
            }

            // Prepare data
            $data = [];
            foreach ($_POST as $key => $value) {
                if ($key !== 'template_id') {
                    $data[$key] = $value;
                }
            }

            $person = $personId ? $this->personModel->findById($personId) : null;
            if ($person) {
                $data = array_merge($data, [
                    'first_name' => $person['first_name'],
                    'middle_name' => $person['middle_name'],
                    'last_name' => $person['last_name'],
                    'suffix' => $person['suffix'],
                    'birthdate' => $person['birthdate'],
                    'gender' => $person['gender'],
                    'barangay' => $person['barangay'],
                    'municipality' => $person['municipality'],
                    'province' => $person['province']
                ]);
            }

            $data['issued_on'] = $data['issued_on'] ?? date('F d, Y');
            $data['issued_by'] = $data['issued_by'] ?? ($_SESSION['display_name'] ?? 'Administrator');

            // Generate PDF
            $html = $this->pdfService->replaceTokens($template['html_content'], $data);
            
            $filename = 'doc_' . ($personId ?? 'temp') . '_' . time() . '.pdf';
            $pdfPath = $this->pdfService->renderHtmlToPdf($html, ['filename' => $filename]);

            // Save document record
            $docId = $this->documentModel->create(
                $personId,
                $templateId,
                $data,
                $data['issued_by'],
                $pdfPath
            );

            $_SESSION['success'] = 'Document generated successfully.';
            header('Location: /documents/' . $docId);
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error generating document: ' . $e->getMessage();
            header('Location: /documents/new');
            exit;
        }
    }

    public function download($id)
    {
        $document = $this->documentModel->findById($id);
        
        if (!$document || empty($document['pdf_path'])) {
            $_SESSION['error'] = 'Document not found.';
            header('Location: /documents');
            exit;
        }

        $this->pdfService->streamPdf($document['pdf_path'], false);
    }

    public function viewPdf($id)
    {
        $document = $this->documentModel->findById($id);
        
        if (!$document || empty($document['pdf_path'])) {
            $_SESSION['error'] = 'Document not found.';
            header('Location: /documents');
            exit;
        }

        $this->pdfService->streamPdf($document['pdf_path'], true);
    }

    public function voidDocument($id)
    {
        try {
            // Get current user's full name
            $userModel = new \App\Models\User();
            $currentUser = $userModel->findById($_SESSION['user_id']);
            $voidedBy = $currentUser['first_name'] . ' ' . $currentUser['last_name'];
            
            $this->documentModel->voidDocument($id, $voidedBy);
            $_SESSION['success'] = 'Document voided successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /documents/' . $id);
        exit;
    }
}

