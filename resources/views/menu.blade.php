<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Times New Roman', Times, serif;
        }

        .menu-container {
            max-width: 800px;
            margin: auto;
            padding-top: 50px;
        }

        .menu-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .menu-item {
            display: inline-block;
            margin-right: 10px;
        }

        .menu-link {
            text-decoration: none;
            color: #333;
            font-size: 20px;
            transition: color 0.3s;
            padding: 10px 20px;
            background-color: #fff;
            border: 2px solid #333;
            border-radius: 5px;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .menu-link:hover {
            background-color: #4CAF50;
            color: #fff;
            border-color: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <ul class="menu-list">
            <li class="menu-item">
                <a href="/" class="menu-link">Combat Helper</a>
            </li>
            <li class="menu-item">
                <a href="/worldbuilder" class="menu-link">World Builder</a>
            </li>
        </ul>
    </div>
</body>
</html>
