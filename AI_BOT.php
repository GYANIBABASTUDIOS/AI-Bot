<?php

/**
 * AI Bot - GitHub File Fetcher and Runner
 * This script fetches a PHP file from GitHub and executes it
 */

// Configuration
$GITHUB_LINK = "https://github.com/GYANIBABASTUDIOS/AI-Bot/blob/d5ff8167673591d6572571c7d062d1e08a787e25/AI_BOT.php"; // Replace with your GitHub raw link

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
echo "=== AI Bot - GitHub File Fetcher and Runner ===\n";
echo "Fetching file from: " . htmlspecialchars($GITHUB_LINK) . "\n";
echo str_repeat("-", 50) . "\n\n";

// Fetch the file
$fileContent = fetchGitHubFile($GITHUB_LINK);

if ($fileContent === false) {
    echo "Error: Failed to fetch the file from GitHub.\n";
    echo "Please check:\n";
    echo "1. The GitHub link is correct and the file is public\n";
    echo "2. The URL is a raw GitHub link (raw.githubusercontent.com)\n";
    echo "3. Your internet connection\n";
} else {
    echo "File fetched successfully!\n";
    echo str_repeat("-", 50) . "\n\n";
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
}
