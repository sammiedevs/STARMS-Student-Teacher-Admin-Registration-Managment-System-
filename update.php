<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "regms";

$data = mysqli_connect($host, $user, $password, $db);
if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['admin_id'])) {
    $id = mysqli_real_escape_string($data, $_GET['admin_id']); 
    $sql = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($data, $sql);
    $admin = mysqli_fetch_assoc($result);

    if ($admin) {
        echo json_encode($admin);
    } else {
        echo json_encode([]);
    }
    exit();
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($data, $_POST['admin_id']);
    $name = mysqli_real_escape_string($data, $_POST['name']);
    $email = mysqli_real_escape_string($data, $_POST['email']);
    $phone = mysqli_real_escape_string($data, $_POST['phone']);
    $password = mysqli_real_escape_string($data, $_POST['password']);

    $currentQuery = "SELECT name, email, phone, password FROM user WHERE id='$id'";
    $currentResult = mysqli_query($data, $currentQuery);
    $currentData = mysqli_fetch_assoc($currentResult);

    if ($currentData) {
        $hasChanged = false;

        if ($currentData['name'] !== $name) {
            $hasChanged = true;
        }
        if ($currentData['email'] !== $email) {
            $hasChanged = true;
        }
        if ($currentData['phone'] !== $phone) {
            $hasChanged = true;
        }
        if ($currentData['password'] !== $password) {
            $hasChanged = true;
        }

        if ($hasChanged) {
            $query = "UPDATE user SET name='$name', email='$email', phone='$phone', password='$password' WHERE id='$id'";
            $result3 = mysqli_query($data, $query);

            if ($result3) {
                $_SESSION['message2'] = 'Admin Data Updated Successfully.';
            } else {
                $_SESSION['message2'] = 'Failed to Update Admin Data: ' . mysqli_error($data);
            }
        } else {
            $_SESSION['message2'] = 'No changes were made to the Admin Data.';
        }
    } else {
        $_SESSION['message2'] = 'Admin not found.';
    }

    header("Location: admission2.php");
    exit();
}






if (isset($_GET['student_id'])) {
    $id = mysqli_real_escape_string($data, $_GET['student_id']); 
    $sql = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($data, $sql);
    $student = mysqli_fetch_assoc($result);

    if ($student) {
        echo json_encode($student);
    } else {
        echo json_encode([]);
    }
    exit();
}

if (isset($_POST['update_student'])) {
    $id = mysqli_real_escape_string($data, $_POST['student_id']);
    $name = mysqli_real_escape_string($data, $_POST['name']);
    $email = mysqli_real_escape_string($data, $_POST['email']);
    $phone = mysqli_real_escape_string($data, $_POST['phone']);
    $course = mysqli_real_escape_string($data, $_POST['stud_course']);
    $password = mysqli_real_escape_string($data, $_POST['password']);

    $currentQuery = "SELECT name, email, phone, stud_course, password FROM user WHERE id='$id'";
    $currentResult = mysqli_query($data, $currentQuery);
    $currentData = mysqli_fetch_assoc($currentResult);

    if ($currentData) {
        $hasChanged = false;

        if ($currentData['name'] !== $name) {
            $hasChanged = true;
        }
        if ($currentData['email'] !== $email) {
            $hasChanged = true;
        }
        if ($currentData['phone'] !== $phone) {
            $hasChanged = true;
        }
        if ($currentData['stud_course'] !== $course) {
            $hasChanged = true;
        }
        if ($currentData['password'] !== $password) {
            $hasChanged = true;
        }

        if ($hasChanged) {
            $query = "UPDATE user SET name='$name', email='$email', phone='$phone', stud_course='$course', password='$password' WHERE id='$id'";
            $result3 = mysqli_query($data, $query);

            if ($result3) {
                $_SESSION['message3'] = 'Student Data Updated Successfully.';
            } else {
                $_SESSION['message3'] = 'Failed to Update Student Data: ' . mysqli_error($data);
            }
        } else {
            $_SESSION['message3'] = 'No changes were made to the Student Data.';
        }
    } else {
        $_SESSION['message3'] = 'Student not found.';
    }

    header("Location: student_list.php");
    exit();
}





