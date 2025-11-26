<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'BlackNova Traders' ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            background: #000;
            color: #0f0;
            padding: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #001100;
            border: 2px solid #0f0;
            padding: 20px;
        }

        h1, h2, h3 {
            color: #0ff;
            margin-bottom: 15px;
            text-shadow: 0 0 10px #0ff;
        }

        a {
            color: #0ff;
            text-decoration: none;
        }

        a:hover {
            color: #fff;
            text-shadow: 0 0 5px #0ff;
        }

        button, input[type="submit"] {
            background: #003300;
            color: #0f0;
            border: 1px solid #0f0;
            padding: 10px 20px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }

        button:hover, input[type="submit"]:hover {
            background: #005500;
            box-shadow: 0 0 10px #0f0;
        }

        input[type="text"], input[type="password"], input[type="email"], input[type="number"] {
            background: #001100;
            border: 1px solid #0f0;
            color: #0f0;
            padding: 10px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            width: 100%;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            border: 1px solid #0f0;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #003300;
            color: #0ff;
        }

        .error {
            color: #f00;
            background: #330000;
            border: 1px solid #f00;
            padding: 10px;
            margin: 10px 0;
        }

        .success {
            color: #0f0;
            background: #003300;
            border: 1px solid #0f0;
            padding: 10px;
            margin: 10px 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .panel {
            background: #002200;
            border: 1px solid #0f0;
            padding: 15px;
        }

        .nav {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #0f0;
        }

        .nav a {
            margin-right: 20px;
        }

        .stat-bar {
            background: #001100;
            border: 1px solid #0f0;
            height: 20px;
            position: relative;
            margin: 5px 0;
        }

        .stat-bar-fill {
            background: #0f0;
            height: 100%;
            box-shadow: 0 0 10px #0f0;
        }

        .stat-bar-text {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($content)): ?>
            <?= $content ?>
        <?php else: ?>
            <!-- Content goes here -->
        <?php endif; ?>
    </div>

    <script>
        // Global helper functions
        function post(url, data) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(r => r.json());
        }

        function showMessage(message, type = 'success') {
            const div = document.createElement('div');
            div.className = type;
            div.textContent = message;
            document.querySelector('.container').insertBefore(
                div,
                document.querySelector('.container').firstChild
            );
            setTimeout(() => div.remove(), 5000);
        }
    </script>
</body>
</html>
