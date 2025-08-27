<?php
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Online Quiz - Result</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
include("database.php"); // This should define $conn (not $cn)

// Check if user is logged in
if (!isset($_SESSION['login'])) {
    echo "<h1 class='head1'>Please log in to view results.</h1>";
    exit;
}

$login = $_SESSION['login'];

$query = "
    SELECT t.test_name, t.total_que, r.test_date, r.score 
    FROM mst_test t 
    JOIN mst_result r ON t.test_id = r.test_id 
    WHERE r.login = ?
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $login);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

echo "<h1 class='head1'> Result </h1>";

if (mysqli_num_rows($result) < 1) {
    echo "<br><br><h1 class='head1'> You have not given any quiz</h1>";
    exit;
}

echo "<table border='1' align='center'><tr class='style2'>
<td width='300'>Test Name</td><td>Total<br>Question</td><td>Score</td></tr>";

while ($row = mysqli_fetch_row($result)) {
    echo "<tr class='style8'><td>$row[0]</td><td align='center'>$row[1]</td><td align='center'>$row[3]</td></tr>";
}

echo "</table>";
?>
</body>
</html>