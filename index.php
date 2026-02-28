<?php
$final_price = null;
$discount_percent = 0;
$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $country = $_POST['country'];
    $allowed_countries = ["egypt", "saudi", "uae"];

    $student = $_POST['student'] == "yes";
    $orphan = $_POST['orphan'] == "yes";

    $discount_country = 50;
    $discount_student = 10;
    $discount_orphan = 15;

    if (in_array($country, $allowed_countries)) {

        $final_price = $price - $discount_country;

        if ($student) {
            $final_price -= $discount_student;
        }

        if ($orphan) {
            $final_price -= $discount_orphan;
        }

        if ($final_price < 0) {
            $final_price = 0;
        }

        $total_discount = $price - $final_price;
        $discount_percent = ($total_discount / $price) * 100;

        $message = "Discount Applied";
        $status = "success";

    } else {

        $final_price = $price;
        $message = "No Discount";
        $status = "fail";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discount Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<script>
function animateValue(id, start, end, duration) {
    let range = start - end;
    let current = start;
    let increment = range / (duration / 10);
    let obj = document.getElementById(id);

    let timer = setInterval(function () {
        current -= increment;
        if (current <= end) {
            current = end;
            clearInterval(timer);
        }
        obj.innerHTML = "$" + current.toFixed(2);
    }, 10);
}
</script>
<body>

<div class="badge">SMART PRICING ENGINE</div>
<h1 class="main-title">Discount Calculator</h1>
<p class="subtitle">
Enter your details below to calculate your final price with intelligent region and status-based discounts applied instantly.
</p>

<div class="card">
    <h2>Discount Calculator</h2>

<?php if(isset($final_price)): ?>
<div class="card result-box">
    <h2 class="result-title">Hello <?php echo htmlspecialchars($name); ?> 👋</h2>
    <span class="success">Discount Applied</span>

    <div class="cards">
        <div class="small-card">
            <p>Original Price</p>
            <h3>$<?php echo $price; ?></h3>
        </div>

        <div class="small-card">
            <p>Discount</p>
            <h3><?php echo round($discount_percent,2); ?>%</h3>
        </div>

        <div class="small-card final">
            <p>Final Price</p>
            <h3 id="finalPrice">$<?php echo $final_price; ?></h3>
            <script>
            animateValue("finalPrice", <?php echo $price; ?>, <?php echo $final_price; ?>, 800);
            </script>
        </div>
    </div>
</div>
<?php endif; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name"
        value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>

        <label>Price</label>
        <input type="number" name="price" min="1"
        value="<?php echo isset($price) ? $price : ''; ?>" required>

        <label>Country</label>
        <select name="country">
            <option value="egypt" <?php if(isset($country) && $country=="egypt") echo "selected"; ?>>Egypt</option>
            <option value="saudi" <?php if(isset($country) && $country=="saudi") echo "selected"; ?>>Saudi Arabia</option>
            <option value="uae" <?php if(isset($country) && $country=="uae") echo "selected"; ?>>UAE</option>
            <option value="other" <?php if(isset($country) && $country=="other") echo "selected"; ?>>Other</option>
        </select>

        <label>Are you a student?</label>
        <select name="student">
            <option value="yes" <?php if(isset($student) && $student) echo "selected"; ?>>Yes</option>
            <option value="no" <?php if(isset($student) && !$student) echo "selected"; ?>>No</option>
        </select>

        <label>Are you an orphan?</label>
        <select name="orphan">
            <option value="yes" <?php if(isset($orphan) && $orphan) echo "selected"; ?>>Yes</option>
            <option value="no" <?php if(isset($orphan) && !$orphan) echo "selected"; ?>>No</option>
        </select>

        <button type="submit">Calculate</button>
    </form>
</div>

</body>
</html>