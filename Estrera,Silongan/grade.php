<?php
$average = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $math = $_POST["math"];
    $english = $_POST["english"];
    $science = $_POST["science"];
    $average = ($math + $english + $science) / 3;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grade Calculator</title>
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

<h2>Course Grade Calculator</h2>

<form method="post">
    <input type="number" name="math" placeholder="Math" required>
    <input type="number" name="english" placeholder="English" required>
    <input type="number" name="science" placeholder="Science" required>
    <button type="submit">Compute</button>
</form>

<?php if ($average !== ""): ?>
<p>Final Grade: <strong><?= round($average, 2) ?></strong></p>
<?php endif; ?>

<a href="index.php">⬅ Back to Dashboard</a>

</body>
</html>
