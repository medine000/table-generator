<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Generator</title>
    <style>
        table { border-collapse: collapse; margin: 20px auto; }
        td, th { border: 1px solid blue; width: 40px; height: 40px; text-align: center; }
        .outer { border: 2px solid red; }
        h2 { text-align: center; color: blue; }
        p { text-align: center; font-weight: bold; }
        form { text-align: center; margin-top: 20px; }
        input { margin: 10px; padding: 10px; }
    </style>
</head>
<body>
    <h2>Table generator</h2>
    <form method="post">
        setir sayi: <input type="number" name="rows" value=" " >
        sutun sayi: <input type="number" name="cols" value=" " >
        <input type="submit" value="create table">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $rows = intval($_POST['rows']);
        $cols = intval($_POST['cols']);
        echo "<p>Setr sayi = $rows / Sutun sayi = $cols</p>";

        echo "<table class='outer'>";
        echo "<tr>";
        echo "<th></th>"; 
        for ($j = 1; $j <= $cols; $j++) {
            echo "<th>$j</th>";
        }
        echo "</tr>";
        for ($i = 1; $i <= $rows; $i++) {
            echo "<tr>";
            echo "<th>$i</th>"; 
            for ($j = 1; $j <= $cols; $j++) {
                if (($i + $j) % 2 == 0) {
                    echo "<td>.</td>";
                } else {
                    echo "<td></td>";
                }
            }
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>
</body>
</html>


