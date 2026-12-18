<?php require "../control/register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LandHub - Registration</title>
<link rel="stylesheet" href="../css/style.css">
<script src="../js/validation.js" defer>
</script>
</head>

<body>

<header>
<h1>LandHub</h1>
<p>Online Land Buying and Selling Management System</p>
</header>

<nav>
<a href="home.php">Home</a><a href="login.php?role=<?php echo e($role); ?>">Login</a>
</nav>

<main>
<div class="form-container">

<h2><?php echo ucfirst(e($role)); ?> Registration</h2>
<p class="error"><?php echo e($formErr); ?></p>
<?php if (!$closed): ?>

<form method="post" action="register.php?role=<?php echo e($role); ?>" onsubmit="return validateForm()" onreset="clearMessage()" novalidate>

<div class="form-group">
<label for="fullname">Full Name</label>
<input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($name); ?>">
<span class="error">
<?php echo $nameErr; ?>
</span>
</div>

<div class="form-group">
<label for="email">Email</label>
<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
<span class="error">
<?php echo $emailErr; ?>
</span>
</div>

<?php tokenField(); ?>
<div class="form-group">
<label for="password">Password</label>
<input type="password" id="password" name="password">
<span class="error"><?php echo e($passwordErr); ?></span>
</div>
<div class="form-group">
<label for="phone">Phone Number</label>
<input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
<span class="error">
<?php echo $phoneErr; ?>
</span>
</div>

<div class="form-group">
<label for="dob">Date of Birth</label>
<input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
<span class="error">
<?php echo $dobErr; ?>
</span>
</div>

<div class="form-group">Gender<br>

<label>
<input type="radio" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>> Male</label> 

<label>
<input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>> Female</label> 

<label>
<input type="radio" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>> Other</label>

<span class="error">
<?php echo $genderErr; ?>
</span>
</div>

<div class="form-group">
<label for="address">Address</label>
<textarea id="address" name="address" rows="4"><?php echo htmlspecialchars($address); ?></textarea>
<span class="error">
<?php echo $addressErr; ?>
</span>
</div>

<label>
<input type="checkbox" id="terms" name="terms" value="yes" <?php if ($terms == "yes") echo "checked"; ?>> I Agree to Terms and Conditions</label>

<span class="error">
<?php echo $termsErr; ?>
</span>

<p id="message" role="status">
</p>

<div class="buttons">
<input type="submit" value="Confirm">
<input type="button" value="Reset" onclick="window.location.href=window.location.href">
</div>

</form>
<?php endif; ?>



</div>
</main>



</body>
</html>
