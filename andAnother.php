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
    <title>andAnother</title>
</head>
<body>
    <form method="POST" action="">
        <label for="butangInput">Pili na ka prutas, dali a!</label><br>
        <select  name="butangInput" id="butangInput" required>
            <option value="saging" >Saging</option>
            <option value="mansanas" >Mansanas</option>
            <option value="cherry" >Cherry</option>
            <option value="mani" >Mani</option>
        </select>    
        <button type="submit">Hatag</button>
    </form>

<?php if ($resulta !== null): ?>
        <h3>Amo ni Resulta</h3>
        <ul>
            <li>Original Text: <?php echo $resulta['plain']; ?></li>
            <li>Trim: <?php echo $resulta['trim']; ?></;>
            <li>Uppercase: <?php echo $resulta['ucwords']; ?></li>
        </ul>
<?php endif; ?>



</body>
</html>