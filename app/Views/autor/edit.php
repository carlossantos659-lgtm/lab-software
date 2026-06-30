<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Autor</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        background:linear-gradient(135deg,#E3F2FD,#BBDEFB);
        display:flex;
        justify-content:center;
        align-items:center;
        min-height:100vh;
    }

    .container{
        width:450px;
        background:#fff;
        padding:30px;
        border-radius:15px;
        box-shadow:0 8px 20px rgba(0,0,0,.15);
    }

    h2{
        text-align:center;
        color:#1565C0;
        margin-bottom:15px;
    }

    hr{
        margin-bottom:20px;
        border:1px solid #BBDEFB;
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:bold;
        color:#333;
    }

    input[type="text"]{
        width:100%;
        padding:12px;
        border:2px solid #90CAF9;
        border-radius:8px;
        margin-bottom:20px;
        transition:.3s;
        outline:none;
    }

    input[type="text"]:focus{
        border-color:#2196F3;
        box-shadow:0 0 8px rgba(33,150,243,.3);
    }

    .botoes{
        display:flex;
        gap:10px;
    }

    button,
    .btn-voltar{
        flex:1;
        padding:12px;
        border:none;
        border-radius:8px;
        text-align:center;
        text-decoration:none;
        font-weight:bold;
        cursor:pointer;
        transition:.3s;
    }

    button{
        background:#2196F3;
        color:#fff;
    }

    button:hover{
        background:#1565C0;
        transform:translateY(-2px);
    }

    .btn-voltar{
        background:#64B5F6;
        color:#fff;
    }

    .btn-voltar:hover{
        background:#1976D2;
        transform:translateY(-2px);
    }
</style>
</head>
<body>

<div class="container">

    <h2>✏️ Editar Autor #<?=$autor['id']?></h2>

    <hr>

    <?=form_open('AutorController/salvar')?>

        <input
            type="hidden"
            name="id"
            value="<?=$autor['id']?>"
        >

        <label>Nome do Autor</label>

        <input
            type="text"
            name="nome"
            value="<?=$autor['nome']?>"
            required
        >

        <div class="botoes">
            <button type="submit">
                Atualizar
            </button>

            <?=anchor(
                'AutorController/index',
                'Voltar',
                ['class' => 'btn-voltar']
            )?>
        </div>

    <?=form_close()?>

</div>

</body>
</html>