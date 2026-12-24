
<?php include "../Control/registration_control.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Admin Registration</h1>

    <nav class="navbar">
        <a href="Admin-Dashboard.php">ADMIN DASHBOARD</a>
        <a href="Manage-User.php">MANAGE USERS</a>
        <a href="Add-User.php">ADD USERS</a>
        <a href="Admin-Registration.php" class="active">ADMIN REGISTRATION</a>
    </nav>

    <hr>

    <!-- PHP success and database messages -->
    <?php if (!empty($success)) { ?>
        <p class="success">
            <?php echo htmlspecialchars($success); ?>
        </p>
    <?php } ?>

    <?php if (!empty($errors["database"])) { ?>
        <p class="error">
            <?php echo htmlspecialchars($errors["database"]); ?>
        </p>
    <?php } ?>

    <form id="registrationForm" action="#" method="post"
          enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend>Account Information</legend>

            <table cellpadding="5">
                <tr>
                    <td><label for="adminid">Admin ID:</label></td>
                    <td>
                        <input type="text" id="adminid" name="adminid">
                        <span id="adminidError" class="error"><?php showError("adminid"); ?></span>
                    </td>

                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span id="passwordError" class="error"><?php showError("password"); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="confirm">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirm" name="confirm">
                        <span id="confirmError" class="error"><?php showError("confirm"); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Personal Information</legend>

            <table cellpadding="5">
                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname">
                        <span id="fullnameError" class="error"><?php showError("fullname"); ?></span>
                    </td>

                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email">
                        <span id="emailError" class="error"><?php showError("email"); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone">
                        <span id="phoneError" class="error"><?php showError("phone"); ?></span>
                    </td>

                    <td><label for="address">Address:</label></td>
                    <td>
                        <textarea id="address" name="address"
                                  rows="2" cols="20"></textarea>
                        <span id="addressError" class="error"><?php showError("address"); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Professional Information</legend>

            <label for="position">Position:</label>
            <input type="text" id="position" name="position"
                   value="Administrator" readonly>

            <br><br>

            <label>Work Experience:</label>
            <br>

            <input type="radio" id="exp0" name="experience" value="0">
            <label for="exp0">No Experience</label>
            <br>

            <input type="radio" id="exp1" name="experience" value="1-2">
            <label for="exp1">1-2 Years</label>
            <br>

            <input type="radio" id="exp2" name="experience" value="3-5">
            <label for="exp2">3-5 Years</label>
            <br>

            <input type="radio" id="exp3" name="experience" value="5+">
            <label for="exp3">More than 5 Years</label>

            <br>
            <span id="experienceError" class="error"><?php showError("experience"); ?></span>

            <br><br>

            <label>Language Expertise:</label>
            <br>

            <input type="checkbox" id="english" name="language[]" value="English">
            <label for="english">English</label>
            <br>

            <input type="checkbox" id="bangla" name="language[]" value="Bangla">
            <label for="bangla">Bangla</label>
            <br>

            <input type="checkbox" id="arabic" name="language[]" value="Arabic">
            <label for="arabic">Arabic</label>
            <br>

            <input type="checkbox" id="none" name="language[]" value="None">
            <label for="none">None</label>

            <br>
            <span id="languageError" class="error"><?php showError("language"); ?></span>

        </fieldset>

        <br>

        <fieldset>
            <legend>Security Question</legend>

            <label for="question">Select a Security Question:</label>
            <br><br>

            <select id="question" name="question" size="2">
                <option value="">Select a question</option>
                <option value="color">What is your favourite color?</option>
                <option value="person">Who is your favourite person?</option>
                <option value="animal">What is your favourite animal?</option>
                <option value="hobby">What is your favourite hobby?</option>
                <option value="idol">Who is your favourite idol?</option>
            </select>

            <br>
            <span id="questionError" class="error"><?php showError("question"); ?></span>

            <br><br>

            <label for="answer">Your Answer:</label>
            <br>

            <input type="text" id="answer" name="answer"
                   placeholder="Write your answer here">
            <span id="answerError" class="error"><?php showError("answer"); ?></span>

        </fieldset>

        <br>

        <fieldset>
            <legend>Documents</legend>

            <table cellpadding="5">
                <tr>
                    <td>
                        <label for="photo">Profile Picture:</label>
                    </td>
                    <td>
                        <input type="file" id="photo" name="photo"
                               accept="image/jpeg,image/png,image/gif">
                        <span id="photoError" class="error"><?php showError("photo"); ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="document">Identity Document:</label>
                    </td>
                    <td>
                        <input type="file" id="document" name="document"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <span id="documentError" class="error"><?php showError("document"); ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Emergency Contact & Agreement</legend>

            <table cellpadding="5">
                <tr>
                    <td>
                        <label for="emergency">Emergency Contact Person:</label>
                    </td>
                    <td>
                        <input type="text" id="emergency" name="emergency">
                        <span id="emergencyError" class="error"><?php showError("emergency"); ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="emergencyphone">Phone:</label>
                    </td>
                    <td>
                        <input type="tel" id="emergencyphone"
                               name="emergencyphone">
                        <span id="emergencyphoneError" class="error"><?php showError("emergencyphone"); ?></span>
                    </td>
                </tr>
            </table>

            <br>
            <hr>

            <input type="checkbox" id="correct" name="correct">
            <label for="correct">I confirm all information is correct.</label>
            <span id="correctError" class="error"><?php showError("correct"); ?></span>

            <br>

            <input type="checkbox" id="terms" name="terms">
            <label for="terms">I accept the terms and conditions.</label>
            <span id="termsError" class="error"><?php showError("terms"); ?></span>

        </fieldset>

        <br>

        <input type="submit" id="register-button" value="Register">
        <input type="reset" value="Clear Form">

        <p id="successMessage"></p>

    </form>

    <hr>

    <a href="Admin-Dashboard.php">BACK TO ADMIN DASHBOARD</a>

    <script src="../Javascript/scriptvalidation.js" defer></script>

</body>
</html>