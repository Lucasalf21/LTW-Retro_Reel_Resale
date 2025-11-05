<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <title>RRR - Register</title>
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
<main class="signin_main">
    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            </div>
        </div>
    </section>

    <section class="signin_section">
        <div class="wrapper">
            <div class="signin_container">
                <p class="signin_header">CHECKOUT</p>
                <form name="checkout_form" action="/actions/process_order.action.php" method="post" enctype="multipart/form-data" class="signin_form">
                    <input
                        type="text"
                        name="name"
                        class="signin_input"
                        placeholder="Insert your Name"
                        required
                    />
                    <input
                        type="text"
                        name="address"
                        class="signin_input"
                        placeholder="Insert your Address"
                        required
                    />
                    <select
                        id="pay_method"
                        class="signin_input"
                        name="pay_method"
                        required
                    >
                        <option value="" disabled selected>Payment Method</option>
                        <option value="Card">Credit Card</option>
                        <option value="MBWay">MB Way</option>
                        <option value="PayPal">PayPal</option>
                    </select>
                    <div id="card_info" class="signin_form_names hidden">
                        <input type="text" name="card_number" class="signin_input" placeholder="Card Number" />
                        <input type="text" name="card_expiry" class="signin_input" placeholder="Expiry Date" />
                        <input type="text" name="card_cvc" class="signin_input" placeholder="CVC" />
                    </div>
                    <div id="mbway_info" class="signin_form_names hidden">
                        <input type="text" name="mbway_phone" class="signin_input" placeholder="Phone Number" />
                    </div>
                    <div id="paypal_info" class="signin_form_names hidden">
                        <input type="text" name="paypal_email" class="signin_input" placeholder="PayPal Email" />
                    </div>
                    <button class="signin_button" type="submit">Confirm Order</button>
                </form>
            </div>
        </div>
    </section>

    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            </div>
        </div>
    </section>
</main>
<script src="/js/checkout.js"></script>
</body>
</html>
