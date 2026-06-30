<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Tipo de Usuário</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4fff4;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:20px;
}

.container{
    width:100%;
    max-width:500px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#4CAF50;
    margin-bottom:15px;
}

hr{
    margin-bottom:20px;
    border:1px solid #ddd;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
    color:#333;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:15px;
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
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    transition:.3s;
}

button{
    background:#81C784;
    color:white;
}

button:hover{
    background:#66BB6A;
}

.btn-voltar{
    background:#FFF176;
    color:#333;
}

.btn-voltar:hover{
    background:#FFD54F;
}
</style>
</head>
<body>

<div class="container">

    <h2>👤 Tipo de Usuário #<?=$tipos_Usuario['id']?></h2>

    <hr>

    <?=form_open('TipoUsuarioController/salvar')?>

        <label>Nome</label>

        <input
            type="text"
            name="nome"
            value="<?=$tipos_Usuario['nome']?>"
            required
        >

        <input
            type="hidden"
            name="id"
            value="<?=$tipos_Usuario['id']?>"
        >

        <div class="botoes">

            <button type="submit">
                Atualizar
            </button>

            <?=anchor(
                'TipoUsuarioController/index',
                'Voltar',
                ['class'=>'btn-voltar']
            )?>

        </div>

    <?=form_close()?>

</div>

</body>
</html>