<?php
session_start();
?>

<html>
    <head>
        <title>zomato order</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <header>
            <h1 class="logo">Zomoto</h1>
            <nav>
                <?php 
                if(isset($_SESSION['users']))
                    {
                        echo "<span> Welcome".$SESSION['users']."</span>";
                        echo "<a herf='logout.php>Logout</a>";
                    }
                    else 
                        {
                            echo "<button onclick='openLogin()'>Login</button>";
                        }
                        ?>
            </nav>
        </header>


        <section class="hero">
            <h2>Discover the best food & Drinks</h2>
            <input type="text" placeholder="Search For A Resturant or Food">
            <button>Order Now</button>
        </section>

        <!-- Login POPUP -->
         <div class="popup" id="loginPopup">
            <div class="pop-content">
                <span class="close" onclick="closeLogin()">Close</span>
<h2>Login</h2>
<form action="login.php" method="POST">
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" class="loginbtn">LOGIN</button>
</form>

<p>Don't have an account</p>
<a href="register.php">Create Account</a>
            </div>
         </div>

         <script>
            function openLogin()
            {
                document.getElementById("loginPopup").style.display="flex";
            }
            function closeLogin()
            {
                document.getElementById("loginPopup").style.display="none"
            }
         </script>
    </body>
</html>