<?php
declare(strict_types = 1);
require_once('../../database/connection.db.php');
require_once('../../database/session.class.php');
require_once('../../database/item.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: ../login_register/login.php');
}

$userId = $session->getId();

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT * FROM ShoppingCart WHERE user_id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPrice = 0;
$address = $_GET['address'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>order_proof</title>
    <link rel="stylesheet" href="../../styles/style.css" />
</head>
<body>
<main class="order_proof_main">
    <section class="header_sector">
        <div class="wrapper header">
            <a class="header_paragraph" href="">RRR.</a>
            <a class="header_paragraph" href="">RRR.</a>
            <a class="header_paragraph" href="">RRR.</a>
        </div>
    </section>
    <section class="order_proof_section">
        <div class="wrapper">
            <div class="order_proof_container">
                <p class="order_proof_header">Order Confirmed!</p>
                <p class="order_proof_paragraph">We’ve received your order and are working to get that delivered to you.</p>
                <div class="order_details_container">
                    <div class="order_details_header">
                        <p class="order_details_paragraph">Order Summary</p>
                        <div class="order_details_box">
                            <p class="order_details_box_paragraph">Product</p>
                            <p class="order_details_box_paragraph">Price</p>
                        </div>
                    </div>
                    <div class="order_details_hero_container">
                        <?php foreach ($items as $item) {
                            $item = Item::getItem($db, $item['item_id']);
                            $totalPrice += $item['price']; ?>
                            <div class="order_details_description">
                                <figure class="order_proof_picture">
                                    <img
                                        class="order_proof_image"
                                        src="/img/items/<?php echo htmlspecialchars($item['photo'])?>"
                                        alt=""
                                    />
                                </figure>
                                <div class="order_proof_info">
                                    <p class="order_proof_name"><?php echo htmlspecialchars($item['name_'])?></p>
                                    <p class="order_proof_year"><?php echo htmlspecialchars($item['year_item'] . "") ?>-<?php echo htmlspecialchars($item['condition']) ?></p>
                                </div>
                            </div>
                            <p class="order_price"><?php echo htmlspecialchars(number_format($item['price'], 2)) ?>€</p>
                        <?php } ?>
                    </div>
                </div>
                <div class="order_proof_line"></div>
                <div class="order_proof_conclusion">
                    <div class="order_proof_conclusion_address">
                        <p class="order_proof_conclusion_address_paragraph">Delivery Address</p>
                        <p class="order_proof_conclusion_address_paragraph"><?php echo htmlspecialchars($address) ?></p>
                    </div>
                    <div class="order_proof_conclusion_price">
                        <p class="order_proof_conclusion_price_paragraph">Total</p>
                        <p class="order_proof_conclusion_price_paragraph"><?php echo htmlspecialchars(number_format($totalPrice, 2)) ?></p>
                    </div>
                </div>
                <a href="/actions/finish_order.action.php" class="main_button">RETURN TO MAIN PAGE</a>
            </div>
        </div>
    </section>

    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="">RRR.</a>
                <a class="header_paragraph" href="">RRR.</a>
                <a class="header_paragraph" href="">RRR.</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>