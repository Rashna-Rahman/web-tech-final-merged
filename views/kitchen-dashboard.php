<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodieRest Kitchen | Today's Orders</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="kitchen-dashboard.css">

</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <div class="container">

            <a href="kitchen-dashboard.php" class="logo">

                <img src="images/logo.svg" alt="FoodieRest logo">

                <strong>Foodie<span>Rest</span></strong>

            </a>

            <nav class="nav-links">

                <a href="kitchen-dashboard.php" class="active">
                    Orders
                </a>

                <span class="user-box">

                    <span class="avatar" id="avatarLetter">
                        <?php echo htmlspecialchars($avatarLetter); ?>
                    </span>

                    <span id="userName">
                        Hello, <?php echo htmlspecialchars($staffName); ?>
                    </span>

                </span>

                <a href="kitchen-logout.php">
                    Logout
                </a>

            </nav>

        </div>

    </header>


    <!-- MAIN CONTENT -->

    <main class="container">

        <h1 class="page-title">
            Today's Orders
        </h1>

        <p class="page-subtitle">
            Kitchen staff update the status from Pending to Preparing, then to Ready.
        </p>


        <?php require "views/message.php"; ?>

        <!-- ORDER SUMMARY -->

        <section class="kitchen-summary">

            <div class="k-box k-pending">

                <strong id="pendingCount">
                    <?php echo $pendingCount; ?>
                </strong>

                <span>Pending</span>

            </div>


            <div class="k-box k-preparing">

                <strong id="preparingCount">
                    <?php echo $preparingCount; ?>
                </strong>

                <span>Preparing</span>

            </div>


            <div class="k-box k-ready">

                <strong id="readyCount">
                    <?php echo $readyCount; ?>
                </strong>

                <span>Ready for delivery</span>

            </div>

        </section>


        <!-- ORDER TABLE -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>Order ID</th>

                        <th>Customer</th>

                        <th>Items &amp; Quantity</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody id="kitchenRows">

                    <?php if (count($orders) == 0) { ?>
                        <tr><td colspan="5">No orders to prepare right now.</td></tr>
                    <?php } ?>

                    <?php foreach ($orders as $order) { ?>

                        <tr>

                            <td>#<?php echo $order["id"]; ?></td>

                            <td><?php echo htmlspecialchars($order["full_name"] ?? "Deleted customer"); ?></td>

                            <td>
                                <?php foreach ($order["items"] as $item) { ?>
                                    <?php echo htmlspecialchars($item["food_name"]); ?> x <?php echo $item["qty"]; ?><br>
                                <?php } ?>
                                <?php if ($order["note"] != "") { ?>
                                    <small>Note: <?php echo htmlspecialchars($order["note"]); ?></small>
                                <?php } ?>
                            </td>

                            <td><?php echo htmlspecialchars($order["status"]); ?></td>

                            <td>
                                <!-- the button sends the order id to PHP -->
                                <?php if ($order["status"] == "Pending") { ?>
                                    <form method="post" action="kitchen-dashboard.php">
                                        <input type="hidden" name="start_id" value="<?php echo $order["id"]; ?>">
                                        <button type="submit" class="btn btn-primary btn-small">Start Preparing</button>
                                    </form>
                                <?php } elseif ($order["status"] == "Preparing") { ?>
                                    <form method="post" action="kitchen-dashboard.php">
                                        <input type="hidden" name="ready_id" value="<?php echo $order["id"]; ?>">
                                        <button type="submit" class="btn btn-primary btn-small">Mark Ready</button>
                                    </form>
                                <?php } else { ?>
                                    <span>Waiting for admin</span>
                                <?php } ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>


        <p class="kitchen-note">
            Delivered orders are removed from this list.
            The admin marks an order Delivered after it is Ready.
        </p>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <p>
            &copy; 2026 FoodieRest Restaurant Management System.
            All rights reserved.
        </p>

    </footer>

</body>

</html>