if (isset($_GET['teacher_id'])) {
    $id = mysqli_real_escape_string($data, $_GET['teacher_id']); 
    $sql = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($data, $sql);
    $teacher = mysqli_fetch_assoc($result);

    if ($teacher) {
        echo json_encode($teacher);
    } else {
        echo json_encode([]);
    }
    exit();
}

if (isset($_POST['update_teacher'])) {
    $id = mysqli_real_escape_string($data, $_POST['teacher_id']);
    $name = mysqli_real_escape_string($data, $_POST['name']);
    $email = mysqli_real_escape_string($data, $_POST['email']);
    $phone = mysqli_real_escape_string($data, $_POST['phone']);
    $course = mysqli_real_escape_string($data, $_POST['t_course']);
    $password = mysqli_real_escape_string($data, $_POST['password']);

    $currentQuery = "SELECT name, email, phone, t_course, password FROM user WHERE id='$id'";
    $currentResult = mysqli_query($data, $currentQuery);
    $currentData = mysqli_fetch_assoc($currentResult);

    if ($currentData) {
        $hasChanged = false;

        if ($currentData['name'] !== $name) {
            $hasChanged = true;
        }
        if ($currentData['email'] !== $email) {
            $hasChanged = true;
        }
        if ($currentData['phone'] !== $phone) {
            $hasChanged = true;
        }
        if ($currentData['t_course'] !== $course) {
            $hasChanged = true;
        }
        if ($currentData['password'] !== $password) {
            $hasChanged = true;
        }

        if ($hasChanged) {
            $query = "UPDATE user SET name='$name', email='$email', phone='$phone', t_course='$course', password='$password' WHERE id='$id'";
            $result3 = mysqli_query($data, $query);

            if ($result3) {
                $_SESSION['message4'] = 'Teacher Data Updated Successfully.';
            } else {
                $_SESSION['message4'] = 'Failed to Update Teacher Data: ' . mysqli_error($data);
            }
        } else {
            $_SESSION['message4'] = 'No changes were made to the Teacher Data.';
        }
    } else {
        $_SESSION['message4'] = 'Teacher not found.';
    }

    header("Location: teacher_list.php");
    exit();
}







if (isset($_GET['course_id'])) {
    $id = mysqli_real_escape_string($data, $_GET['course_id']); 
    $sql = "SELECT * FROM courses WHERE course_id='$id'";
    $result = mysqli_query($data, $sql);
    $course = mysqli_fetch_assoc($result);

    if ($course) {
        echo json_encode($course);
    } else {
        echo json_encode([]);
    }
    exit();
}

if (isset($_POST['update_course'])) {
    $id = mysqli_real_escape_string($data, $_POST['course_id']);
    $course_name = mysqli_real_escape_string($data, $_POST['course_name']);
    $description = mysqli_real_escape_string($data, $_POST['description']);
    
    if (isset($_FILES['c_img']) && $_FILES['c_img']['error'] == UPLOAD_ERR_OK) {
        // Get the temporary file name
        $tmp_name = $_FILES['c_img']['tmp_name'];
        
        // Define the upload directory
        $upload_dir = "c_img/"; // Ensure this directory exists and is writable
    
        // Ensure the upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true); // Create the directory if it doesn't exist
        }
    
        // Define the target filename (using the original name or a unique name)
        $c_img = basename($_FILES['c_img']['name']); // Get the original file name
        $target_file = $upload_dir . $c_img; // Full path to save the file
    
        // Move the uploaded file to the desired directory
        if (move_uploaded_file($tmp_name, $target_file)) {
            // File uploaded successfully, now update the database
            $query = "UPDATE courses SET course_name='$course_name', description='$description', c_img='$target_file' WHERE course_id='$id'";
        } else {
            // Handle error if the file could not be moved
            $_SESSION['message5'] = 'Failed to upload image.';
            header("Location: courses.php");
            exit();
        }
    } else {
        // If no new image is uploaded, just update the other fields
        $query = "UPDATE courses SET course_name='$course_name', description='$description' WHERE course_id='$id'";
    }

    $result3 = mysqli_query($data, $query);
    if ($result3) {
        $_SESSION['message5'] = 'Course Data Updated Successfully.';
    } else {
        $_SESSION['message5'] = 'Failed to Update Course Data: ' . mysqli_error($data);
    }

    header("Location: courses.php");
    exit();
}