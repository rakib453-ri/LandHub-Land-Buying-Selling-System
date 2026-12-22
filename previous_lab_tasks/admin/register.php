<?php
$fullname = $email = $phone = $dob = $gender = $address = $terms = "";
$fullnameErr = $emailErr = $phoneErr = $dobErr = $genderErr = $addressErr = $termsErr = "";
$ok = false;

function test_input($data) {
    if (!is_string($data)) return "";
    return trim($data);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = test_input($_POST["fullname"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $phone = test_input($_POST["phone"] ?? "");
    $dob = test_input($_POST["dob"] ?? "");
    $gender = test_input($_POST["gender"] ?? "");
    $address = test_input($_POST["address"] ?? "");
    $terms = test_input($_POST["terms"] ?? "");

    if ($fullname === "") {
        $fullnameErr = "Enter a valid name (3–60 letters and spaces)";
    }
    elseif (!preg_match("/^[A-Za-z ]{3,60}$/D", $fullname)) {
        $fullnameErr = "Enter a valid name (3–60 letters and spaces)";
    }

    if ($email === "") {
        $emailErr = "Enter a valid email address";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Enter a valid email address";
    }

    if ($phone === "") {
        $phoneErr = "Enter an 11-digit phone number starting with 01";
    }
    elseif (!ctype_digit($phone) || strlen($phone) != 11 || !str_starts_with($phone, "01")) {
        $phoneErr = "Enter an 11-digit phone number starting with 01";
    }

    if ($dob === "") {
        $dobErr = "Select a valid date of birth";
    }
    elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/D", $dob) || !checkdate((int)substr($dob,5,2), (int)substr($dob,8,2), (int)substr($dob,0,4))) {
        $dobErr = "Select a valid date of birth";
    }
    elseif ($dob > date("Y-m-d", strtotime("-18 years"))) {
        $dobErr = "Admin must be at least 18 years old";
    }

    if ($gender === "") {
        $genderErr = "Select your gender";
    }
    elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderErr = "Select your gender";
    }

    if ($address === "") {
        $addressErr = "Address must contain at least 10 characters";
    }
    elseif (strlen($address) < 10) {
        $addressErr = "Address must contain at least 10 characters";
    }

    if ($terms === "") {
        $termsErr = "Accept Terms and Conditions";
    }
    elseif ($terms !== "yes") {
        $termsErr = "Accept Terms and Conditions";
    }
    $ok = !$fullnameErr && !$emailErr && !$phoneErr && !$dobErr && !$genderErr && !$addressErr && !$termsErr;
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>LandHub - Admin Registration</title><link rel="stylesheet" href="css/style.css"><script src="js/validation.js" defer></script></head><body><header><h1>LandHub</h1><p>Online Land Buying and Selling Management System</p></header><nav><a href="../commonui/index.html">Home</a><a href="../commonui/login.php">Login</a><a href="../admin/register.php">Admin</a><a href="../seller/register.php">Seller</a><a href="../buyer/register.php">Buyer</a><a href="../agent/register.php">Agent</a></nav><main><div class="form-container"><h2>Admin Registration</h2><form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" onsubmit="return validateForm()" onreset="clearMessage()" novalidate><div class="form-group"><label for="fullname">Full Name</label><input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>"><span class="error"><?php echo $fullnameErr; ?></span></div>
<div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><span class="error"><?php echo $emailErr; ?></span></div>
<div class="form-group"><label for="phone">Phone Number</label><input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>"><span class="error"><?php echo $phoneErr; ?></span></div>
<div class="form-group"><label for="dob">Date of Birth</label><input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>"><span class="error"><?php echo $dobErr; ?></span></div>
<div class="form-group">Gender<br><label><input type="radio" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>> Male</label> <label><input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>> Female</label> <label><input type="radio" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>> Other</label><span class="error"><?php echo $genderErr; ?></span></div><div class="form-group"><label for="address">Address</label><textarea id="address" name="address" rows="4"><?php echo htmlspecialchars($address); ?></textarea><span class="error"><?php echo $addressErr; ?></span></div><label><input type="checkbox" id="terms" name="terms" value="yes" <?php if ($terms == "yes") echo "checked"; ?>> I Agree to Terms and Conditions</label><span class="error"><?php echo $termsErr; ?></span><p id="message" role="status"></p><div class="buttons"><input type="submit" value="Confirm"><input type="button" value="Reset" onclick="window.location.href=window.location.pathname"></div></form><?php if ($ok) { echo '<p class="success">Registration validation successful!</p>'; } ?></div></main><footer>© 2026 LandHub. All Rights Reserved.</footer></body></html>