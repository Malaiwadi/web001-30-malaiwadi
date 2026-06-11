<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ระบบคำนวณสูตรคูณ (While Loop)</title>
<!-- ✅ เพิ่ม 1: โหลดฟอนต์ Prompt จาก Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>

body {
font-family: 'Prompt', sans-serif; /* ✅ เปลี่ยน 2 */
background: linear-gradient(135deg, #ffd6e7, #c8f0fe, #d4f5d4, #fff4cc);
color: #555;
margin: 0;
padding: 50px 20px;
display: flex;
justify-content: center;
min-height: 100vh;
}

.main-card {
background: #ffffffcc;
backdrop-filter: blur(8px);
padding: 30px;
border-radius: 20px;
box-shadow: 0 4px 20px rgba(255, 180, 210, 0.3);
border: 2px solid #ffc8e0;
width: 100%;
max-width: 400px;
height: fit-content;
}

.header-title {
background: linear-gradient(90deg, #ff85b3, #ffb347, #85d4a8, #85c1e9);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
background-clip: text;
font-size: 18px;
font-weight: bold;
text-align: center;
margin-top: 0;
margin-bottom: 8px;
}

.btn-link {
display: block;
text-align: center;
margin-bottom: 25px;
color: #ff85b3;
text-decoration: none;
font-size: 14px;
font-weight: 600;
}

.btn-link:hover {
color: #ff5599;
text-decoration: underline;
}

form {
display: flex;
flex-direction: column;
gap: 10px;
margin-bottom: 25px;
}

label {
font-weight: 600;
font-size: 14px;
color: #ff85b3;
}

input[type="number"] {
padding: 10px 12px;
border: 2px solid #ffc8e0;
border-radius: 10px;
font-size: 16px;
font-family: 'Prompt', sans-serif; /* ✅ เปลี่ยน 3 */
outline: none;
transition: border-color 0.2s;
background-color: #fff8fb;
color: #555;
}

input[type="number"]:focus {
border-color: #ff85b3;
background-color: #fff0f7;
}

input[type="submit"] {
background: linear-gradient(90deg, #ff85b3, #ffb347, #85d4a8, #85c1e9);
background-size: 200% auto;
color: white;
border: none;
padding: 12px;
border-radius: 10px;
font-size: 16px;
font-family: 'Prompt', sans-serif; /* ✅ เปลี่ยน 4 */
font-weight: bold;
cursor: pointer;
transition: background-position 0.4s ease, transform 0.1s;
}

input[type="submit"]:hover {
background-position: right center;
transform: scale(1.02);
}

input[type="submit"]:active {
transform: scale(0.98);
}

.result-container {
margin-top: 20px;
padding-top: 20px;
border-top: 2px dashed #ffc8e0;
line-height: 2;
font-size: 16px;
text-align: center;
}

.result-header {
background: linear-gradient(90deg, #ff85b3, #ffb347, #85d4a8, #85c1e9);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
background-clip: text;
font-size: 20px;
font-weight: bold;
margin-bottom: 12px;
}

/* แต่ละแถวสูตรคูณสลับสีพาสเทล */
.row-1 { color: #ff85b3; }
.row-2 { color: #ff9a5c; }
.row-3 { color: #f5c518; }
.row-4 { color: #85d4a8; }
.row-5 { color: #85c1e9; }
.row-6 { color: #c39bd3; }
</style>
</head>
<body>

<div class="main-card">

<?php
echo "<h1 class='header-title'>งานที่ 1  มาลัยวดี รอดแผ้วพาล BIT2/4 เลขที่ 30</h1>";
?>

<a href="index.php" class="btn-link">🔁 Go to For Loop</a>

<form action="" method="get">
<label for="num">🍭 เลขแม่สูตรคูณ (While Loop)</label>
<input type="number" name="num" id="num" required value="<?php echo isset($_GET['num']) ? htmlspecialchars($_GET['num']) : ''; ?>">
<input type="submit" value="✨ คำนวณ">
</form>

<?php
if(isset($_GET["num"])){
    $num = $_GET["num"];
    $colors = ['row-1','row-2','row-3','row-4','row-5','row-6'];

    echo "<div class='result-container'>";
    echo "<div class='result-header'>🌈 สูตรคูณแม่ $num</div>";

    $i = 1;
    while($i <= 12){
        $colorClass = $colors[($i - 1) % 6];
        echo "<span class='$colorClass'>" . $num . " x " . $i . " = " . ($num * $i) . "</span><br>";
        $i++;
    }

    echo "</div>";
}
?>

</div>

</body>
</html>