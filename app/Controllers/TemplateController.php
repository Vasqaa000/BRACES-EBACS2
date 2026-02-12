<?php

namespace App\Controllers;

use App\Models\Template;

class TemplateController
{
    private $templateModel;
    private $authController;

    public function __construct()
    {
        $this->templateModel = new Template();
        $this->authController = new AuthController();
    }

    public function index()
    {
        $this->authController->requireAdmin();
        $templates = $this->templateModel->getAll();
        require __DIR__ . '/../Views/templates/index.php';
    }

    public function view($id)
    {
        $this->authController->requireAdmin();
        $template = $this->templateModel->findById($id);
        
        if (!$template) {
            $_SESSION['error'] = 'Template not found.';
            header('Location: /templates');
            exit;
        }

        require __DIR__ . '/../Views/templates/view.php';
    }

    public function create()
    {
        $this->authController->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $name = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $htmlContent = $_POST['html_content'] ?? '';

                if (empty($name) || empty($htmlContent)) {
                    throw new \Exception('Name and HTML content are required.');
                }

                $templateId = $this->templateModel->create($name, $description, $htmlContent);
                $_SESSION['success'] = 'Template created successfully.';
                header('Location: /templates/' . $templateId);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        require __DIR__ . '/../Views/templates/create.php';
    }

    public function edit($id)
    {
        $this->authController->requireAdmin();
        $template = $this->templateModel->findById($id);
        
        if (!$template) {
            $_SESSION['error'] = 'Template not found.';
            header('Location: /templates');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $name = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $htmlContent = $_POST['html_content'] ?? '';

                if (empty($name) || empty($htmlContent)) {
                    throw new \Exception('Name and HTML content are required.');
                }

                $this->templateModel->update($id, $name, $description, $htmlContent);
                $_SESSION['success'] = 'Template updated successfully.';
                header('Location: /templates/' . $id);
                exit;
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        require __DIR__ . '/../Views/templates/edit.php';
    }

    public function delete($id)
    {
        $this->authController->requireAdmin();
        try {
            $this->templateModel->delete($id);
            $_SESSION['success'] = 'Template deleted successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /templates');
        exit;
    }

    public function toggleStatus($id)
    {
        $this->authController->requireAdmin();
        try {
            $this->templateModel->toggleStatus($id);
            $_SESSION['success'] = 'Template status updated successfully.';
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /templates');
        exit;
    }
}

