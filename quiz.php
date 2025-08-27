<?php
session_start();
error_reporting(1);
include("database.php");
extract($_POST);
extract($_GET);
extract($_SESSION);

if (isset($subid) && isset($testid)) {
    $_SESSION['sid'] = $subid;
    $_SESSION['tid'] = $testid;
    header("location:quiz.php");
    exit;
}

if (!isset($_SESSION['sid']) || !isset($_SESSION['tid'])) {
    header("location: index.php");
    exit;
}

$tid = $_SESSION['tid'];
$login = $_SESSION['login'];

$query = "SELECT * FROM mst_question WHERE test_id=$tid";
$rs = mysqli_query($conn, $query) or die(mysqli_error($conn));

if (!isset($_SESSION['qn'])) {
    $_SESSION['qn'] = 0;
    mysqli_query($conn, "DELETE FROM mst_useranswer WHERE sess_id='" . session_id() . "'") or die(mysqli_error($conn));
    $_SESSION['trueans'] = 0;
} else {
    if ($submit == 'Next Question' && isset($ans)) {
        mysqli_data_seek($rs, $_SESSION['qn']);
        $row = mysqli_fetch_row($rs);

        mysqli_query($conn, "INSERT INTO mst_useranswer(sess_id, test_id, que_des, ans1, ans2, ans3, ans4, true_ans, your_ans)
            VALUES ('" . session_id() . "', $tid, '$row[2]', '$row[3]', '$row[4]', '$row[5]', '$row[6]', '$row[7]', '$ans')")
            or die(mysqli_error($conn));

        if ($ans == $row[7]) {
            $_SESSION['trueans']++;
        }
        $_SESSION['qn']++;
    } else if ($submit == 'Get Result' && isset($ans)) {
        mysqli_data_seek($rs, $_SESSION['qn']);
        $row = mysqli_fetch_row($rs);

        mysqli_query($conn, "INSERT INTO mst_useranswer(sess_id, test_id, que_des, ans1, ans2, ans3, ans4, true_ans, your_ans)
            VALUES ('" . session_id() . "', $tid, '$row[2]', '$row[3]', '$row[4]', '$row[5]', '$row[6]', '$row[7]', '$ans')")
            or die(mysqli_error($conn));

        if ($ans == $row[7]) {
            $_SESSION['trueans']++;
        }

        echo "<h1 class=head1> Result</h1>";
        $_SESSION['qn']++;

        echo "<table align=center>";
        echo "<tr class=tot><td>Total Questions<td> $_SESSION[qn]</tr>";
        echo "<tr class=tans><td>Correct Answers<td> $_SESSION[trueans]</tr>";
        $w = $_SESSION['qn'] - $_SESSION['trueans'];
        echo "<tr class=fans><td>Wrong Answers<td> $w</tr>";
        echo "</table>";

        mysqli_query($conn, "INSERT INTO mst_result(login, test_id, test_date, score)
            VALUES ('$login', $tid, '" . date("Y-m-d") . "', $_SESSION[trueans])") or die(mysqli_error($conn));

        echo "<h1 align=center><a href=review.php>Review Questions</a></h1>";

        // Clear session
        unset($_SESSION['qn']);
        unset($_SESSION['sid']);
        unset($_SESSION['tid']);
        unset($_SESSION['trueans']);
        exit;
    }
}

$rs = mysqli_query($conn, "SELECT * FROM mst_question WHERE test_id=$tid") or die(mysqli_error($conn));
if ($_SESSION['qn'] > mysqli_num_rows($rs) - 1) {
    unset($_SESSION['qn']);
    echo "<h1 class=head1>Some Error Occurred</h1>";
    session_destroy();
    echo "Please <a href=index.php>Start Again</a>";
    exit;
}

mysqli_data_seek($rs, $_SESSION['qn']);
$row = mysqli_fetch_row($rs);
?>
<!DOCTYPE html>
<html>
<head>
<title>Online Quiz</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php include("header.php"); ?>

<form name="myfm" method="post" action="quiz.php">
    <table width="100%">
        <tr>
            <td width="30">&nbsp;</td>
            <td>
                <table border="0">
                    <?php
                    $n = $_SESSION['qn'] + 1;
                    echo "<tr><td><span class=style2>Q$n: $row[2]</span></td></tr>";
                    echo "<tr><td class=style8><input type=radio name=ans value=1> $row[3]</td></tr>";
                    echo "<tr><td class=style8><input type=radio name=ans value=2> $row[4]</td></tr>";
                    echo "<tr><td class=style8><input type=radio name=ans value=3> $row[5]</td></tr>";
                    echo "<tr><td class=style8><input type=radio name=ans value=4> $row[6]</td></tr>";

                    if ($_SESSION['qn'] < mysqli_num_rows($rs) - 1)
                        echo "<tr><td><input type=submit name=submit value='Next Question'></td></tr>";
                    else
                        echo "<tr><td><input type=submit name=submit value='Get Result'></td></tr>";
                    ?>
                </table>
            </td>
        </tr>
    </table>
</form>

</body>
</html>