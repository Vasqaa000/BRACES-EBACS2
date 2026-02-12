<?php
/**
 * Generate encryption key
 */

require __DIR__ . '/../bootstrap/bootstrap.php';

use App\Core\Encryption;

try {
    Encryption::generateKey();
    echo "Encryption key generated successfully.\n";
} catch (Exception $e) {
    echo "Error generating key: " . $e->getMessage() . "\n";
    exit(1);
}

