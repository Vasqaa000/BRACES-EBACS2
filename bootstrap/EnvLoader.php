<?php
/**
 * Simple .env file loader
 * Replaces vlucas/phpdotenv
 */

class EnvLoader
{
    private $envPath;

    public function __construct($directory)
    {
        $this->envPath = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '.env';
    }

    /**
     * Load .env file and set environment variables
     */
    public function load()
    {
        if (!file_exists($this->envPath)) {
            return;
        }

        $lines = file($this->envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip comments and empty lines
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }
            
            // Parse KEY=VALUE
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes from value
                $value = $this->removeQuotes($value);
                
                // Set environment variable if not already set
                if (!array_key_exists($key, $_ENV)) {
                    $_ENV[$key] = $value;
                    $_SERVER[$key] = $value;
                    putenv("$key=$value");
                }
            }
        }
    }

    /**
     * Safe load - doesn't throw errors if file missing
     */
    public function safeLoad()
    {
        try {
            $this->load();
        } catch (\Exception $e) {
            // Silent fail for safe load
        }
    }

    /**
     * Remove surrounding quotes from value
     */
    private function removeQuotes($value)
    {
        $value = trim($value);
        
        // Remove double quotes
        if (strlen($value) > 1 && $value[0] === '"' && $value[strlen($value) - 1] === '"') {
            return substr($value, 1, -1);
        }
        
        // Remove single quotes
        if (strlen($value) > 1 && $value[0] === "'" && $value[strlen($value) - 1] === "'") {
            return substr($value, 1, -1);
        }
        
        return $value;
    }

    /**
     * Create instance and load in one call
     */
    public static function createAndLoad($directory)
    {
        $loader = new self($directory);
        $loader->safeLoad();
        return $loader;
    }
}
