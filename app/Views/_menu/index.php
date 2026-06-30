<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .container{
            background:#ffffff;
            padding:35px;
            border-radius:15px;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);
            width:370px;
        }

        h1{
            text-align:center;
            color:#1565C0;
            margin-bottom:25px;
        }

        ul{
            list-style:none;
        }

        li{
            margin-bottom:15px;
        }

        a{
            display:block;
            text-decoration:none;
            background:#2196F3;
            color:white;
            padding:14px;
            border-radius:10px;
            text-align:center;
            font-weight:bold;
            transition:0.3s ease;
        }

        a:hover{
            background:#1565C0;
            transform:translateY(-3px);
            box-shadow:0 6px 12px rgba(33,150,243,0.4);
        }

        a:active{
            transform:scale(0.98);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Menu do Sistema</h1>

    <ul>
        <?php foreach($lista as $item) : ?>
            <li>
                <?= anchor(
                    $item . 'Controller/index',
                    $item
                ) ?>
            </li>
        <?php endforeach ?>
    </ul>
</div>

</body>
</html>