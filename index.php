<?php

/**
 * AI Bot - GitHub File Fetcher and Runner
 * This script fetches a PHP file from GitHub and executes it
 */

// Configuration
$GITHUB_LINK = "https://raw.githubusercontent.com/GYANIBABASTUDIOS/AI-Bot/main/AI_BOT.php"; // Raw GitHub URL

/**
 * Function to fetch content from GitHub
 * @param string $url The raw GitHub URL
 * @return string|false The file content or false on failure
 */
function fetchGitHubFile($url)
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: PHP-Bot\r\n"
        ]
    ]);

    $content = @file_get_contents($url, false, $context);

    if ($content === false) {
        return false;
    }

    return $content;
}

/**
 * Function to execute PHP code safely
 * @param string $code The PHP code to execute
 * @return mixed The result of execution
 */
function executePHPCode($code)
{
    // Remove opening PHP tag if present
    $code = preg_replace('/^<\?php\s+/', '', $code);
    $code = preg_replace('/^<\?\s+/', '', $code);

    // Check if it contains HTML/JavaScript (not pure PHP)
    if (preg_match('/<html|<!DOCTYPE/i', $code)) {
        // Output HTML/JavaScript directly
        echo $code;
        return true;
    }

    // Remove closing PHP tag if present
    $code = preg_replace('/\?>\s*$/', '', $code);

    try {
        ob_start();
        eval($code);
        $output = ob_get_clean();
        return $output;
    } catch (Throwable $e) {
        ob_end_clean();
        return "Error: " . $e->getMessage();
    }
}

// Main execution
// Try to fetch from GitHub first, if not available, use local file
$fileContent = @fetchGitHubFile($GITHUB_LINK);

// If GitHub fetch fails, try local file
if ($fileContent === false) {
    $localFile = __DIR__ . '/AI_BOT.php';
    if (file_exists($localFile)) {
        echo "=== AI Bot - Loading from Local File ===\n";
        echo "Local file found at: " . htmlspecialchars($localFile) . "\n";
        echo str_repeat("-", 50) . "\n\n";
        $fileContent = file_get_contents($localFile);
    } else {
        echo "=== AI Bot - GitHub File Fetcher and Runner ===\n";
        echo "Error: Failed to fetch from GitHub and local file not found.\n";
        echo "GitHub URL: " . htmlspecialchars($GITHUB_LINK) . "\n";
        echo "Local path: " . htmlspecialchars($localFile) . "\n";
        exit;
    }
} else {
    echo "=== AI Bot - GitHub File Fetcher and Runner ===\n";
    echo "File fetched successfully from GitHub!\n";
    echo str_repeat("-", 50) . "\n\n";
}

echo "=== Executing Code ===\n";
echo str_repeat("-", 50) . "\n\n";

// Execute the fetched code
$result = executePHPCode($fileContent);


if ($result) {
    echo $result;
} else {
    echo "Code executed successfully with no output.\n";
}

echo "\n" . str_repeat("-", 50) . "\n";
echo "=== Execution Complete ===\n";
