<!DOCTYPE html>
<html>
<head>
    <title>Student Technology Club Registration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .error { color: red; font-size: 0.9em; }
        .success { color: green; margin-top: 20px; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>Student Technology Club Registration Form</h2>

<?php
// Define variables and initialize with empty values
$name = $age = $email = $membership = $department = $contact = "";
$nameErr = $ageErr = $emailErr = $membershipErr = $departmentErr = $contactErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Validate Student Name ---
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and spaces are allowed.";
        }
    }

    // --- 2. Validate Student Age ---
    if (empty($_POST["age"])) {
        $ageErr = "Age is required";
    } else {
        $age = trim($_POST["age"]);
        if (!is_numeric($age) || $age < 18 || $age > 30) {
            $ageErr = "Age must be between 18 and 30.";
        }
    }

    // --- 3. Validate University Email ---
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
        }
    }

    // --- 4. Validate Membership Type ---
    if (empty($_POST["membership"])) {
        $membershipErr = "Please select a membership type.";
    } else {
        $membership = $_POST["membership"];
    }

    // --- 5. Validate Department ---
    if (empty($_POST["department"]) || $_POST["department"] == "") {
        $departmentErr = "Please select your department.";
    } else {
        $department = $_POST["department"];
    }

    // --- 6. Validate Contact Number ---
    if (empty($_POST["contact"])) {
        $contactErr = "Phone number is required";
    } else {
        $contact = trim($_POST["contact"]);
        if (!preg_match("/^\d{11}$/", $contact)) {
            $contactErr = "Phone number must contain exactly 11 digits.";
        }
    }
}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

    <!-- Student Name -->
    <div class="form-group">
        <label>Student Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error">* <?php echo $nameErr; ?></span>
    </div>

    <!-- Student Age -->
    <div class="form-group">
        <label>Student Age (18-30):</label><br>
        <input type="text" name="age" value="<?php echo htmlspecialchars($age); ?>">
        <span class="error">* <?php echo $ageErr; ?></span>
    </div>

    <!-- University Email -->
    <div class="form-group">
        <label>University Email:</label><br>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error">* <?php echo $emailErr; ?></span>
    </div>

    <!-- Membership Type -->
    <div class="form-group">
        <label>Membership Type:</label><br>
        <input type="radio" name="membership" value="Regular Member" <?php if (isset($membership) && $membership == "Regular Member") echo "checked"; ?>> Regular Member
        <input type="radio" name="membership" value="Executive Member" <?php if (isset($membership) && $membership == "Executive Member") echo "checked"; ?>> Executive Member
        <input type="radio" name="membership" value="Volunteer" <?php if (isset($membership) && $membership == "Volunteer") echo "checked"; ?>> Volunteer
        <span class="error">* <?php echo $membershipErr; ?></span>
    </div>

    <!-- Department -->
    <div class="form-group">
        <label>Department:</label><br>
        <select name="department">
            <option value="" <?php if (empty($department)) echo "selected"; ?>>-- Select Department --</option>
            <option value="CSE" <?php if (isset($department) && $department == "CSE") echo "selected"; ?>>CSE</option>
            <option value="EEE" <?php if (isset($department) && $department == "EEE") echo "selected"; ?>>EEE</option>
            <option value="BBA" <?php if (isset($department) && $department == "BBA") echo "selected"; ?>>BBA</option>
            <option value="English" <?php if (isset($department) && $department == "English") echo "selected"; ?>>English</option>
            <option value="Architecture" <?php if (isset($department) && $department == "Architecture") echo "selected"; ?>>Architecture</option>
        </select>
        <span class="error">* <?php echo $departmentErr; ?></span>
    </div>

    <!-- Contact Number -->
    <div class="form-group">
        <label>Contact Number (11 digits):</label><br>
        <input type="text" name="contact" value="<?php echo htmlspecialchars($contact); ?>">
        <span class="error">* <?php echo $contactErr; ?></span>
    </div>

    <!-- Submit Button -->
    <div class="form-group">
        <input type="submit" name="submit" value="Register">
    </div>

</form>

<?php
// Display success details if all fields pass validation
if ($_SERVER["REQUEST_METHOD"] == "POST" && 
    empty($nameErr) && 
    empty($ageErr) && 
    empty($emailErr) && 
    empty($membershipErr) && 
    empty($departmentErr) && 
    empty($contactErr)) {
    
    echo "<div class='success'>";
    echo "<h3>Registration Successful!</h3>";
    echo "<strong>Student Name:</strong> " . htmlspecialchars($name) . "<br>";
    echo "<strong>Student Age:</strong> " . htmlspecialchars($age) . "<br>";
    echo "<strong>University Email:</strong> " . htmlspecialchars($email) . "<br>";
    echo "<strong>Membership Type:</strong> " . htmlspecialchars($membership) . "<br>";
    echo "<strong>Department:</strong> " . htmlspecialchars($department) . "<br>";
    echo "<strong>Contact Number:</strong> " . htmlspecialchars($contact) . "<br>";
    echo "</div>";
}
?>

</body>
</html>