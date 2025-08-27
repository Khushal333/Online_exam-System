<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .top-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: url('image/topbkg.jpg') no-repeat center;
        background-size: cover;
        padding: 10px 20px;
        color: white;
    }

    .logo {
        font-size: 34px;
        font-weight: bold;
    }

    .top-right-img img {
        height: 65px;
        border-radius: 5px;
    }

    .blackbar {
        width: 100%;
        height: 15px;
        background-color: #000;
    }

    /* .navbar {
        width: 100%;
        background-color: white;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        font-size: 14px;
    } */

    .navbar a {
        color: #00d5ff;
        text-decoration: none;
        margin-left: 15px;
    }

    .navbar a:hover {
        text-decoration: underline;
    }
</style>

<!-- Header -->
<div class="top-header">
    <div class="logo">📝 Online Quiz System</div>
    <div class="top-right-img">
        <img src="image/topright.jpg" alt="Top Image">
    </div>
</div>

<!-- Black bar -->
<!-- <div class="blackbar"></div> -->

<!-- Navigation -->
<div class="navbar">
    <div>
        <?php @$_SESSION['login']; error_reporting(1); ?>
    </div>
    <div>
        <?php
        if (isset($_SESSION['login'])) {
            echo '<strong><a href="index.php" style="color:black;font-weight:bold; text-decoration:none;">Home </a>|<a href="signout.php" style="color:black;font-weight:bold; text-decoration:none;">Sign Out</a></strong>';
        } else {
            echo '&nbsp;';
        }
        ?>
    </div>
</div>