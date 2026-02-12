<?php

namespace App\Services;

use Mpdf\Mpdf;
use Mpdf\MpdfException;

class PdfService
{
    private $storagePath;

    public function __construct()
    {
        $this->storagePath = __DIR__ . '/../../storage/archives';
    }

    /**
     * Render HTML to PDF and save to storage
     * 
     * @param string $html The HTML content to render
     * @param array $options Options for PDF generation
     * @return string The path to the saved PDF file
     */
    public function renderHtmlToPdf($html, $options = [])
    {
        try {
            $config = [
                'mode' => 'utf-8',
                'format' => $options['format'] ?? 'A4',
                'margin_left' => $options['margin_left'] ?? 15,
                'margin_right' => $options['margin_right'] ?? 15,
                'margin_top' => $options['margin_top'] ?? 15,
                'margin_bottom' => $options['margin_bottom'] ?? 15,
                'margin_header' => 0,
                'margin_footer' => 0,
            ];

            $mpdf = new Mpdf($config);
            $mpdf->WriteHTML($html);

            // Generate filename
            $year = date('Y');
            $yearPath = $this->storagePath . '/' . $year;
            
            if (!is_dir($yearPath)) {
                mkdir($yearPath, 0755, true);
            }

            $filename = $options['filename'] ?? 'document_' . time() . '_' . uniqid() . '.pdf';
            $fullPath = $yearPath . '/' . $filename;

            $mpdf->Output($fullPath, 'F');

            // Return relative path
            return 'storage/archives/' . $year . '/' . $filename;
        } catch (MpdfException $e) {
            error_log("PDF Generation Error: " . $e->getMessage());
            throw new \Exception("Failed to generate PDF: " . $e->getMessage());
        }
    }

    /**
     * Replace template tokens with actual values
     * 
     * @param string $template The template HTML with {{tokens}}
     * @param array $data Associative array of token => value pairs
     * @return string The processed HTML
     */
    public function replaceTokens($template, $data)
    {
        foreach ($data as $key => $value) {
            // Sanitize output to prevent XSS
            $safeValue = htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
            $template = str_replace('{{' . $key . '}}', $safeValue, $template);
        }

        // Remove any remaining unreplaced tokens
        $template = preg_replace('/\{\{[^}]+\}\}/', '', $template);

        return $template;
    }

    /**
     * Stream PDF to browser for viewing/printing
     * 
     * @param string $pdfPath Path to the PDF file
     * @param bool $inline True to display inline, false to force download
     */
    public function streamPdf($pdfPath, $inline = true)
    {
        $fullPath = __DIR__ . '/../../' . $pdfPath;

        if (!file_exists($fullPath)) {
            throw new \Exception("PDF file not found: " . $pdfPath);
        }

        header('Content-Type: application/pdf');
        header('Content-Length: ' . filesize($fullPath));
        
        if ($inline) {
            header('Content-Disposition: inline; filename="' . basename($fullPath) . '"');
        } else {
            header('Content-Disposition: attachment; filename="' . basename($fullPath) . '"');
        }

        readfile($fullPath);
        exit;
    }
}

