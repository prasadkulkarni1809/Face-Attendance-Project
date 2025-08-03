<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="resources/images/logo/attnlg.png" rel="icon">
    <title>lecture Dashboard</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <script defer src="resources/assets/javascript/face_logics/face-api.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
</head>

<style>
        .add {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .add:disabled {
            background-color: grey;
            cursor: not-allowed;
        }
    </style>
<body>

    <?php include 'includes/topbar.php'; ?>
    <section class="main">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main--content">
            <div id="messageDiv" class="messageDiv" style="display:none;"> </div>
         
<?php








// Database connection
date_default_timezone_set("Asia/Kolkata");
$host = "localhost";
$database = "face att"; // Ensure database name is correct
$user = "root";
$password = "";
$sql = "SELECT subject_name, end_time FROM active_sub WHERE end_time > NOW() ORDER BY end_time DESC LIMIT 1";
$stmt = $pdo->query($sql);
$active_subject = $stmt->fetch(PDO::FETCH_ASSOC);

if ($active_subject) {  // Check if data is fetched successfully
    $subjectName = $active_subject['subject_name'];  // Accessing data correctly
    $endTime = $active_subject['end_time'];
    $subjectName = $active_subject['subject_name'];  

    // Now, fetch the courseCode from 'tblcourse' table using the subjectName
    $sqlCourse = "SELECT courseCode FROM tblcourse WHERE name = :subjectName LIMIT 1";
    $stmtCourse = $pdo->prepare($sqlCourse);
    $stmtCourse->execute(['subjectName' => $subjectName]);
    $course = $stmtCourse->fetch(PDO::FETCH_ASSOC);

    if ($course) {
        $current_course_code = $course['courseCode'];
    } else {
        $current_course_code = ""; // Default value if not found
    }
} else {
    $subjectName = "";
    $current_course_code = ""; // No active subject found
}

$remaining_time = 0;
if ($active_subject) {
    $end_time = strtotime($active_subject['end_time']);
    $remaining_time = max(0, $end_time - time()); // Remaining seconds
}

$subject_message = $active_subject 
    ? "📢 Active Subject: " . htmlspecialchars($active_subject['subject_name']) . " (Remaining: <span id='timer'></span>)"
    : "❌ No active subject currently.";
?>
  
    
    

  <?php
// Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'face att';
$conn = new mysqli($host, $username, $password, $dbname);

// Function to mark absent students
function markAbsentStudents($conn) {
    // 1. Get the latest active session
    $sessionQuery = "SELECT * FROM active_sub ORDER BY id DESC LIMIT 1";
    $sessionResult = $conn->query($sessionQuery);
    
    if ($sessionResult->num_rows === 0) {
        return "No active session found";
    }
    
    $session = $sessionResult->fetch_assoc();
    $session_id = $session['session_id'];
    $subject = $session['subject_name'];
    $end_time = strtotime($session['end_time']);
    
    // 2. Check if session has ended
    if (time() < $end_time) {
        return "Session still in progress";
    }
    
    // 3. Check if absentees already marked
    $checkQuery = "SELECT COUNT(*) as count FROM attendance 
                  WHERE session_id = '$session_id' AND status = 'Absent'";
    $checkResult = $conn->query($checkQuery);
    $checkRow = $checkResult->fetch_assoc();
    
    if ($checkRow['count'] > 0) {
        return "Absentees already marked";
    }
    
    // 4. Get all students who attended
    $presentQuery = "SELECT DISTINCT registrationNumber FROM attendance 
                    WHERE session_id = '$session_id' AND status = 'Present'";
    $presentResult = $conn->query($presentQuery);
    
    $presentRegNumbers = [];
    while ($row = $presentResult->fetch_assoc()) {
        $presentRegNumbers[] = "'" . $conn->real_escape_string($row['registrationNumber']) . "'";
    }
    
    // 5. Mark absent students
   if (!empty($presentRegNumbers)) {
    // Escape and quote each registration number (assuming strings)
    $quotedNumbers = array_map(function ($num) use ($conn) {
        return "'" . $conn->real_escape_string($num) . "'";
    }, $presentRegNumbers);

    $absentQuery = "INSERT INTO attendance (registrationNumber, date, time, status, subjectname, session_id)
                   SELECT s.registrationNumber, CURDATE(), CURTIME(), 'Absent', '$subject', '$session_id'
                   FROM tblstudents s
                   WHERE s.registrationNumber NOT IN (" . implode(",", $quotedNumbers) . ")";
} else {
    // No students marked present — mark all students as absent
    $absentQuery = "INSERT INTO attendance (registrationNumber, date, time, status, subjectname, session_id)
                   SELECT s.registrationNumber, CURDATE(), CURTIME(), 'Absent', '$subject', '$session_id'
                   FROM tblstudents s";
}

if ($conn->query($absentQuery)) {
    $affectedRows = $conn->affected_rows;
    return "Marked $affectedRows students as absent";
} else {
    return "Error: " . $conn->error;
}

}

// Call the function and display result
$absentResult = markAbsentStudents($conn);
echo "<div class='p-3 mb-4 rounded-md " . 
     (strpos($absentResult, 'Error') !== false ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') . 
     "'>$absentResult</div>";
?>













   


    <script>
        let remainingTime = <?php echo $remaining_time; ?>; // Remaining seconds

        function updateTimer() {
            if (remainingTime > 0) {
                let minutes = Math.floor(remainingTime / 60);
                let seconds = remainingTime % 60;
                document.getElementById("timer").innerText = `${minutes}m ${seconds}s`;
                remainingTime--;
                setTimeout(updateTimer, 1000);
            } else {
                document.getElementById("timer").innerText = "⏳ Time Expired!";
                document.getElementById("attendanceBtn").disabled = true;
                document.getElementById("attendanceBtn").classList.add("opacity-50", "cursor-not-allowed");

                 
            }
        }

        window.onload = updateTimer;
    </script>
    <script src="https://cdn.tailwindcss.com"></script> <!-- Load Tailwind CSS -->
</head>
<body class="flex flex-col items-center justify-center min-h-screen bg-gray-100 text-gray-900">

    <!-- Active Subject Display -->
    <h2 class="text-xl font-semibold my-4 p-3 bg-blue-100 text-blue-700 rounded-md shadow-md">
        <?php echo $subject_message; ?>
    </h2>
<!-- Attendance Form -->
<!-- Active Subject Display -->

<!-- Attendance Form -->
<?php
    // Example PHP condition for remaining time
    $remaining_time = 30; // Set this based on your logic
?>
 <?php if ($active_subject): ?>


    
<form method="post">
<label for="registrationNumber" class="block mb-2 text-sm font-medium text-gray-700">Enter Registration Number:</label>
        <input 
            type="text" 
            name="registrationNumber" 
            id="registrationNumber" 
            class="border border-gray-300 rounded-lg p-2 mb-4 w-full"
            placeholder="Enter your registration number" 
            required
        >
        <div class="attendance-button">
            
            <button     
                id="startButton" 
                class="add <?php echo ($remaining_time <= 0) ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                <?php echo ($remaining_time <= 0) ? 'disabled' : ''; ?>>
                ✅ Launch Facial Recognition
            </button>
        </div>
        <p id="message"></p>
    </form>

    <!-- Webcam Video Feed -->
    <video id="video" width="640" height="480" autoplay></video>
    <canvas id="canvas" style="display:none;"></canvas>


    <div id="loader" style="display: none;">
   
</div>
    
        <script>
    const subjectName = "<?php echo $subjectName; ?>";  // Passing PHP variable to JavaScript
    console.log("Active Subject: ", subjectName);  // Checking if it passed correctly
    const currentCourseCode = "<?php echo $current_course_code; ?>";  // Current Course Code from tblcourse
</script>
        

    <?php


 // Make sure to start the session

// Database connection (same as before)
$host = "localhost";
$database = "face att"; // Database name
$user = "root";
$password = "";

// Create a connection
$conn = new mysqli($host, $user, $password, $database);

$emailFromSession = isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : '';

 
// If the user has submitted the registration number
if (isset($_POST['registrationNumber'])) {
    $registrationNumber = $_POST['registrationNumber'];

    // Query to check if the registration number exists and matches the email
    $stmt = $conn->prepare("SELECT * FROM tblstudents WHERE email = ? AND registrationNumber = ?");
    $stmt->bind_param("ss", $emailFromSession, $registrationNumber);  // Bind the email and registration number as strings

    $stmt->execute();
    $result = $stmt->get_result();


    if ($result->num_rows > 0) {
        // Registration number and email match, allow facial recognition
        

        // Inject the JavaScript to start the webcam and process the face
        echo "<script>
            const startButton = document.getElementById('startButton');
            const message = document.getElementById('message');
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
             const loader = document.getElementById('loader');
             const registrationInput = document.getElementById('registrationNumber');

            // Start the webcam
            if (navigator.mediaDevices.getUserMedia) {
     
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(stream => {
                        video.srcObject = stream;
                         video.play(); 
                         
                    })
                    .catch(error => {
                        console.error('Webcam access denied:', error);
                        showMessage('❌ Webcam access denied. Please allow camera access.', 'error');
                        
                    });
                  
                    
            }

            startButton.addEventListener('click', async (e) => {
                e.preventDefault();
                const registrationNumber = document.getElementById('registrationNumber').value;

                 if (!registrationNumber) {
            showMessage('❌ Please enter a registration number.', 'error');
            return;
        }

        loader.style.display = 'block';
        message.style.display = 'none';
                
                // Capture the image from the video feed
                const context = canvas.getContext('2d');
                canvas.width = video.videoWidth;    
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                // Convert the image to base64
                const imageData = canvas.toDataURL('image/jpeg').split(',')[1];

                // Send the image to the Flask API
                try {
                    const response = await fetch('http://localhost:5000/verify', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            registrationNumber: registrationNumber,
                            image: imageData,
                            subjectName: subjectName,
                            currentCourseCode: currentCourseCode
                        })
                    });

                    const result = await response.json();

                    if (response.ok && result.status === 'success') {
                        showMessage('✅ ' + result.message, 'success');
                        alert('✅'+result.message);
                    } else {
                         showMessage('❌ Retry !! ' + result.message, 'error');
                        alert('❌'+result.message);
                    }
                } catch (error) {
                     loader.style.display = 'none';
                    showMessage('❌ Error: ' + error.message, 'error');
                    alert('❌'+error.message);
                }
            });
            //fetch_student_image_paths(registrationNumber);

              function showMessage(text, type) {
        message.style.display = 'block';
        message.innerText = text;
        message.style.backgroundColor = type === 'success' ? '#d4edda' : '#f8d7da';
        message.style.color = type === 'success' ? '#155724' : '#721c24';
        message.style.border = type === 'success' ? '1px solid #c3e6cb' : '1px solid #f5c6cb';
    }
        </script>";
    } else {
        // Registration number and email do not match
        echo "❌ Registration number does not match your email.";
        echo "<script>alert('❌ Registration number does not match your email');</script>";
    }
    
}


