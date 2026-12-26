<?php
session_start(); 
$con = mysqli_connect("localhost", "root", "", "movies");
mysqli_select_db($con, "movies");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // စကားဝှက်တွေကို တူညီမှုစစ်ဆေးခြင်း
    if ($password != $confirm_password) {
        die("Passwords do not match!");  // စကားဝှက် မတူပါက error ပြသည်။
    }

    // အီးမေးလ် ရှိပါက စစ်ဆေးခြင်း
    $checkEmail = "SELECT email FROM users WHERE email='$email'";
    $result = $con->query($checkEmail);
    if ($result->num_rows > 0) {
        die("Email already exists! Please use a different email.");
    }

    // ✅ စကားဝှက်ကို hashing မလုပ်ဘဲ plain text အဖြစ်သိမ်းဆည်းခြင်း (ပုံမှန်အားဖြင့် စကားဝှက်ကို plain text အဖြစ်သိမ်းမထားသင့်ပါ)
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($con->query($sql) === TRUE) {
        // စာရင်းသွင်းပြီးပါက index.php သို့ redirect ပြောင်းပါ။
        $_SESSION['username'] = $name;
        header("Location: index.php");
        exit(); // header redirection ပြုလုပ်သည့်အခါ exit() ကို သုံးရန် လိုအပ်ပါသည်။
    } else {
        echo "Error: " . $con->error;
    }

    $con->close();
}
?>
