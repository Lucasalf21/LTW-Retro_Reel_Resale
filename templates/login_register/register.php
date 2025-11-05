<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="../../styles/style.css" />
    <title>RRR - Register</title>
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
            <p class="signin_header">Sign In</p>
            <form name="register_form" action="/actions/register.action.php" method="post" enctype="multipart/form-data" class="signin_form">
              <div class="signin_form_names">
                <input
                    type="text"
                    name = "name"
                    class="signin_input"
                    placeholder="Insert Your Name"
                    required
                />
                <input
                    type="text"
                    name = "user_name"
                    class="signin_input"
                    placeholder="Insert Your Username"
                    required
                />
                <p class="error username_exists"></p>
                </div>
                <input
                    type="text"
                    name = "email"
                    class="signin_input"
                    placeholder="Insert your Email"
                    required
                />
                <p class="error invalid_email"></p>
                <input
                    type="password"
                    name = "password"
                    class="signin_input"
                    placeholder="Insert your Password"
                    required
                />
                <input
                    type="password"
                    name = "confirm_password"
                    class="signin_input"
                    placeholder="Confirm your Password"
                    required
                />
                <p class="error password_mismatch"></p>

                <label for="profile_image">Profile Image</label>
                <input
                    type="file"
                    name = "profile_image"
                    class="signin_input"
                    placeholder="Insert your Profile Image"
                />
            <button class="signin_button" type="submit">Sign in</button>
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
