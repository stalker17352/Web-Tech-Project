
<?php

$errors = array();
$success = "";

// Check whether the form was submitted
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
    $language = $_POST["language"] ?? array();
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
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    // Confirm password validation
    if (empty($confirm)) {
        $errors["confirm"] = "Please confirm your password";
    } elseif ($password != $confirm) {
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
    if ($position != "Administrator") {
        $errors["position"] = "Invalid position";
    }

    // Experience validation
    $validExperience = array("0", "1-2", "3-5", "5+");

    if (empty($experience)) {
        $errors["experience"] = "Please select experience";
    } elseif (!in_array($experience, $validExperience)) {
        $errors["experience"] = "Invalid experience selection";
    }

    // Language validation
    $validLanguages = array("English", "Bangla", "Arabic", "None");

    if (!is_array($language) || empty($language)) {
        $errors["language"] = "Please select a language";
    } else {
        foreach ($language as $lang) {
            if (!in_array($lang, $validLanguages)) {
                $errors["language"] = "Invalid language selection";
                break;
            }
        }

        if (in_array("None", $language) && count($language) > 1) {
            $errors["language"] = "None cannot be selected with other languages";
        }
    }

    // Security question validation
    $validQuestions = array("color", "person", "animal", "hobby", "idol");

    if (empty($question)) {
        $errors["question"] = "Please select a security question";
    } elseif (!in_array($question, $validQuestions)) {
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

    // Correct information checkbox
    if (!isset($_POST["correct"])) {
        $errors["correct"] = "Please confirm your information";
    }

    // Terms and conditions checkbox
    if (!isset($_POST["terms"])) {
        $errors["terms"] = "Please accept the terms and conditions";
    }

    // Photo upload validation
    if (!isset($_FILES["photo"]) || $_FILES["photo"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["photo"] = "Photo is required";
    } elseif ($_FILES["photo"]["error"] != UPLOAD_ERR_OK) {
        $errors["photo"] = "Photo upload failed";
    } else {
        $photoType = mime_content_type($_FILES["photo"]["tmp_name"]);
        $validPhotoTypes = array("image/jpeg", "image/png", "image/gif");

        if (!in_array($photoType, $validPhotoTypes)) {
            $errors["photo"] = "Only JPG, PNG and GIF images are allowed";
        }
    }

    // Document upload validation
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

        if (!in_array($documentType, $validDocumentTypes)) {
            $errors["document"] = "Only PDF, JPG and PNG files are allowed";
        }
    }

    // Success message
    if (empty($errors)) {
        $success = "Registration successful!";
    }
}

// Function to display errors
function showError($field) {
    global $errors;

    if (isset($errors[$field])) {
        echo htmlspecialchars($errors[$field]);
    }
}

?>
