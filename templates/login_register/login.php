<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <title>RRR - Login</title>
</head>

<body>
<main class="login_main">
    <section class="header_sector">
        <div class="wrapper">
            <div class="header">
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
                <a class="header_paragraph" href="../main_page/index.php">RRR.</a>
            </div>
        </div>
    </section>
      <section class="login_section">
        <div class="wrapper">
          <div class="login_container">
            <p class="login_header">Log In</p>
            <form action="/actions/login.action.php" method="post" class="login_form">
              <input
                type="text"
                class="login_input"
                name = "email"
                placeholder="Insert your Email"
              />
              <input
                type="password"
                name = "password"
                class="login_input"
                placeholder="Insert your Password"
              />
              <button type="submit" class="login_button">Log In</button>
            </form>
            <a href="register.php" class="login_link">Create an Account</a>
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
