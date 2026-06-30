<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Autores</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial, Helvetica, sans-serif;
    }

    body{
        background:linear-gradient(135deg,#E3F2FD,#BBDEFB);
        padding:30px;
    }

    .container{
        max-width:850px;
        margin:auto;
        background:#fff;
        padding:30px;
        border-radius:15px;
        box-shadow:0 8px 20px rgba(0,0,0,.15);
    }

    h2{
        color:#1565C0;
        text-align:center;
        margin-bottom:20px;
    }

    h3{
        color:#1976D2;
        margin-top:20px;
        margin-bottom:10px;
    }

    .btn-home{
        display:inline-block;
        background:#2196F3;
        color:#fff;
        text-decoration:none;
        padding:12px 18px;
        border-radius:8px;
        font-weight:bold;
        transition:.3s;
    }

    .btn-home:hover{
        background:#1565C0;
        transform:translateY(-2px);
    }

    hr{
        margin:20px 0;
        border:1px solid #BBDEFB;
    }

    form{
        display:flex;
        gap:10px;
        align-items:center;
        flex-wrap:wrap;
    }

    label{
        font-weight:bold;
        color:#333;
    }

    input[type="text"]{
        flex:1;
        min-width:250px;
        padding:12px;
        border:2px solid #90CAF9;
        border-radius:8px;
        outline:none;
        transition:.3s;
    }

    input[type="text"]:focus{
        border-color:#2196F3;
        box-shadow:0 0 8px rgba(33,150,243,.3);
    }

    button{
        background:#2196F3;
        color:#fff;
        border:none;
        padding:12px 18px;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
        transition:.3s;
    }

    button:hover{
        background:#1565C0;
        transform:translateY(-2px);
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
        overflow:hidden;
        border-radius:10px;
    }

    th{
        background:#1976D2;
        color:#fff;
        padding:14px;
    }

    td{
        padding:14px;
        border-bottom:1px solid #E3F2FD;
    }

    tr:nth-child(even){
        background:#F5FAFF;
    }

    tr:hover{
        background:#E3F2FD;
    }

    .autor-link{
        color:#1565C0;
        font-weight:bold;
        text-decoration:none;
    }

    .autor-link:hover{
        color:#0D47A1;
        text-decoration:underline;
    }
</style>
</head>
<body>

<div class="container">

    <h2>📚 Autor</h2>

    <?=
        anchor(
            'HomeController/index',
            '🏠 Home',
            ['class' => 'btn-home']
        )
    ?>

    <hr>

    <h3>➕ Novo Autor</h3>

    <?=form_open('AutorController/salvar/')?>

        <label><strong>Nome:</strong></label>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do autor"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Lista de Autores</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($autores as $a) : ?>
                <tr>
                    <td><?=$a['id']?></td>

                    <td>
                        <?=anchor(
                            'AutorController/editar/'.$a['id'],
                            $a['nome'],
                            ['class' => 'autor-link']
                        )?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>