?>

<script>    
    // Target Location (Replace with your desired location coordinates)
    const targetLatitude = 18.6455354; // Example: D.Y. Patil College latitude
    const targetLongitude = 73.7586229; // Example: D.Y. Patil College longitude
    const allowedRadius = 0.5; // Radius in kilometers

    document.addEventListener("DOMContentLoaded", () => {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;
                const distance = getDistanceFromLatLonInKm(latitude, longitude, targetLatitude, targetLongitude);

                const messageElement = document.getElementById("message");
                const startButton = document.getElementById("startButton");

                if (distance <= allowedRadius) {
                    startButton.disabled = false;
                    startButton.classList.remove("opacity-50", "cursor-not-allowed");
                    messageElement.innerHTML = `<div class="p-4 mb-4 rounded-md shadow-md bg-green-100 text-green-700 border border-green-400">
                        ✅ You are in the allowed location. You can launch facial recognition.
                    </div>`;
                } else {
                    messageElement.innerHTML = `<div class="p-4 mb-4 rounded-md shadow-md bg-red-100 text-red-700 border border-red-400">
                        ❌ You are not in the allowed location.
                    </div>`;
                    document.getElementById("timer").innerText = "⏳ Error";
            let startButton = document.getElementById("startButton");
            startButton.disabled = true;
            startButton.classList.add("opacity-50", "cursor-not-allowed");
            alert('you are not in college location, you can not give attendance');
                }
            },
            (error) => {
                document.getElementById("message").innerHTML = `<div class="p-4 mb-4 rounded-md shadow-md bg-yellow-100 text-yellow-700 border border-yellow-400">
                    ❌ Unable to retrieve your location. Please allow location access.
                </div>`;
                document.getElementById("timer").innerText = "⏳ Error";
            let startButton = document.getElementById("startButton");
            startButton.disabled = true;
            startButton.classList.add("opacity-50", "cursor-not-allowed");
            }
        );
    } else {
        document.getElementById("message").innerHTML = `<div class="p-4 mb-4 rounded-md shadow-md bg-gray-100 text-gray-700 border border-gray-400">
            ❌ Geolocation is not supported by this browser.
        </div>`;
        document.getElementById("timer").innerText = "⏳ Error";
            let startButton = document.getElementById("startButton");
            startButton.disabled = true;
            startButton.classList.add("opacity-50", "cursor-not-allowed");
    }
});

    function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of the earth in km
        const dLat = deg2rad(lat2 - lat1);
        const dLon = deg2rad(lon2 - lon1);
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c; // Distance in km
    }

    function deg2rad(deg) {
        return deg * (Math.PI / 180);
    }
