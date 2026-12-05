<?php
$plain = $trimmed = $ucwords = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["butangInput"])) {
    $unod = $_POST["butangInput"];
    $plain   = htmlspecialchars($unod);
    $trimmed = trim($unod);
    $ucwords = ucwords($unod);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anothertry</title>
</head>
<body>
    <form method="POST" action="">
        <label for="butangInput">Diri mo butang</label>
        <input type="text" id="butangInput" name="butangInput" required>
        <button type="submit">Hatag</button>
    </form>

<?php if ($plain !== null): ?>
        <h3>Amo ni Resulta</h3>
        <ul>
            <li>Original Text: <?php echo $plain; ?></li><br>
            <li>Trim: <?php echo $trimmed; ?></li><br>
            <li>Uppercase: <?php echo $ucwords; ?></li><br>

        </ul>
<?php endif; ?>



</body>
</html>