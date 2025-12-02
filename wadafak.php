<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body {
            background-color: black;
            color: lightblue;
            font-family: Arial, sans-serif;
        }
        .menu {
            display: none;
            position: absolute;
            top: 50px;
            left: 10px;
            background-color: lightblue;
            padding: 10px;
            border-radius: 5px;
        }
        .menu a {
            display: block;
            color: black;
            text-decoration: none;
            margin: 5px 0;
        }
        .menu-button {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: lightblue;
            color: black;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
    <script>
        function toggleMenu() {
            var menu = document.getElementById('menu');
            if (menu.style.display === 'none' || menu.style.display === '') {
                menu.style.display = 'block';
            } else {
                menu.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <button class="menu-button" onclick="toggleMenu()">Menu</button>
    <div id="menu" class="menu">
        <a href="#home">Home</a>
        <a href="#store">Store</a>
        <a href="#about">About Us</a>
        <a href="#copyright">Copyright</a>
    </div>

    <div id="home">
        <h1>Welcome to Football Challenge</h1>
        <p>This is the home page.</p>
    </div>
    <div id="store">
        <h1>Store</h1>
        <p>Check out our store.</p>
    </div>
    <div id="about">
        <h1>About Us</h1>
        <p>Learn more about us.</p>
    </div>
    <div id="copyright">
        <h1>Copyright</h1>
        <p>All rights reserved.</p>
    </div>
</body>
</html>