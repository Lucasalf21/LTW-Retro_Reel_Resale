<?php
declare(strict_types = 1);
require_once('../../database/session.class.php');
require_once('../../database/item.class.php');

$session = new Session;
$db = getDatabaseConnection();

$user_id = $session->getId();

$query = "SELECT * FROM User WHERE id_user = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <title>RRR - Edit Profile</title>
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
                <p class="signin_header">Edit Profile</p>
                <form action="/actions/edit_profile.action.php" method="post" enctype="multipart/form-data" class="signin_form">
                    <div class="signin_form_names">
                        <input
                            type="text"
                            name = "name"
                            class="signin_input"
                            placeholder="<?php echo htmlspecialchars($user['name']); ?>"
                        />
                        <input
                            type="text"
                            name = "user_name"
                            class="signin_input"
                            placeholder="<?php echo htmlspecialchars($user['user_name']); ?>"
                        />
                    </div>
                    <input
                        type="text"
                        name = "email"
                        class="signin_input"
                        placeholder="<?php echo htmlspecialchars($user['email']); ?>"
                    />
                    <input
                        type="password"
                        name = "password"
                        class="signin_input"
                        placeholder="New Password"
                    />
                    <input
                        type="password"
                        name = "confirm_password"
                        class="signin_input"
                        placeholder="Confirm new Password"
                    />
                    <label for="profile_image">New Profile Image</label>
                    <input
                        type="file"
                        name = "profile_image"
                        class="signin_input"
                        placeholder="Insert new Profile Image"
                    />
                    <button class="signin_button" type="submit">Save</button>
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

