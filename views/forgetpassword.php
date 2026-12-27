<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | Reset Password</title>
   
    <link rel="stylesheet" href="forgetpassword.css">
</head>
<body>
 
    <div class="auth-page">
 
        <!-- ========== Bam pash: welcome panel ========== -->
        <section class="auth-left">
            <a href="index.php" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo">
                <strong>Foodie<span>Rest</span></strong>
            </a>
            <h1>Forgot your<br>password?</h1>
            <p>No problem. Reset it in a minute.</p>
            <ul class="feature-list">
                <li><span class="icon">🥗</span> Fresh Ingredients</li>
                <li><span class="icon">⚡</span> Fast Service</li>
                <li><span class="icon">😋</span> Great Taste</li>
            </ul>
        </section>
 
        <!-- ========== Dan pash: form ========== -->
        <section class="auth-right">
            <div class="auth-card">
                <h2>Reset Password</h2>
                <p class="sub">Enter your email and phone number to set a new password</p>
 
                <form method="post" action="forgetpassword.php" onsubmit="return validateForgot()" novalidate>

                    <?php require "views/message.php"; ?>

                    <div class="form-group">
                        <label for="role">Your Role</label>
                        <select id="role" name="role" required>
                            <option value="customer" <?php if ($role == "customer") echo "selected"; ?>>Customer</option>
                            <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>Admin</option>
                            <option value="kitchen" <?php if ($role == "kitchen") echo "selected"; ?>>Kitchen Staff</option>
                        </select>
                    </div>
 
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
 
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" value="<?php echo htmlspecialchars($phone); ?>" required>
                    </div>
 
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword" placeholder="Min 6 characters" minlength="6" required>
                    </div>
 
                    <input type="submit" value="Reset Password" class="btn btn-primary btn-block">
                </form>
 
                <p class="auth-switch">
                    Remember your password? <a href="role.php">Back to login</a>
                </p>
            </div>
        </section>
 
    </div>
 
    <!-- ========== JavaScript ========== -->
    <script src="author.js"></script>
 
</body>
</html>
 