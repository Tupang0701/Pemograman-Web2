```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemrograman Web 2 - Pertemuan 1</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            max-width: 760px;
            margin: 48px auto;
            padding: 0 20px;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background-color: #f3f4f6;
        }

        .container {
            padding: 30px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-bottom: 5px;
            color: #1d4ed8;
        }

        p {
            margin-top: 0;
            color: #6b7280;
        }

        ul {
            padding: 0;
            list-style: none;
        }

        li {
            margin: 12px 0;
        }

        a {
            display: block;
            padding: 14px 18px;
            color: #ffffff;
            text-decoration: none;
            background-color: #2563eb;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        a:hover {
            background-color: #1d4ed8;
        }

        @media (max-width: 600px) {
            body {
                margin: 20px auto;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Pemrograman Web 2</h1>
        <p>Pertemuan 1: Pengenalan PHP</p>

        <ul>
            <li>
                <a href="latihan1.php">
                    Latihan 1 - Variabel Lokal dan Global
                </a>
            </li>

            <li>
                <a href="latihan2.php">
                    Latihan 2 - Kata Kunci Global
                </a>
            </li>

            <li>
                <a href="latihan3.php">
                    Latihan 3 - Konstanta dan Luas Lingkaran
                </a>
            </li>

            <li>
                <a href="latihan4.php">
                    Latihan 4 - PHP di dalam HTML
                </a>
            </li>
        </ul>

    </div>

</body>
</html>
```