</script>
<?php if ($active_subject): ?>
        <video id="video" width="640" height="480" autoplay></video>
        <canvas id="canvas" style="display:none;"></canvas>
    <?php endif; ?>

<!-- Video Container (Initially Hidden) -->
<div class="video-container" style="display:none;">
    <video id="video" width="600" height="450" autoplay></video>
    <canvas id="overlay"></canvas>
</div>

<!-- Student Table Container -->




<script>
    $(document).ready(function() {
        $('#registrationNumber').on('keyup', function() {
            var regNumber = $(this).val();

            if (regNumber.length > 0) {
                $.ajax({
                    url: '<?php echo $_SERVER['PHP_SELF']; ?>', 
                    type: 'POST',
                    data: { 
                        registrationNumber: regNumber,
                        check_registration: true
                    },
                    success: function(response) {
                        if (response.trim() === 'exists') {
                            $('#message').text('Registration number found!').removeClass('error').addClass('success');
                            $('#startButton').removeAttr('disabled').removeClass('opacity-50 cursor-not-allowed');
                        } else {
                            $('#message').text('Registration number not found!').removeClass('success').addClass('error');
                            $('#startButton').attr('disabled', true).addClass('opacity-50 cursor-not-allowed');
                        }
                    }
                });
            } else {
                $('#message').text('');
                $('#startButton').attr('disabled', true).addClass('opacity-50 cursor-not-allowed');
            }
        });
    });
</script>
<?php endif; ?>

<?php
$host = 'localhost'; 
$username = 'root'; 
$password = ''; 
$dbname = 'face att'; // Change to your database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$response = '';

if (isset($_POST['check_registration'])) {
    $registrationNumber = $conn->real_escape_string($_POST['registrationNumber']);

    $query = "SELECT * FROM tblstudents WHERE registrationNumber = '$registrationNumber'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $response = 'exists';
    } else {
        $response = 'not_exists';
    }

    echo $response;
    exit; // Exit to prevent loading the rest of the page during AJAX request
}

$conn->close();
?>



</body>
</html>