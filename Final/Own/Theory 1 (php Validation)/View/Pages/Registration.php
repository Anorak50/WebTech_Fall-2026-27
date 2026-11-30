<?php
// require "";
// require_once "";
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src=""> </script>
        <title>Registration</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>Registration Page (PHP form validation task)</h1>

        <form method="post" action="">
            <label for="Name">Name</label>
            <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
            <span class="error">
                <?php echo $NameError; ?>
            </span>

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
            <span class="error">
                <?php echo $EmailError; ?>
            </span>

            <label for="Website">Website</label>
            <input type="text" id="Website" name="Website" value="<?php echo htmlspecialchars($Website); ?>">
            <div class="error">
                <?php echo $WebsiteError; ?>
            </div>

            <label for="Comment">Comment</label>
            <textarea id="Comment" name="Comment" rows="5"><?php echo htmlspecialchars($Comment); ?></textarea>
            <div class="error">
                <?php echo $CommentError; ?>
            </div>

            <label for="Gender" class="gender">Gender:</label>
            <input type="radio" name="Gender" value="Female">Male
            <input type="radio" name="Gender" value="Male">Female
            <div class="error">
                <?php echo $GenderError; ?>
            </div>

            <input type="submit" id="submit" value="Register">
        </form>
    </body>
</html>
