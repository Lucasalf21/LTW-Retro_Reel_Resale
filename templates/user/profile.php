<?php
declare(strict_types = 1);
require_once('../../database/connection.db.php');
require_once('../../database/session.class.php');

$session = new Session();
$db = getDatabaseConnection();

if (!$session->isLoggedIn()) {
    header('Location: ../login_register/login.php');
}

$userId = $_GET['id_user'] ?? $session->getId();

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT * FROM Item WHERE id_seller = :id";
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
    <title>RRR - Profile</title>
    <link rel="stylesheet" href="../../styles/style.css" />
</head>
<body>
<main class="buyer_main">
    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            </div>
        </div>
    </section>
    <section>
        <div class="wrapper profile_wrapper">
            <div class="profile_header">
                <figure class="profile_picture">
                    <img src="/img/profile_pics/<?php echo htmlspecialchars($user['profile_image'])?>" alt="" class="profile_image">
                </figure>
                <p class="profile_name"><?php echo htmlspecialchars($user['user_name']); ?>
                <?php if ($user['isAdmin']) { ?>
                    <span class="profile_admin">(Admin)</span>
                <?php } ?>
                </p>
            </div>
            <div class="profile_info">
                <?php if($userId == $session->getId()){ ?>
                    <a href="shopping_cart.php" class="profile_button">Shopping Cart</a>
                <?php } else{ ?>
                    <p class="camouflage">Hidden</p>
                <?php } ?>

                <div class="profile_info_container">
                    <div class="profile_info_stats">
                        <p class="profile_info_paragraph"><span class="profile_info_span">Name: </span> <?php echo htmlspecialchars($user['name']); ?></p>
                        <p class="profile_info_paragraph"><span class="profile_info_span">Username: </span> <?php echo htmlspecialchars($user['user_name']); ?></p>
                            <p class="profile_info_paragraph"><span class="profile_info_span">Email: </span> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="profile_buttons_container">
                        <?php if($userId != $session->getId()){ ?>
                                <?php if(!$user['isAdmin']){ ?>
                                    <a href="/actions/promote_admin.action.php?id_user=<?php echo htmlspecialchars($userId)?>" class="profile_info_button">Promote to Admin</a>
                                <?php } ?>
                        <?php } else{ ?>
                            <a href="edit_profile.php" class="profile_info_button">Edit Profile</a>
                            <?php if (empty($items)) { ?>
                                <a href="be_a_seller.php" class="profile_info_button">Be a Seller</a>
                            <?php } else {?>
                                <a href="be_a_seller.php" class="profile_info_button">Sell Item</a>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <?php if($userId == $session->getId()){ ?>
                        <a href="/actions/logout.action.php" class="profile_info_button">Log Out</a>
                        <a href="/actions/delete_user.action.php?id_user=<?php echo htmlspecialchars($userId)?>" class="item_button_delete">Delete account</a>
                    <?php } ?>
                    <?php if (!$user['isAdmin'] && $userId != $session->getId()) { ?>
                        <a href="/actions/delete_user.action.php?id_user=<?php echo htmlspecialchars($userId)?>" class="item_button_delete">Ban User</a>
                    <?php } ?>
                </div>
                <?php if($userId == $session->getId()){ ?>
                    <a href="wish_list.php" class="profile_button">Wish List</a>
                <?php } else{ ?>
                    <p class="camouflage">Hidden</p>
                <?php } ?>
            </div>
        </div>
    </section>

    <?php if (!empty($items)){ ?>
    <section class="sell_section">
        <div class="sell_wrapper wrapper">
            <div class="sell_divider_profile">
                <div class="sell_divider_profile_line"></div>
                <?php if ($userId === $session->getId()){ ?>
                    <p class="sell_divider_profile_paragraph">Your items</p>
                <?php } else{ ?>
                    <p class="sell_divider_profile_paragraph"><?php echo htmlspecialchars($user['user_name']) ?>'s items</p>
                <?php } ?>
                <div class="sell_divider_line"></div>
            </div>
            <div class="sell_grid">
                <?php foreach ($items as $item) { ?>
                    <div class="sell_grid_card">
                        <a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>">
                        <figure class="sell_card_figure">
                            <img src="../../img/items/<?php echo htmlspecialchars($item['photo'])?>" alt="" class="sell_card_image">
                        </figure>
                        </a>
                        <div class="sell_card_info">
                            <a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="sell_card_album"><?php echo htmlspecialchars($item['name_']) ?></a>
                            <?php if ($item['sold']) { ?>
                                <p class="sell_card_price">Sold</p>
                            <?php } else{ ?>
                                <p class="sell_card_price"><?php echo htmlspecialchars(number_format($item['price'], 2)) ?>€</p>
                            <?php } ?>
                            <p class="sell_card_condition"><?php echo htmlspecialchars($item['year_item'] . "") ?>-<?php echo htmlspecialchars($item['condition']) ?></p>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
    <?php } ?>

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
</body>
</html>