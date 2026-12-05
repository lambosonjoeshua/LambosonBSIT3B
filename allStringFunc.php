<?php
$resulta = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["butangInput"])) {
    $unod = $_POST["butangInput"];
    
    // Preparing an array for the explode/implode demonstration
    $test_array = explode("*", $unod);

    $resulta = [
        'plain'          => htmlspecialchars($unod),
        'ucwords'        => htmlspecialchars(ucwords($unod)),
        'ucfirst'        => htmlspecialchars(ucfirst($unod)),
        'strtolower'     => htmlspecialchars(strtolower($unod)),
        'strtoupper'     => htmlspecialchars(strtoupper($unod)),
        'strlen'         => strlen($unod),
        'ltrim'          => htmlspecialchars(ltrim($unod)),
        'rtrim'          => htmlspecialchars(rtrim($unod)),
        'trim'           => htmlspecialchars(trim($unod)),
        'str_word_count' => str_word_count($unod),
        'str_ends_with'  => str_ends_with($unod, "x") ? "true" : "false",
        'str_shuffle'    => htmlspecialchars(str_shuffle($unod)),
        'str_repeat'     => htmlspecialchars(str_repeat($unod, 3)),
        'str_replace'    => htmlspecialchars(str_replace("john", "NONG", str_replace("Doe", "Pangit", str_replace("sa", "ni", $unod)))),
        'preg_replace'   => htmlspecialchars(preg_replace('/[\W]/', " ", $unod) ?? ""),
        'str_contains'   => str_contains($unod, "oh") ? "true" : "false",
        'stripcslashes'  => htmlspecialchars(stripcslashes($unod)),
        'stripos'        => stripos($unod, "j") !== false ? (string)stripos($unod, "j") : "Not found",
        'preg_match'     => preg_match('/[&]/', $unod) ? "true" : "false",
        'explode'        => htmlspecialchars(print_r($test_array, true)),
        'implode'        => htmlspecialchars(implode(" ", $test_array))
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
        <input type="text" id="butangInput" name="butangInput" value="<?php echo htmlspecialchars($_POST['butangInput'] ?? ''); ?>" required>
        <button type="submit">Hatag</button>
    </form>

<?php if ($resulta !== null): ?>
        <h3>Amo ni Resulta</h3>
        <ul>
            <li>Original Text: <?php echo $resulta['plain']; ?></li>
            <li>ucwords: <?php echo $resulta['ucwords']; ?></li>
            <li>ucfirst: <?php echo $resulta['ucfirst']; ?></li>
            <li>strtolower: <?php echo $resulta['strtolower']; ?></li>
            <li>strtoupper: <?php echo $resulta['strtoupper']; ?></li>
            <li>strlen: <?php echo $resulta['strlen']; ?></li>
            <li>ltrim: <?php echo $resulta['ltrim']; ?></li>
            <li>rtrim: <?php echo $resulta['rtrim']; ?></li>
            <li>trim: <?php echo $resulta['trim']; ?></li>
            <li>str_word_count: <?php echo $resulta['str_word_count']; ?></li>
            <li>str_ends_with ("x"): <?php echo $resulta['str_ends_with']; ?></li>
            <li>str_shuffle: <?php echo $resulta['str_shuffle']; ?></li>
            <li>str_repeat (x3): <?php echo $resulta['str_repeat']; ?></li>
            <li>str_replace: <?php echo $resulta['str_replace']; ?></li>
            <li>preg_replace (/[\W]/): <?php echo $resulta['preg_replace']; ?></li>
            <li>str_contains ("oh"): <?php echo $resulta['str_contains']; ?></li>
            <li>stripcslashes: <?php echo $resulta['stripcslashes']; ?></li>
            <li>stripos ("j"): <?php echo $resulta['stripos']; ?></li>
            <li>preg_match (/[&]/): <?php echo $resulta['preg_match']; ?></li>
            <li>explode (by "*"): <pre><?php echo $resulta['explode']; ?></pre></li>
            <li>implode (with space): <?php echo $resulta['implode']; ?></li>
        </ul>
<?php endif; ?>

</body>
</html>