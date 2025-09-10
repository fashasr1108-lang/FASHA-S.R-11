<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Fasha XI PPLG 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <img src="logo.jpg" alt="Foto Profile" class="profile-photo-header">
            <h1>SELAMAT DATANG DI WEBSITE FASHA XI PPLG 1 !!!</h1>
        </header>
        
        <div class="content-wrapper">
            <nav class="sidebar">
                <h3>MENU</h3>
                <ul>
                    <li><a href="?page=index2" class="<?= (!isset($_GET['page']) || $_GET['page'] == 'home') ? 'active' : '' ?>">Home</a></li>
                    <li><a href="?page=profile" class="<?= (isset($_GET['page']) && $_GET['page'] == 'profile') ? 'active' : '' ?>">Profile</a></li>
                    <li><a href="?page=media" class="<?= (isset($_GET['page']) && $_GET['page'] == 'media') ? 'active' : '' ?>">Media Sosial</a></li>
                    <li><a href="?page=kubus" class="<?= (isset($_GET['page']) && $_GET['page'] == 'kubus') ? 'active' : '' ?>">Hitung Kubus</a></li>
                </ul>
            </nav>
            
            <main class="main-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'home';
                
                switch($page) {
                    case 'profile':
                        include 'profile.php';
                        break;
                    case 'media':
                        include 'media.php';
                        break;
                    case 'kubus':
                        include 'kubus.php';
                        break;
                    default:
                        include 'index2.php';
                        break;
                }
                ?>
            </main>
        </div>
        
        <footer>
            <p>Copyright by Fasha</p>
        </footer>
    </div>
</body>
</html>