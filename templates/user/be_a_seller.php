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
                <p class="seller_header">List an Item</p>
                <form action="/actions/sell_item.action.php" method="post" enctype="multipart/form-data">
                    <div class="seller_grid">
                        <input
                                type="file"
                                class="seller_input file"
                                name="item_photo"
                                accept="image/png,image/jpeg"
                                placeholder="Add Photo"
                                required
                        />
                        <select
                                class="seller_input item2"
                                name="category"
                                required
                        >
                            <option value="" disabled selected>Select Category</option>
                            <option value="CD">CD</option>
                            <option value="Vinyl">Vinyl</option>
                            <option value="Equipment">Equipment</option>
                        </select>
                        <input
                                type="text"
                                class="seller_input item3"
                                name="price"
                                placeholder="Price"
                                required
                        />
                        <input
                                type="text"
                                class="seller_input item4"
                                name="name_"
                                placeholder="Product's Name"
                                required
                        />
                        <input
                                type="text"
                                class="seller_input item5"
                                name="condition"
                                placeholder="Condition"
                                required
                        />
                        <input
                                type="text"
                                class="seller_input item6"
                                name="year_item"
                                placeholder="Year of release"
                                required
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