<?php
require 'couch.php';
 // nag check ako sa youtube at paturo sa ai sir bads panu gumana ung couchDB wala ako idea panu simulan e
 // https://youtu.be/ek9TJ7fmc4U?si=JZGFV379TJoSmpPs //
// 
$msg = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studName = $_POST["student name"] ?? ""; 
    $crs = $_POST["course"] ?? "";   
    $yr_lvl = (int)($_POST["yearLevel"] ?? 1); 
    $sem = $_POST["semester"] ?? "";  
    $captchaverify = $_POST["captchaverify"] ?? "0"; 

 
    if ($captchaverify !== "1") {
        $msg = "Captcha failed! pls try again"; 
    } 
    else if ($studName === "" || $crs === "" || $sem === "") {


        $msg = "pls fill in all fields (name, course, semester)";
    } else {
        
        $doc = [
            "_id" => "ENR:" . $sem . ":" . uniqid(),
            "type" => "enrollment",
            "student" => $studName,
            "course" => $crs,
            "year_level" => $yr_lvl,
            "semester" => $sem,
            "status" => "pending",
            "created_at" => date("c")
        ];

       
        $result = save_to_couchdb($doc);
        $msg = "Enrollment saved (response: " . $result . ")";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Enrollment Page</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="captcha.css"> 
</head>
<body>
  <nav class="navbar curved">
    <div class="logo"><a href="index.php">Enrollment Portal</a></div>
  </nav>

  <main class="hero">
    <h1>Enroll Student</h1>

    <?php if ($msg): ?>
      <p class="message"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>


    <form method="POST" id="enroll-form">

      <input type="text" name="studName" placeholder="Full Name" required><br>
      <input type="text" name="course" placeholder="Course (e.g. BSIT)" required><br>
      <input type="number" name="yearLevel" placeholder="Year Level" min="1" max="4" required><br>
      <input type="text" name="semester" placeholder="Semester (e.g. 2025-Fall)" required><br>

   
      <input type="hidden" name="captchaverify" id="captcha_passed" value="0">


      <button type="button" class="main-btn" id="open-captcha">Submit Enrollment</button>
    </form>
  </main>

  <footer>
    <p>2025 Enrollment Portal</p>
  </footer>


  <div id="captcha-modal" class="captcha-modal">
    <div class="captcha-content">
      <h3>Captcha Check</h3>
      <p>// drag block to correct color socket \\</p>


      <div id="captcha-block" draggable="true" class="captcha-block">GREEN</div>


      <div class="captcha-sockets"></div>

      <button type="button" id="close-captcha" class="main-btn">Cancel</button>
    </div>
  </div>

  <script src="captcha.js"></script>
</body>
</html>
