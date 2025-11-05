<?php
declare(strict_types=1);
require_once '../../database/connection.db.php';
require_once '../../database/item.class.php';
require_once '../../database/session.class.php';
require_once '../../database/chat.class.php';

$session = new Session();
$db = getDatabaseConnection();
$userId = $session->getId();

if (!$session->isLoggedIn()) {
    header('Location: ../login_register/login.php');
    exit();
}

if (isset($_GET['id_item'])) {
    $item = Item::getItem($db, $_GET['id_item']);
} else {
    header('Location: ../main_page/index.php');
    exit();
}
$id_seller = $item['id_seller'];
$seller = Item::getSeller($db, $id_seller);

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$chat = new Chat($item['id_item'], (int) $userId, (int) $id_seller, date('d-m-Y H:i:s'));
$chat_id = $chat->getChatId();
$messages = Chat::getMessage($db, $chat_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Item</title>
    <link rel="stylesheet" href="../../styles/style.css" />
</head>
<body>
<main class="item_main">
    <section class="header_sector">
        <div class="wrapper header">
            <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
        </div>
    </section>
    <section class="items_section">
        <div class="wrapper">
            <div class="item_container">
                <figure class="item_picture">
                    <img
                            class="item_image"
                            src="/img/items/<?php echo htmlspecialchars($item['photo']) ?>"
                            alt=""
                    />
                </figure>
                <div class="item_info">
                    <p class="item_name"><?php echo htmlspecialchars($item['name_']) ?>-<?php echo htmlspecialchars($item['category']) ?></p>
                    <?php if ($item['sold']) { ?>
                        <p class="sell_card_price">Sold</p>
                    <?php } else{ ?>
                        <p class="sell_card_price"><?php echo htmlspecialchars(number_format($item['price'], 2)) ?>€</p>
                    <?php } ?>
                    <p class="item_condition"><?php echo htmlspecialchars($item['year_item'] . "") ?>-<?php echo htmlspecialchars($item['condition']) ?></p>
                    <p class="item_seller">Sold by: <?php echo htmlspecialchars($seller['user_name']) ?></p>
                </div>
                <div class="chat_container">
                    <div class="chat_message_container">
                        <?php foreach ($messages as $message) { ?>
                            <p class="chat_person"><?php
                                $query = "SELECT user_name FROM User WHERE id_user = :id";
                                $stmt = $db->prepare($query);
                                $stmt->bindParam(':id', $message['sender_id']);
                                $stmt->execute();
                                $sender = $stmt->fetch(PDO::FETCH_ASSOC);
                                echo htmlspecialchars($sender['user_name']) ?>
                            </p>
                            <p class="chat_paragraph"><?php echo htmlspecialchars($message['content']) ?></p>
                            <div class="chat_divisor"></div>
                        <?php } ?>
                    </div>
                    <form action="/actions/sendMessages.php" method="post" class="chat_form">
                        <input type="hidden" name="chat_id" value="<?php echo htmlspecialchars($chat_id . "") ?>">
                        <input type="hidden" name="sender_id" value="<?php echo htmlspecialchars($userId . "") ?>">
                        <input type="text" name="content" class="chat_input" placeholder="Type a message">
                        <button type="submit" class="chat_button">Send</button>
                </div>
                <?php if ($item['id_seller'] === $session->getId()) { ?>
                    <?php if (!$item['sold']) { ?>
                        <a href="/templates/item/edit_item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button">EDIT</a>
                    <?php } ?>
                    <a href="/actions/delete_item.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button_delete">DELETE</a>
                <?php } else { ?>
                    <?php if (Item::isInWishlist($db, $session->getId(), $item['id_item'])) { ?>
                        <a href="/actions/remove_from_wishlist.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button">REMOVE FROM WISHLIST</a>
                    <?php } else { ?>
                        <a href="/actions/add_to_wishlist.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button">ADD TO WISHLIST</a>
                    <?php } ?>
                    <?php if (Item::isInShoppingCart($db, $session->getId(), $item['id_item'])) { ?>
                        <a href="/actions/remove_from_cart.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button">REMOVE FROM CART</a>
                    <?php } else { ?>
                        <?php if (!$item['sold']) { ?>
                                <a href="/actions/add_to_cart.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button">ADD TO CART</a>
                        <?php } ?>
                    <?php } ?>
                    <?php if ($user['isAdmin']){ ?>
                        <a href="/actions/delete_item.action.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_button_delete">DELETE</a>
                    <?php } ?>
                <?php } ?>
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
<script src="../../js/chat.js"></script>
</body>
</html>
