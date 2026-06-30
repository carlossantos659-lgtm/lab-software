<<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editoras</title>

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
        max-width:1000px;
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
        margin:20px 0 10px;
    }

    .btn-home{
        display:inline-block;
        padding:12px 18px;
        background:#2196F3;
        color:#fff;
        text-decoration:none;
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

    form p{
        margin-bottom:15px;
    }

    label{
        display:block;
        margin-bottom:6px;
        font-weight:bold;
        color:#333;
    }

    input{
        width:100%;
        padding:12px;
        border:2px solid #90CAF9;
        border-radius:8px;
        outline:none;
        transition:.3s;
    }

    input:focus{
        border-color:#2196F3;
        box-shadow:0 0 8px rgba(33,150,243,.3);
    }

    button{
        background:#2196F3;
        color:#fff;
        border:none;
        padding:12px 20px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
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
        text-align:left;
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

    .editora-link{
        color:#1565C0;
        text-decoration:none;
        font-weight:bold;
    }

    .editora-link:hover{
        color:#0D47A1;
        text-decoration:underline;
    }
</style>

</head>
<body>

<div class="container">

    <h2>🏢 Cadastro de Editoras</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Nova Editora</h3>

    <?=form_open('EditoraController/salvar')?>

        <p>
            <label>Nome</label>
            <input
                name="nome"
                type="text"
                placeholder="Digite o nome da editora"
                required
            >
        </p>

        <p>
            <label>E-mail</label>
            <input
                name="email"
                type="email"
                placeholder="Digite o e-mail"
                required
            >
        </p>

        <p>
            <label>Telefone</label>
            <input
                name="telefone"
                type="text"
                placeholder="Digite o telefone"
                required
            >
        </p>

        <p>
            <button type="submit">
                Cadastrar
            </button>
        </p>

    <?=form_close()?>

    <h3>📋 Editoras Cadastradas</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>E-MAIL</th>
                <th>TELEFONE</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($editoras as $e) : ?>
                <tr>

                    <td><?=$e['id']?></td>

                    <td>
                        <?=anchor(
                            'EditoraController/editar/'.$e['id'],
                            $e['nome'],
                            ['class'=>'editora-link']
                        )?>
                    </td>

                    <td><?=$e['email']?></td>

                    <td><?=$e['telefone']?></td>

                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

</div>

</body>
</html>