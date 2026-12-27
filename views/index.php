<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieRest | Home</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
 
    <!-- ========== Navbar (login er age) ========== -->
    <header class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo">
                <strong>Foodie<span>Rest</span></strong>
            </a>
            <nav class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="#popular">Menu</a>
                <a href="about.php">About</a>
                <a href="role.php" class="btn btn-primary btn-small">Login</a>
            </nav>
        </div>
    </header>
 
    <!-- ========== Hero section ========== -->
    <section class="hero">
        <div>
            <h1>Good Food<br>Brings People Together</h1>
            <p>Fresh food, great taste, happy moments</p>
            <a href="role.php" class="btn btn-primary">Order Now</a>
        </div>
    </section>
 
    <main class="container">
 
        <!-- ========== Popular dishes ========== -->
        <section class="section" id="popular">
            <div class="section-head">
                <h2>Our Popular Dishes</h2>
                <a href="role.php">View full menu</a>
            </div>
 
            <div class="food-grid" id="popularList">
                <!-- Food cards come from the database (Food model) -->
                <?php foreach ($popularFoods as $food) { ?>
                    <div class="food-card">
                        <img src="images/<?php echo htmlspecialchars($food["image"]); ?>" alt="<?php echo htmlspecialchars($food["food_name"]); ?>">
                        <div class="food-info">
                            <h3><?php echo htmlspecialchars($food["food_name"]); ?></h3>
                            <p class="desc"><?php echo htmlspecialchars($food["description"]); ?></p>
                            <div class="food-bottom">
                                <span class="price">Tk <?php echo $food["price"]; ?></span>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
 
        <!-- ========== Why choose us ========== -->
        <section class="section">
            <div class="section-head">
                <h2>Why Choose FoodieRest</h2>
            </div>
 
            <div class="why-grid">
                <div class="why-item">
                    <div class="why-icon">🥗</div>
                    <h3>Fresh Ingredients</h3>
                    <p>We cook every order with fresh vegetables and meat bought daily.</p>
                </div>
                <div class="why-item">
                    <div class="why-icon">⏱️</div>
                    <h3>Fast Service</h3>
                    <p>Track your order from the kitchen to your table in real time.</p>
                </div>
                <div class="why-item">
                    <div class="why-icon">😋</div>
                    <h3>Great Taste</h3>
                    <p>Burgers, pizza, biryani and desserts made by experienced chefs.</p>
                </div>
            </div>
        </section>
 
    </main>
 
    <!-- ========== Footer ========== -->
    <footer class="footer">
        <p>&copy; 2026 FoodieRest Restaurant Management System. All rights reserved.</p>
    </footer>
 
</body>
</html>