<?php
$hasil = "";
if (isset($_POST['tampil'])) {
    $exp = $_POST['tampil'];
    // ambil angka1, operator, angka2
    preg_match('/(\d+)([+\-*\/])(\d+)/', $exp, $matches);
    if ($matches) {
        $a = $matches[1];
        $op = $matches[2];
        $b = $matches[3];

        if ($op == "+") {
            $hasil = $a + $b;
        } else if ($op == "-") {
            $hasil = $a - $b;
        } else if ($op == "*") {
            $hasil = $a * $b;
        } else if ($op == "/") {
            $hasil = ($b != 0) ? $a / $b : "Error: Bagi 0";
        } else {
            $hasil = "Operator salah";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
    .calc { width: 200px; margin: auto; }
    input[type=text] { width: 100%; height: 40px; text-align: right; margin-bottom: 10px; }
    .btn { width: 45px; height: 40px; margin: 2px; }
</style>
</head>
<body>
<div class="calc">
    <form method="post">
        <input type="text" name="tampil" value="<?php echo $hasil ? $hasil : ($_POST['tampil'] ?? ''); ?>" readonly>
        <br>
        <?php
        $buttons = [
            ["7","8","9","/"],
            ["4","5","6","*"],
            ["1","2","3","-"],
            ["0",".","=","+"]
        ];
        foreach ($buttons as $row) {
            foreach ($row as $btn) {
                if ($btn == "=") {
                    echo "<button class='btn' type='submit' name='tampil' value='".($_POST['tampil'] ?? '')."'>$btn</button>";
                } else {
                    echo "<button class='btn' type='submit' name='tampil' value='".(($_POST['tampil'] ?? '').$btn)."'>$btn</button>";
                }
            }
            echo "<br>";
        }
        ?>
    </form>
</div>
</body>
</html>