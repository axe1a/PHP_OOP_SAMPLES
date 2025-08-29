<?php 
class QuadraticEquation {
    private float $a;
    private float $b;
    private float $c;

    public function __construct(float $a = 1, float $b = 1, float $c = 1) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA(): float {
        return $this->a;
    }
    public function getB(): float {
        return $this->b;
    }
    public function getC(): float {
        return $this->c;
    }

    public function getDiscriminant(): float {
        return ($this->b ** 2) - (4 * $this->a * $this->c);
    }

    public function getRoot1() {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) return null;
        return (-$this->b + sqrt($d)) / (2 * $this->a);
    }

    public function getRoot2() {
        $d = $this->getDiscriminant();
        if ($d < 0 || $this->a == 0) return null;
        return (-$this->b - sqrt($d)) / (2 * $this->a);
    }
}

$a = isset($_POST['a']) ? (float)$_POST['a'] : 1;
$b = isset($_POST['b']) ? (float)$_POST['b'] : 1;
$c = isset($_POST['c']) ? (float)$_POST['c'] : 1;
$quad = new QuadraticEquation($a, $b, $c);
?>

<!Doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quadratic Equation Calculator</title>

<link rel="stylesheet" href="style.css">
</head> 
<body>
    <h1>Quadratic Equation Calculator</h1>
    <form method="post" action="">
        <label for="a">a:</label>
            <button type="button" onclick="toggleSign('a')">±</button>
            <input type="number" step="any" name="a" id="a" value="<?php echo htmlspecialchars($a); ?>" required>

        <br><br>
        <label for="b">b:</label>
            <button type="button" onclick="toggleSign('b')">±</button>
            <input type="number" step="any" name="b" id="b" value="<?php echo htmlspecialchars($b); ?>" required>
        <br><br>
        <label for="c">c:</label>
            <button type="button" onclick="toggleSign('c')">±</button>
            <input type="number" step="any" name="c" id="c" value="<?php echo htmlspecialchars($c); ?>" required>

        <br><br>
        <input type="submit" value="Calculate">
    </form>
    <script>
    function toggleSign(id) {
        var input = document.getElementById(id);
        if (input.value) {
            input.value = -parseFloat(input.value);
        }
    }
    </script>
    <div class="output">
        <p>Discriminant: <?php echo $quad->getDiscriminant(); ?></p>
        <p>Root 1: <?php 
            $r1 = $quad->getRoot1();
            echo ($r1 !== null) ? $r1 : 'No real root';
        ?></p>
        <p>Root 2: <?php 
            $r2 = $quad->getRoot2();
            echo ($r2 !== null) ? $r2 : 'No real root';
        ?></p>
    </div>
</body>
</html>