
<?php
date_default_timezone_set("Africa/Lagos");

$message = "";
$name = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");

    if ($name == "") {
        $message = "Please enter your name.";
    } else {
        $safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");

        $message = "Thank you, " . $safeName .
                   "! Your form has been submitted successfully to STAY MEDIA.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>STAY MEDIA - PHP Practical</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            background-color: white;
            max-width: 650px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #b8860b;
            text-align: center;
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #b8860b;
            padding-bottom: 8px;
        }

        p {
            line-height: 1.7;
            color: #555;
        }

        .business-info {
            background-color: #fff8e1;
            padding: 15px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input::placeholder {
            color: #b8860b;
        }

        button {
            background-color: #b8860b;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #8b6508;
        }

        .message {
            color: green;
            font-weight: bold;
            margin-top: 15px;
        }

        .date {
            font-weight: bold;
            color: #b8860b;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- WELCOME MESSAGE -->

    <h1>Welcome to STAY MEDIA!</h1>

    <p style="text-align:center;">
        Creativity, Innovation and Excellence.
    </p>


    <!-- CURRENT DATE -->

    <h2>Today's Date</h2>

    <p class="date">
        <?php echo date("l, d F Y"); ?>
    </p>


    <!-- BUSINESS INFORMATION -->

    <h2>Business Information</h2>

    <div class="business-info">

        <p><strong>Business Name:</strong> STAY MEDIA</p>

        <p><strong>Business Type:</strong> Media and Creative Services</p>

        <p><strong>Our Services:</strong> Creative Design, Media Production and Digital Solutions.</p>

        <p><strong>Our Mission:</strong> Creating meaningful stories and delivering creative solutions.</p>

    </div>


    <!-- FORM SUBMISSION -->

    <h2>Contact Us</h2>

    <p>Please enter your name in the form below.</p>

    <form method="POST" action="">

        <input
            type="text"
            name="name"
            placeholder="Enter your full name"
            value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <button type="submit">Submit</button>

    </form>


    <!-- DISPLAY FORM RESPONSE -->

    <?php if ($message != ""): ?>

        <p class="message">
            <?php echo $message; ?>
        </p>

    <?php endif; ?>

</div>

</body>
</html>
