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

$query = "SELECT * FROM WishList WHERE user_id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Wish list</title>
    <link rel="stylesheet" href="../../styles/style.css" />
</head>
<body>

<main class="wish_list_main">
    <section class="header_sector">
        <div class="wrapper header">
            <a class="header_paragraph" href="../../index.php">RRR.</a>
            <a class="header_paragraph" href="../../index.php">RRR.</a>
            <a class="header_paragraph" href="../../index.php">RRR.</a>
        </div>
    </section>

    <section class="wished_items_section">
        <div class="wrapper">
            <div class="profile_header">
                <figure class="profile_picture">
                    <img src="/img/profile_pics/<?php echo htmlspecialchars($user['profile_image']) ?>" alt="" class="profile_image" />
                </figure>
                <p class="profile_name"><?php echo htmlspecialchars($user['user_name']) ?></p>
            </div>
            <div class="wished_items_container">
                <p class="wished_items_header">Your Wishes!</p>
                <?php if (empty($items)) { ?>
                    <p class="no_wished_items">You have no wished items!</p>
                <?php } ?>
                <div class="wished_items_grid">
                    <?php foreach ($items as $item) {
                        $item = Item::getItem($db, $item['item_id'])?>
                        <div class="wished_item">
                            <a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>">
                            <figure class="wished_item_picture">
                                <img
                                        class="wished_item_image"
                                        src="/img/items/<?php echo htmlspecialchars($item['photo']) ?>"
                                        alt=""
                                />
                            </figure>
                            </a>
                            <div class="wished_item_info">
                                <a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="item_name"><?php echo htmlspecialchars($item['name_']) ?>-<?php echo htmlspecialchars($item['category']) ?></a>
                                <?php if ($item['sold']) { ?>
                                    <p class="item_price">Sold</p>
                                <?php } else { ?>
                                    <p class="item_price"><?php echo htmlspecialchars(number_format($item['price'], 2)) ?>€</p>
                                <?php } ?>
                                <p class="item_condition"><?php echo htmlspecialchars($item['year_item'] . "") ?>-<?php echo htmlspecialchars($item['condition']) ?></p>
                                <p class="item_seller">Sold by: <?php echo htmlspecialchars($user['user_name']) ?></p>
                            </div>
                        </div>
                      <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../../index.php">RRR.</a>
                <a class="header_paragraph" href="../../index.php">RRR.</a>
                <a class="header_paragraph" href="../../index.php">RRR.</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
