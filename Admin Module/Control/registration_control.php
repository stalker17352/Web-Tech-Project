
<?php


$errors = array();
$success = "";

// Process form only after submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    // Get form values
    $adminid = trim($_POST["adminid"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $position = $_POST["position"] ?? "";
    $experience = $_POST["experience"] ?? "";

    // Get selected languages safely
    $language = isset($_POST["language"]) && is_array($_POST["language"])
        ? $_POST["language"]
        : array();

    $question = $_POST["question"] ?? "";
    $answer = trim($_POST["answer"] ?? "");
    $emergency = trim($_POST["emergency"] ?? "");
    $emergencyphone = trim($_POST["emergencyphone"] ?? "");

    // Admin ID validation
    if (empty($adminid)) {
        $errors["adminid"] = "Admin ID is required";
    } elseif (!ctype_alnum($adminid)) {
        $errors["adminid"] = "Only letters and numbers are allowed";
    }

    // Password validation
    if (empty($password)) {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 8 || !preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Password must contain at least 8 characters and one number";
    }

    // Confirm password validation
    if (empty($confirm)) {
        $errors["confirm"] = "Please confirm your password";
    } elseif ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match";
    }

    // Full name validation
    if (empty($fullname)) {
        $errors["fullname"] = "Full name is required";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors["fullname"] = "Only letters and spaces are allowed";
    }

    // Email validation
    if (empty($email)) {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    // Phone validation
    if (empty($phone)) {
        $errors["phone"] = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $errors["phone"] = "Phone number must contain 11 digits";
    }

    // Address validation
    if (empty($address)) {
        $errors["address"] = "Address is required";
    }

    // Position validation
    if ($position !== "Administrator") {
        $errors["position"] = "Invalid position";
    }

    // Experience validation
    $validExperience = array("0", "1-2", "3-5", "5+");

    if ($experience === "") {
        $errors["experience"] = "Please select experience";
    } elseif (!in_array($experience, $validExperience, true)) {
        $errors["experience"] = "Invalid experience selection";
    }

    // Language validation
    $validLanguages = array("English", "Bangla", "Arabic", "None");

    if (empty($language)) {
        $errors["language"] = "Please select at least one language";
    } else {

        foreach ($language as $selectedLanguage) {
            if (!in_array($selectedLanguage, $validLanguages, true)) {
                $errors["language"] = "Invalid language selection";
                break;
            }
        }

        if (
            !isset($errors["language"]) &&
            in_array("None", $language, true) &&
            count($language) > 1
        ) {
            $errors["language"] = "None cannot be selected with other languages";
        }
    }

    // Security question validation
    $validQuestions = array("color", "person", "animal", "hobby", "idol");

    if (empty($question)) {
        $errors["question"] = "Please select a security question";
    } elseif (!in_array($question, $validQuestions, true)) {
        $errors["question"] = "Invalid security question";
    }

    // Security answer validation
    if (empty($answer)) {
        $errors["answer"] = "Security answer is required";
    }

    // Emergency contact validation
    if (empty($emergency)) {
        $errors["emergency"] = "Emergency contact name is required";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $emergency)) {
        $errors["emergency"] = "Only letters and spaces are allowed";
    }

    // Emergency phone validation
    if (empty($emergencyphone)) {
        $errors["emergencyphone"] = "Emergency phone is required";
    } elseif (!preg_match("/^[0-9]{11}$/", $emergencyphone)) {
        $errors["emergencyphone"] = "Phone number must contain 11 digits";
    }

    // Confirmation checkbox
    if (!isset($_POST["correct"])) {
        $errors["correct"] = "Please confirm your information";
    }

    // Terms checkbox
    if (!isset($_POST["terms"])) {
        $errors["terms"] = "Please accept the terms and conditions";
    }

    // Photo upload validation
    $photoType = "";

    if (!isset($_FILES["photo"]) || $_FILES["photo"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["photo"] = "Photo is required";
    } elseif ($_FILES["photo"]["error"] != UPLOAD_ERR_OK) {
        $errors["photo"] = "Photo upload failed";
    } else {
        $photoType = mime_content_type($_FILES["photo"]["tmp_name"]);

        $validPhotoTypes = array(
            "image/jpeg",
            "image/png",
            "image/gif"
        );

        if (!in_array($photoType, $validPhotoTypes, true)) {
            $errors["photo"] = "Only JPG, PNG and GIF images are allowed";
        }
    }

    // Document upload validation
    $documentType = "";

    if (!isset($_FILES["document"]) || $_FILES["document"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["document"] = "Document is required";
    } elseif ($_FILES["document"]["error"] != UPLOAD_ERR_OK) {
        $errors["document"] = "Document upload failed";
    } else {
        $documentType = mime_content_type($_FILES["document"]["tmp_name"]);

        $validDocumentTypes = array(
            "application/pdf",
            "image/jpeg",
            "image/png"
        );

        if (!in_array($documentType, $validDocumentTypes, true)) {
            $errors["document"] = "Only PDF, JPG and PNG files are allowed";
        }
    }

    // Database operations start only if validation succeeds
    if (empty($errors)) {

        $photoPath = "";
        $documentPath = "";

        try {

            // Connect to database
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            require_once __DIR__ . "/../Model/database.php";

            // Check duplicate Admin ID
            $checkID = mysqli_prepare(
                $conn,
                "SELECT user_id FROM users WHERE user_code = ?"
            );

            mysqli_stmt_bind_param($checkID, "s", $adminid);
            mysqli_stmt_execute($checkID);
            mysqli_stmt_store_result($checkID);

            if (mysqli_stmt_num_rows($checkID) > 0) {
                $errors["adminid"] = "This Admin ID already exists";
            }

            mysqli_stmt_close($checkID);

            // Check duplicate email
            $checkEmail = mysqli_prepare(
                $conn,
                "SELECT user_id FROM users WHERE email = ?"
            );

            mysqli_stmt_bind_param($checkEmail, "s", $email);
            mysqli_stmt_execute($checkEmail);
            mysqli_stmt_store_result($checkEmail);

            if (mysqli_stmt_num_rows($checkEmail) > 0) {
                $errors["email"] = "This email is already registered";
            }

            mysqli_stmt_close($checkEmail);

            // Continue if there are no duplicate errors
            if (empty($errors)) {

                // Project root uploads folder
                $uploadFolder = dirname(__DIR__, 2) . "/uploads/";

                if (!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0777, true);
                }

                // Generate safe file extensions from validated MIME types
                $photoExtensions = array(
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/gif" => "gif"
                );

                $documentExtensions = array(
                    "application/pdf" => "pdf",
                    "image/jpeg" => "jpg",
                    "image/png" => "png"
                );

                $photoName = uniqid("photo_", true) . "." . $photoExtensions[$photoType];
                $documentName = uniqid("document_", true) . "." . $documentExtensions[$documentType];

                $photoPath = $uploadFolder . $photoName;
                $documentPath = $uploadFolder . $documentName;

                // Move uploaded photo
                $photoUploaded = move_uploaded_file(
                    $_FILES["photo"]["tmp_name"],
                    $photoPath
                );

                // Move uploaded document
                $documentUploaded = move_uploaded_file(
                    $_FILES["document"]["tmp_name"],
                    $documentPath
                );

                if (!$photoUploaded || !$documentUploaded) {

                    $errors["photo"] = "Could not save uploaded files";

                    if ($photoUploaded && file_exists($photoPath)) {
                        unlink($photoPath);
                    }

                    if ($documentUploaded && file_exists($documentPath)) {
                        unlink($documentPath);
                    }

                } else {

                    // Paths relative to Admin Module/View
                    $savedPhoto = "../../uploads/" . $photoName;
                    $savedDocument = "../../uploads/" . $documentName;

                    // Hash password and security answer
                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $hashedAnswer = password_hash(
                        $answer,
                        PASSWORD_DEFAULT
                    );

                    // Convert selected languages into JSON
                    $languages = json_encode($language);

                    // Start database transaction
                    mysqli_begin_transaction($conn);

                    try {

                        // Insert common Admin information
                        $insertUser = mysqli_prepare(
                            $conn,
                            "INSERT INTO users
                            (user_code, full_name, email, password, phone, address, role)
                            VALUES (?, ?, ?, ?, ?, ?, ?)"
                        );

                        $role = "Admin";

                        mysqli_stmt_bind_param(
                            $insertUser,
                            "sssssss",
                            $adminid,
                            $fullname,
                            $email,
                            $hashedPassword,
                            $phone,
                            $address,
                            $role
                        );

                        mysqli_stmt_execute($insertUser);

                        // Get automatically generated user ID
                        $userID = mysqli_insert_id($conn);

                        mysqli_stmt_close($insertUser);

                        // Insert additional Admin information
                        $insertProfile = mysqli_prepare(
                            $conn,
                            "INSERT INTO admin_profiles
                            (user_id, position, experience, languages,
                            security_question, security_answer_hash,
                            emergency_contact_name, emergency_phone,
                            photo, document)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                        );

                        mysqli_stmt_bind_param(
                            $insertProfile,
                            "isssssssss",
                            $userID,
                            $position,
                            $experience,
                            $languages,
                            $question,
                            $hashedAnswer,
                            $emergency,
                            $emergencyphone,
                            $savedPhoto,
                            $savedDocument
                        );

                        mysqli_stmt_execute($insertProfile);

                        mysqli_stmt_close($insertProfile);

                        // Save both records
                        mysqli_commit($conn);

                        $success = "Registration successful! User ID: " . $userID;

                    } catch (Throwable $e) {

                        // Undo database changes
                        mysqli_rollback($conn);

                        // Remove uploaded files if database insertion fails
                        if (file_exists($photoPath)) {
                            unlink($photoPath);
                        }

                        if (file_exists($documentPath)) {
                            unlink($documentPath);
                        }

                        throw $e;
                    }
                }
            }

        } catch (Throwable $e) {

            // Remove uploaded files if an error occurs
            if ($photoPath != "" && file_exists($photoPath)) {
                unlink($photoPath);
            }

            if ($documentPath != "" && file_exists($documentPath)) {
                unlink($documentPath);
            }

            if (empty($errors)) {
                $errors["database"] = "Registration failed. Please check your database and try again.";
            }
        }
    }
}

// Function to display validation errors
function showError($field) {

    global $errors;

    if (isset($errors[$field])) {
        echo htmlspecialchars($errors[$field]);
    }
}

?>
