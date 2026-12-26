
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js" defer></script>
</head>
<body>

<div class="container">
    <h1>Student Registration Form</h1>
    <p class="subtitle">Please enter your details below</p>

    <form id="registrationForm" action="result.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="fullname" id="fullname"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email"
               placeholder="Enter your email" required>

        <label>Mobile Number</label>
        <input type="tel" name="mobile" id="mobile"
               placeholder="Enter 10 digit mobile number"
               pattern="[0-9]{10}" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Female</option>
            <option>Male</option>
            <option>Other</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>B.E. Computer Science</option>
            <option>B.E. Information Science</option>
            <option>BCA</option>
            <option>BBA</option>
            <option>B.Com</option>
        </select>

        <label>Address</label>
        <textarea name="address" placeholder="Enter your address"
                  required></textarea>

        <label>State</label>
        <input type="text" name="state" placeholder="Enter your state"
               required>

        <label>Password</label>
        <div class="password-field">
            <input type="password" name="password" id="password"
                   placeholder="Enter password"
                   required minlength="6"
                   pattern="(?=.*[A-Za-z])(?=.*[0-9]).{6,}"
                   title="Password must contain letters and numbers">
            <button type="button" class="password-toggle"
                    data-target="#password"
                    aria-label="Show password"
                    title="Show password">
                <span class="eye-icon" aria-hidden="true">&#128065;</span>
            </button>
        </div>

        <label>Confirm Password</label>
        <div class="password-field">
            <input type="password" name="confirm_password"
                   id="confirm_password"
                   placeholder="Confirm password" required>
            <button type="button" class="password-toggle"
                    data-target="#confirm_password"
                    aria-label="Show confirm password"
                    title="Show confirm password">
                <span class="eye-icon" aria-hidden="true">&#128065;</span>
            </button>
        </div>

        <button type="submit">Submit Registration</button>
        <button type="reset" class="reset-btn">Clear Form</button>

    </form>
</div>

</body>
</html>
