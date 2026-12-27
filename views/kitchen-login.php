<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodieRest | Kitchen Staff Login</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="kitchen-login.css">

</head>


<body>

    <div class="auth-page">


        <!-- LEFT PANEL -->

        <section class="auth-left">

            <a href="index.php" class="logo">

                <img src="images/logo.svg" alt="FoodieRest logo">

                <strong>Foodie<span>Rest</span></strong>

            </a>

            <h1>Welcome Back!</h1>

            <p>Login to continue</p>

            <ul class="feature-list">

                <li>
                    <span class="icon">🥗</span>
                    Fresh Ingredients
                </li>

                <li>
                    <span class="icon">⚡</span>
                    Fast Service
                </li>

                <li>
                    <span class="icon">😋</span>
                    Great Taste
                </li>

            </ul>

        </section>


        <!-- RIGHT PANEL -->

        <section class="auth-right">

            <div class="auth-card">

                <span class="role-pill">
                    Kitchen Staff
                </span>

                <h2>Kitchen Staff Login</h2>

                <p class="sub">
                    Login to see and prepare orders
                </p>


                <!-- LOGIN FORM -->

                <form method="post" action="kitchen-login.php" novalidate>


                    <!-- PHP MESSAGE -->

                    <?php require "views/message.php"; ?>


                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($email); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <!-- REMEMBER ME -->

                    <div class="remember-row">

                        <label class="check-label" for="remember">

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="yes"
                                <?php if ($email != "") echo "checked"; ?>
                            >

                            Remember me

                        </label>

                        <a href="forgetpassword.php">
                            Forgot password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <input
                        type="submit"
                        value="Login"
                        class="btn btn-primary btn-block"
                    >

                </form>


                <!-- REGISTER LINK -->

                <p class="auth-switch">

                    Don't have an account?

                    <a href="kitchen-register.php">
                        Register here
                    </a>

                </p>


                <!-- ROLE CHANGE -->

                <p class="auth-switch">

                    <a href="role.php">
                        Change role
                    </a>

                </p>

            </div>

        </section>

    </div>

</body>

</html>