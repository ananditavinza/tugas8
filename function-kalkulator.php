<?php
function kalkulator($a, $b, $op) {
    if ($op == "+") return $a + $b;
    if ($op == "-") return $a - $b;
    if ($op == "*") return $a * $b;
    if ($op == "/") return $b != 0 ? $a / $b : "Error: Bagi 0";
    return "Operator tidak dikenal";
}

$hasil = "";
if (isset($_POST['tampil'])) {
    $exp = $_POST['tampil'];
    preg_match('/(\d+)([+\-*\/])(\d+)/', $exp, $matches);
    if ($matches) {
        $hasil = kalkulator($matches[1], $matches[3], $matches[2]);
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