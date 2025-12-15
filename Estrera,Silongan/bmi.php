<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weight = $_POST["weight"];
    $height = $_POST["height"] / 100;
    $bmi = $weight /
    
    
    
    
     ($height * $height);

    if ($bmi < 18.5) $category = "Underweight";
    elseif ($bmi < 25) $category = "Normal";
    elseif ($bmi < 30) $category = "Overweight";
    else $category = "Obese";

    $result = "BMI: " . round($bmi, 2) . " ($category)";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>BMI Calculator</title>
    <style>
        body {
            background-color: #f0f8ff; /* Light blue background */
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px;
            font-family: Arial, sans-serif;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
        }

        input[type="number"] {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            padding: 10px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #1e7e34;
        }

        p {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
        }

        a {
            margin-top: 20px;
            text-decoration: none;
            color: #28a745;
            transition: color 0.3s;
        }

        a:hover {
            color: #1e7e34;
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>BMI Calculator</h2>

<form method="post">
    <input type="number" name="weight" placeholder="Weight (kg)" required>
    <input type="number" name="height" placeholder="Height (cm)" required>
    <button type="submit">Calculate</button>
</form>

<?php if ($result): ?>
<p><?= $result ?></p>
<?php endif; ?>

<a href="index.php">⬅ Back to Dashboard</a>

</body>
</html>
