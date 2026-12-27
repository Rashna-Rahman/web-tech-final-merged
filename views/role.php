<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | Select Your Role</title>
<link rel="stylesheet" href="role.css">
   
</head>
<body>
 
    <div class="auth-page">
 
        <!-- ========== Bam pash: welcome panel ========== -->
        <section class="auth-left">
            <a href="index.php" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo">
                <strong>Foodie<span>Rest</span></strong>
            </a>
            <h1>Welcome to<br>FoodieRest</h1>
            <p>Delicious food, happy people</p>
            <ul class="feature-list">
                <li><span class="icon">🥗</span> Fresh Ingredients</li>
                <li><span class="icon">⚡</span> Fast Service</li>
                <li><span class="icon">😋</span> Great Taste</li>
            </ul>
        </section>
 
        <!-- ========== Dan pash: form ========== -->
        <section class="auth-right">
            <div class="auth-card">
                <h2>Select Your Role</h2>
                <p class="sub">Choose how you want to use FoodieRest</p>
 
                <div class="role-option">
                    <div class="role-icon icon-customer">👤</div>
                    <div class="role-text">
                        <h3>Customer</h3>
                        <p>Order your favourite food</p>
                    </div>
                    <div class="role-actions">
                        <a href="customer-login.php" class="btn btn-primary btn-small">Login</a>
                        <a href="customer-register.php" class="btn btn-outline btn-small">Register</a>
                    </div>
                </div>
 
                <div class="role-option">
                    <div class="role-icon icon-admin">🛠️</div>
                    <div class="role-text">
                        <h3>Admin</h3>
                        <p>Manage menu and orders</p>
                    </div>
                    <div class="role-actions">
                        <a href="admin-login.php" class="btn btn-primary btn-small">Login</a>
                        <a href="admin-registration.php" class="btn btn-outline btn-small">Register</a>
                    </div>
                </div>
 
                <div class="role-option">
                    <div class="role-icon icon-kitchen">👨‍🍳</div>
                    <div class="role-text">
                        <h3>Kitchen Staff</h3>
                        <p>Prepare and update orders</p>
                    </div>
                    <div class="role-actions">
                        <a href="kitchen-login.php" class="btn btn-primary btn-small">Login</a>
                        <a href="kitchen-register.php" class="btn btn-outline btn-small">Register</a>
                    </div>
                </div>
 
                <a href="index.php" class="back-home">&larr; Back to Home</a>
            </div>
        </section>
 
    </div>
 
</body>
</html>