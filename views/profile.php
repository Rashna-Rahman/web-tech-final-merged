<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | My Profile</title>
   <link rel="stylesheet" href="profile.css">
</head>
<body>
 
    <!-- ========== Customer navbar ========== -->
    <header class="navbar">
        <div class="container">
            <a href="customer-menu.php" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo">
                <strong>Foodie<span>Rest</span></strong>
            </a>
            <nav class="nav-links">
                <a href="customer-menu.php">Menu</a>
                <a href="my-order.php">My Orders</a>
                <a href="cart.php" class="cart-link">🛒 Cart (<span id="cartCount"><?php echo $cartCount; ?></span>)</a>
                <a href="profile.php" class="user-box">
                    <span class="avatar" id="avatarLetter"><?php echo htmlspecialchars(strtoupper(substr($customerName, 0, 1))); ?></span> <span id="userName">Hello, <?php echo htmlspecialchars($customerName); ?></span>
                </a>
                <a href="customer-logout.php">Logout</a>
            </nav>
        </div>
    </header>
 
    <main class="container">
        <h1 class="page-title">My Profile</h1>
 
        <div class="profile-layout">
 
            <!-- ========== Profile card ========== -->
            <section class="box profile-card">
                <div class="avatar" id="avatarBig"><?php echo htmlspecialchars(strtoupper(substr($customerName, 0, 1))); ?></div>
                <h2 id="profileName"><?php echo htmlspecialchars($customerName); ?></h2>
                <p id="profileEmail"><?php echo htmlspecialchars($email); ?></p>
                <p>Customer</p>
                <div class="profile-stats">
                    <div><strong id="totalOrders"><?php echo $totalOrders; ?></strong>Orders</div>
                    <div><strong id="deliveredOrders"><?php echo $deliveredOrders; ?></strong>Delivered</div>
                </div>
            </section>
 
            <!-- ========== Edit form ========== -->
            <section class="box">
                <form method="post" action="profile.php" onsubmit="return validateProfile()" novalidate>

                    <?php require "views/message.php"; ?>

                    <fieldset>
                        <legend>Edit Profile</legend>
 
                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>" required>
                        </div>
 
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                                <p class="hint">Email cannot be changed.</p>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" pattern="01[0-9]{9}" value="<?php echo htmlspecialchars($phone); ?>" required>
                            </div>
                        </div>
 
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($address); ?></textarea>
                        </div>
                    </fieldset>
 
                    <div class="form-buttons">
                        <input type="submit" value="Save Changes" class="btn btn-primary">
                        <a href="customer-menu.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </section>
 
        </div>
    </main>
 
    <footer class="footer">
        <p>&copy; 2026 FoodieRest Restaurant Management System. All rights reserved.</p>
    </footer>
 
    <!-- ========== JavaScript ========== -->
    <script src="customerp.js"></script>
 
</body>
</html>
 