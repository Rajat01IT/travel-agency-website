<style>

.navbar{
background:#0d1b2a;
padding:15px 0;
font-family:Arial, sans-serif;
position:fixed;
top:15px;
left:50%;
transform:translateX(-50%);
width:95%;
max-width:1200px;
border-radius:50px;
z-index:1000;
}

.navbar-container{
width:90%;
margin:auto;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo a{
color:white;
font-size:22px;
font-weight:bold;
text-decoration:none;
}

.logo-icon{
margin-right:5px;
}

.nav-links{
display:flex;
list-style:none;
gap:25px;
margin:0;
padding:0;
align-items:center;
}

.nav-links a{
color:white;
text-decoration:none;
font-weight:500;
transition:.3s;
}

.nav-links a:hover{
color:#00b4d8;
}

.btn-register{
background:#00b4d8;
padding:8px 15px;
border-radius:5px;
}

.btn-admin{
background:#ffb703;
padding:8px 15px;
border-radius:5px;
color:black !important;
}

.logout-btn{
background:#ef233c;
border:none;
color:white;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
transition:.3s;
}

.logout-btn:hover{
background:#d90429;
}

.menu-toggle{
display:none;
color:white;
font-size:24px;
cursor:pointer;
}

@media(max-width:768px){

.nav-links{
display:none;
flex-direction:column;
background:#0d1b2a;
position:absolute;
top:70px;
width:100%;
left:0;
padding:20px;
text-align:center;
}

.nav-links.active{
display:flex;
}

.menu-toggle{
display:block;
}

}

</style>


<!-- Navigation Bar -->
<nav class="navbar">

    <div class="navbar-container">

        <div class="logo">
            <a href="<?= BASE_URL ?>/index.php">
                ✈️ Ghumo Travel
            </a>
        </div>

        <div class="menu-toggle" id="menu-toggle">
            ☰
        </div>

        <ul class="nav-links" id="nav-links">

            <li>
                <a href="<?= BASE_URL ?>/index.php">Home</a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/packages.php">Packages</a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/contact.php">Contact</a>
            </li>

            <?php if(isset($_SESSION['user_id'])): ?>

                <?php if($_SESSION['role']==='admin'): ?>

                    <li>
                        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn-admin">
                            Dashboard
                        </a>
                    </li>

                <?php else: ?>

                    <li>
                        <a href="<?= BASE_URL ?>/user/bookings.php">
                            My Bookings
                        </a>
                    </li>

                <?php endif; ?>

                <li>

                    <form method="POST" action="<?= BASE_URL ?>/logout.php">

                        <input 
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                        <button type="submit" class="logout-btn">
                            Logout
                        </button>

                    </form>

                </li>

            <?php else: ?>

                <li>
                    <a href="<?= BASE_URL ?>/user/login.php">
                        Login
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/user/register.php" class="btn-register">
                        Register
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </div>

</nav>


<script>

document.getElementById("menu-toggle")
.addEventListener("click",function(){

document.getElementById("nav-links")
.classList.toggle("active");

});

</script>
