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

$items = Item::getUnsoldItems($db);

?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Retro Reel Resale</title>
		<meta charset="utf-8" />
		<link rel="stylesheet" href="../../styles/style.css" />
	</head>

	<body>
		<nav class="navigation">
		<div class="navigation_wrapper wrapper">
			<p class="navigation_logo">RRR.</p>
			<div class="navigation_links">
			<?php if(!($session->isLoggedIn())) { ?>
				<a href="../login_register/login.php" class="main_button">Log In</a>
			<?php } else { ?>
				<a href="../user/be_a_seller.php">Sell an Item</a>
				<a href="../user/profile.php" class="main_button"><?php echo htmlspecialchars($user['user_name'])?></a>
			<?php } ?>
			</div>
		</div>
		</nav>
		<section class="hero">
		<div class="hero_wrapper wrapper">
			<div class="hero_information">
			<h1 class="hero_headline">
				Retro Reel Resale <span>Same, but better.</span>
			</h1>
			<p class="hero_paragraph">
				Discover the magic of retro music at
				<span>Retro Reel Resale</span>. Explore vintage vinyl, classic
				discs, and timeless memorabilia today!
			</p>
			<a href="#sell_section" class="scroll_button">Shop Now</a>
			</div>
			<div class="hero_images">
			<figure class="hero_vinyl_player">
				<img src="../../img/vinyl_player.jpg" class="hero_image" alt="" />
			</figure>
			<figure class="hero_old_radio">
				<img src="../../img/old_radio.jpg" class="hero_image" alt="" />
			</figure>
			</div>
		</div>
		</section>

		<section class="filter_section">
		<div class="filter_wrapper wrapper">
			<h3 class="filter_headline">Choose Your Products!</h3>
			<div class="filter_row">
			<div class="filter_buttons">
				<button class="filter_button" id="all_button">All</button>
				<button class="filter_button" id="cd_button">CD</button>
				<button class="filter_button" id="vinyl_button">Vinyl</button>
				<button class="filter_button" id="equipment_button">Equipment</button>
			</div>
			<p class="filter_paragraph">Filtered By <span id="selected_category">All</span></p>
			</div>
		</div>
		</section>

		<section id="sell_section" class="sell_section">
			<div class="sell_wrapper wrapper">
				<div class="sell_divider">
					<div class="sell_divider_line"></div>
					<p class="sell_divider_paragraph"> <span id="selected_category_sell">All</span></p>
					<div class="sell_divider_line"></div>
				</div>
				<div class="sell_grid">
					<?php foreach($items as $item) { ?>
						<?php $seller = Item::getSeller($db, $item['id_seller']); ?>
						<div class="sell_grid_card" data-category="<?php echo htmlspecialchars($item['category']) ?>">
							<div class="sell_card_header">
								<div class="sell_card_header_profile">
									<figure class="sell_profile_figure">
										<img src="../../img/profile_pics/<?php echo htmlspecialchars($seller['profile_image']) ?>" alt="" class="sell_profile_image" />
									</figure>
									<div class="sell_profile_info">
										<a href="/templates/user/profile.php?id_user=<?php echo $seller['id_user'] ?>" class="sell_profile_info_paragraph"><?php echo htmlspecialchars($seller['user_name']) ?></a>
										<p class="sell_profile_info_paragraph"><?php echo htmlspecialchars($item['category']) ?></p>
									</div>
								</div>
							</div>
							<a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>">
							<figure class="sell_card_figure">
								<img src="../../img/items/<?php echo htmlspecialchars($item['photo']) ?>" alt="" class="sell_card_image" />
							</figure>
							</a>
							<div class="sell_card_info">
								<a href="/templates/item/item.php?id_item=<?php echo htmlspecialchars($item['id_item'] . "") ?>" class="sell_card_album"><?php echo htmlspecialchars($item['name_']) ?></a>
								<p class="sell_card_price"><?php echo htmlspecialchars(number_format($item['price'], 2)) ?>€</p>
								<p class="sell_card_condition"><?php echo htmlspecialchars($item['year_item'] . "") ?>-<?php echo htmlspecialchars($item['condition']) ?></p>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
		</section>


		<footer class="footer">
		<div class="footer_wrapper wrapper">
			<div class="footer_information">
			<h3 class="footer_header">Retro Reel Resale</h3>
			<div class="footer_links">
				<a href="">About Us</a>
				<a href="">Sustainability</a>
			</div>
			</div>
			<div class="footer_discover">
			<h3 class="footer_header">Discover</h3>
			<div class="footer_links">
				<a href="">Publicity</a>
			</div>
			</div>
			<div class="footer_help">
			<h3 class="footer_header">Help</h3>
			<div class="footer_links">
				<p>Contact Us: +351 999 999 999</p>
			</div>
			</div>
			<div class="footer_reset">
			<h1 class="footer_reset_logo">RRR.</h1>
			</div>
		</div>
		</footer>
		<script src="/js/index.js"></script>
	</body>
</html>
