<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>FoodieRest | Kitchen Staff Registration</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    />

    <link rel="stylesheet" href="kitchen-register.css" />
</head>

<body>

    <div class="auth-page">

        <!-- Left Side: Welcome Panel -->
        <section class="auth-left">

            <a href="index.php" class="logo">
                <img src="images/logo.svg" alt="FoodieRest logo" />
                <strong>Foodie<span>Rest</span></strong>
            </a>

            <h1>Join<br />FoodieRest</h1>

            <p>Create a staff account to manage cooking</p>

            <ul class="feature-list">
                <li><span class="icon">🥗</span> Fresh Ingredients</li>
                <li><span class="icon">⚡</span> Fast Service</li>
                <li><span class="icon">😋</span> Great Taste</li>
            </ul>

        </section>


        <!-- Right Side: Registration Form -->
        <section class="auth-right">

            <div class="auth-card">

                <span class="role-pill">Kitchen Staff</span>

                <h2>Kitchen Staff Registration</h2>

                <p class="sub">Fill in the form to create your account</p>


                <form
                    method="POST"
                    action="kitchen-register.php"
                    onsubmit="return validateRegister('kitchen');"
                    novalidate
                >

                    <!-- PHP Message -->
                    <?php require "views/message.php"; ?>


                    <!-- Personal Information -->
                    <fieldset>

                        <legend>Personal Information</legend>

                        <!-- Full Name -->
                        <div class="form-group">

                            <label for="fullName">Full Name</label>

                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                placeholder="Enter your name"
                                value="<?php echo htmlspecialchars($fullName); ?>"
                                required
                            />

                        </div>


                        <!-- Email and Phone -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="email">Email</label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="Enter your email"
                                    value="<?php echo htmlspecialchars($email); ?>"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="phone">Phone Number</label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    placeholder="01XXXXXXXXX"
                                    pattern="01[0-9]{9}"
                                    value="<?php echo htmlspecialchars($phone); ?>"
                                    required
                                />

                            </div>

                        </div>


                        <!-- Gender -->
                        <div class="form-group">

                            <label>Gender</label>

                            <div class="option-group">

                                <label for="male">

                                    <input
                                        type="radio"
                                        id="male"
                                        name="gender"
                                        value="Male"
                                        <?php if ($gender == "Male") echo "checked"; ?>
                                    />

                                    Male

                                </label>


                                <label for="female">

                                    <input
                                        type="radio"
                                        id="female"
                                        name="gender"
                                        value="Female"
                                        <?php if ($gender == "Female") echo "checked"; ?>
                                    />

                                    Female

                                </label>


                                <label for="other">

                                    <input
                                        type="radio"
                                        id="other"
                                        name="gender"
                                        value="Other"
                                        <?php if ($gender == "Other") echo "checked"; ?>
                                    />

                                    Other

                                </label>

                            </div>

                        </div>

                    </fieldset>


                    <!-- Account Information -->
                    <fieldset>

                        <legend>Account Information</legend>


                        <!-- Employee ID and Work Shift -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="employeeId">Employee ID</label>

                                <input
                                    type="text"
                                    id="employeeId"
                                    name="employeeId"
                                    placeholder="e.g. KS-1024"
                                    value="<?php echo htmlspecialchars($employeeId); ?>"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="shift">Work Shift</label>

                                <select id="shift" name="shift" required>

                                    <option value="">-- Select shift --</option>

                                    <option
                                        value="morning"
                                        <?php if ($shift == "morning") echo "selected"; ?>
                                    >
                                        Morning (8 AM - 4 PM)
                                    </option>

                                    <option
                                        value="evening"
                                        <?php if ($shift == "evening") echo "selected"; ?>
                                    >
                                        Evening (4 PM - 12 AM)
                                    </option>

                                </select>

                            </div>

                        </div>


                        <!-- Password and Confirm Password -->
                        <div class="form-row">

                            <div class="form-group">

                                <label for="password">Password</label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Min 6 characters"
                                    minlength="6"
                                    required
                                />

                            </div>


                            <div class="form-group">

                                <label for="confirmPassword">Confirm Password</label>

                                <input
                                    type="password"
                                    id="confirmPassword"
                                    name="confirmPassword"
                                    placeholder="Type again"
                                    minlength="6"
                                    required
                                />

                            </div>

                        </div>


                        <!-- Terms and Conditions -->
                        <label class="check-label" for="agree">

                            <input
                                type="checkbox"
                                id="agree"
                                name="agree"
                                value="yes"
                                <?php if ($agree) echo "checked"; ?>
                                required
                            />

                            I agree to the terms and conditions

                        </label>

                    </fieldset>


                    <!-- Form Buttons -->
                    <div class="form-buttons">

                        <input
                            type="submit"
                            value="Register"
                            class="btn btn-primary"
                        />

                        <input
                            type="reset"
                            value="Reset"
                            class="btn btn-outline"
                        />

                    </div>

                </form>


                <!-- Login Link -->
                <p class="auth-switch">
                    Already have an account?
                    <a href="kitchen-login.php">Login here</a>
                </p>

            </div>

        </section>

    </div>


    <!-- JavaScript -->
    <script src="kitchen-register.js"></script>

</body>

</html>