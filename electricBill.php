<?php
$bill_output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $consumer_name = htmlspecialchars($_POST['consumer_name']);
    $previous = floatval($_POST['previous_reading']);
    $current = floatval($_POST['current_reading']);
    $consumer_type = $_POST['consumer_type'];

    if ($current < $previous) {
        $bill_output = "<div class='alert alert-danger mt-4'>
            Invalid Reading: Current reading cannot be lower than previous.
        </div>";
    } else {

        $units_consumed = $current - $previous;

        if ($units_consumed <= 200) {
            $rate_per_kwh = 10.00; 
        } else {
            $rate_per_kwh = 15.00; 
        }

        $base_bill = $units_consumed * $rate_per_kwh;

        $surcharge = 0;
        if ($consumer_type == 'commercial') {
            $surcharge = 500.00;
        }

        $total_bill = $base_bill + $surcharge;

        $bill_output = "
        <div class='alert alert-success mt-4'>
            <strong>Consumer Name:</strong> {$consumer_name} <br>
            <strong>Consumer Type:</strong> " . ucfirst($consumer_type) . " <br>
            <strong>Usage:</strong> {$units_consumed} kWh <br>
            <strong>Rate per kWh:</strong> ₱" . number_format($rate_per_kwh, 2) . " <br>";
        
        if ($surcharge > 0) {
            $bill_output .= "<strong>Service Charge:</strong> ₱" . number_format($surcharge, 2) . " <br>";
        }
        
        $bill_output .= "<strong>Total Bill:</strong> ₱" . number_format($total_bill, 2) . "
        </div>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eco-Friendly Electric Bill App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow p-4">
                <h1>Eco-Friendly Electric Bill App</h1>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Consumer Name:</label>
                        <input type="text" name="consumer_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Previous Reading (kWh):</label>
                        <input type="number" name="previous_reading" class="form-control" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Reading (kWh):</label>
                        <input type="number" name="current_reading" class="form-control" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Customer Type:</label>
                        <select name="consumer_type" class="form-select" required>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            Calculate Bill
                        </button>
                    </div>
                </form>

                <?php echo $bill_output; ?>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>