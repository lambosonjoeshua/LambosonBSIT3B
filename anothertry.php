<?php
$resulta = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["butangInput"])) {
    $unod = $_POST["butangInput"];

    $resulta = [
        'plain'  => htmlspecialchars($unod),
        'trim'   => trim($unod),
        'ucwords'=> ucwords($unod),
    ];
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

<?php if ($resulta !== null): ?>
        <h3>Amo ni Resulta</h3>
        <ul>
            <a>Original Text: <?php echo $resulta['plain']; ?></a><br>
            <a>Trim: <?php echo $resulta['trim']; ?></a><br>
            <a>Uppercase: <?php echo $resulta['ucwords']; ?></a><br>

        </ul>
<?php endif; ?>



</body>
</html>