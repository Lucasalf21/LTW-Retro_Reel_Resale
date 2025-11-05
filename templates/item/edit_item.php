<?php

require_once '../../database/connection.db.php';
require_once '../../database/item.class.php';

$db = getDatabaseConnection();
$item = Item::getItem($db, $_GET['id_item']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <title>Be a Seller</title>
</head>
<body>
<main class="seller_main">
    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            </div>
        </div>
    </section>

    <section class="seller_section">
        <div class="wrapper">
            <div class="seller_container">
                <p class="seller_header">Edit Item</p>
                <form action="/actions/edit_item.action.php?id_item=<?php echo $_GET['id_item'] ?>" method="post" enctype="multipart/form-data">
                    <div class="seller_grid">
                        <input
                                type="file"
                                class="seller_input file"
                                name="item_photo"
                                accept="image/png,image/jpeg"
                                placeholder="Change Photo"
                        />
                        <select
                                class="seller_input item2"
                                name="category"
                        >
                            <option value="" disabled selected><?php echo htmlspecialchars($item['category']) ?></option>
                            <option value="CD">CD</option>
                            <option value="Vinyl">Vinyl</option>
                            <option value="Equipment">Equipment</option>
                        </select>
                        <input
                                type="text"
                                class="seller_input item3"
                                name="price"
                                placeholder="<?php echo htmlspecialchars(number_format($item['price'], 2)) ?>"
                        />
                        <input
                                type="text"
                                class="seller_input item4"
                                name="name_"
                                placeholder="<?php echo htmlspecialchars($item['name_']) ?>"
                        />
                        <input
                                type="text"
                                class="seller_input item5"
                                name="condition"
                                placeholder="<?php echo htmlspecialchars($item['condition']) ?>"
                        />
                        <input
                                type="text"
                                class="seller_input item6"
                                name="year_item"
                                placeholder="<?php echo htmlspecialchars($item['year_item']) ?>"
                        />
                        <button class="seller_button item7">Submit</button>
                    </div>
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
</body>
</html>
