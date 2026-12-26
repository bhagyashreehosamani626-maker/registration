
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST["fullname"] ?? "");
$email = clean($_POST["email"] ?? "");
$mobile = clean($_POST["mobile"] ?? "");
$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$course = clean($_POST["course"] ?? "");
$address = clean($_POST["address"] ?? "");
$state = clean($_POST["state"] ?? "");

$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$errors = [];

if ($name === "" || $email === "" || $mobile === "" ||
    $dob === "" || $gender === "" || $course === "" ||
    $address === "" || $state === "") {
    $errors[] = "Please fill in all required fields.";
}

if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Please enter a valid 10-digit mobile number.";
}

if (!preg_match('/^(?=.*[A-Za-z])(?=.*[0-9]).{6,}$/', $password)) {
    $errors[] = "Password must contain letters and numbers and be at least 6 characters.";
}

if ($password !== $confirmPassword) {
    $errors[] = "Passwords do not match.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <?php if (!empty($errors)): ?>

        <h1>Registration Error</h1>

        <?php foreach ($errors as $error): ?>
            <p style="color:red; margin:12px 0;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endforeach; ?>

        <a href="index.php">Go Back to Registration Form</a>

    <?php else: ?>

        <h1>Registration Successful!</h1>

        <p class="subtitle">
            Thank you for registering. Your details are displayed below.
        </p>

        <h2 style="color:#4338ca; margin:20px 0;">
            Student Details
        </h2>

        <p><strong>Full Name:</strong> <?php echo $name; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>
        <p><strong>Mobile:</strong> <?php echo $mobile; ?></p>
        <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
        <p><strong>Gender:</strong> <?php echo $gender; ?></p>
        <p><strong>Course:</strong> <?php echo $course; ?></p>
        <p><strong>Address:</strong> <?php echo $address; ?></p>
        <p><strong>State:</strong> <?php echo $state; ?></p>

        <p style="color:green; margin-top:20px;">
            Your registration details have been displayed successfully.
        </p>

        <a href="index.php">Register Another Student</a>

    <?php endif; ?>

</div>

</body>
</html>
