<?php 
class Rectangle {
    private float $height = 1;
    private float $width = 1;

    public function __construct(float $height = 1, float $width = 1) {
        $this->height = $height;
        $this->width = $width;
    }

    public function getArea() {
        return $this->height * $this->width;
    }

    public function getPerimeter() {
        return 2 * ($this->height + $this->width);
    }
}

$height = isset($_POST['height']) ? (float)$_POST['height'] : 1;
$width = isset($_POST['width']) ? (float)$_POST['width'] : 1;
$rect = new Rectangle($height, $width);
?>

<!Doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rectangle Calculator</title>

<link rel="stylesheet" href="style.css">
</head> 
<body>
    <h1>Rectangle Calculator</h1>
    <form method="post" action="">
        <label for="width">Width:</label>
        <input type="number" step="any" name="width" id="width" value="<?php echo htmlspecialchars($width); ?>" required>
        <br><br>
        <label for="height">Height:</label>
        <input type="number" step="any" name="height" id="height" value="<?php echo htmlspecialchars($height); ?>" required>
        <br><br>
        <input type="submit" value="Calculate">
    </form>
    <div class="output">
        <p>Area: <?php echo $rect->getArea(); ?></p>
        <p>Perimeter: <?php echo $rect->getPerimeter(); ?></p>
    </div>
</body>
</html>