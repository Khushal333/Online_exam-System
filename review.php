<?php
session_start();
include("database.php"); // Assumes this sets up $conn

if (isset($_POST['submit']) && $_POST['submit'] == 'Finish') {
    mysqli_query($conn, "DELETE FROM mst_useranswer WHERE sess_id='" . session_id() . "'") or die(mysqli_error($conn));
    unset($_SESSION['qn']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Online Quiz - Review Quiz</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");

echo "<h1 class='head1'> Review Test Question</h1>";

// Initialize question number
if (!isset($_SESSION['qn'])) {
    $_SESSION['qn'] = 0;
} elseif (isset($_POST['submit']) && $_POST['submit'] == 'Next Question') {
    $_SESSION['qn']++;
}

// Fetch user answers
$rs = mysqli_query($conn, "SELECT * FROM mst_useranswer WHERE sess_id='" . session_id() . "'") or die(mysqli_error($conn));

$total = mysqli_num_rows($rs);
if ($_SESSION['qn'] >= $total) {
    $_SESSION['qn'] = 0; // Reset if out of bounds
}

mysqli_data_seek($rs, $_SESSION['qn']);
$row = mysqli_fetch_row($rs);

echo "<form name='myfm' method='post' action='review.php'>";
echo "<table width='100%'><tr><td width='30'>&nbsp;</td><td><table border='0'>";
$n = $_SESSION['qn'] + 1;
echo "<tr><td><span class='style2'>Que $n: $row[2]</span></td></tr>";
echo "<tr><td class='" . ($row[7] == 1 ? 'tans' : 'style8') . "'>$row[3]</td></tr>";
echo "<tr><td class='" . ($row[7] == 2 ? 'tans' : 'style8') . "'>$row[4]</td></tr>";
echo "<tr><td class='" . ($row[7] == 3 ? 'tans' : 'style8') . "'>$row[5]</td></tr>";
echo "<tr><td class='" . ($row[7] == 4 ? 'tans' : 'style8') . "'>$row[6]</td></tr>";

if ($_SESSION['qn'] < $total - 1) {
    echo "<tr><td><input type='submit' name='submit' value='Next Question'></td></tr>";
} else {
    echo "<tr><td><input type='submit' name='submit' value='Finish'></td></tr>";
}

echo "</table></td></tr></table>";
echo "</form>";
?>
</body>
</html>