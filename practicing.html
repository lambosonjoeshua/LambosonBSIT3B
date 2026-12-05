<?php
// 1. Define a custom function to process the string
function processText($text) {
    // String Function: trim() removes whitespace from the beginning and end
    $cleanText = trim($text);
    
    // String Function: htmlspecialchars() prevents Cross-Site Scripting (XSS)
    $safeText = htmlspecialchars($cleanText);
    
    // String Function: strtoupper() converts the string to all uppercase letters
    $upperText = strtoupper($safeText);
    
    // String Function: strrev() reverses the characters in the string
    $reversedText = strrev($upperText);
    
    // String Function: strlen() counts the number of characters
    $length = strlen($cleanText);
    
    // Return an associative array containing all our processed data
    return [
        'original_safe' => $safeText,
        'uppercase'     => $upperText,
        'reversed'      => $reversedText,
        'length'        => $length
    ];
}

// Initialize an empty variable to hold our results
$results = null;

// 2. Check if the form was submitted via the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 3. Check if the specific input field exists in the POST data
    if (isset($_POST["userInput"])) {
        // Capture the input and pass it to our custom function
        $rawData = $_POST["userInput"];
        $results = processText($rawData);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP POST and Strings</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .result-box { background: #f0f0f0; padding: 15px; margin-top: 20px; border-radius: 5px; }
    </style>
</head>
<body>

    <!-- 4. HTML Form using the POST method -->
    <form method="POST" action="">
        <label for="userInput">Enter a word or phrase:</label><br><br>
        <!-- The 'name' attribute is what PHP uses to identify the data -->
        <input type="text" id="userInput" name="userInput" required>
        <button type="submit">Submit</button>
    </form>

    <!-- Display results only if the form was submitted and processed -->
    <?php if ($results !== null): ?>
        <div class="result-box">
            <h3>Processing Results:</h3>
            <ul>
                <li><strong>Safe Input:</strong> <?php echo $results['original_safe']; ?></li>
                <li><strong>Uppercase:</strong> <?php echo $results['uppercase']; ?></li>
                <li><strong>Reversed (Uppercase):</strong> <?php echo $results['reversed']; ?></li>
                <li><strong>Character Count:</strong> <?php echo $results['length']; ?></li>
            </ul>
        </div>
    <?php endif; ?>

</body>
</html>