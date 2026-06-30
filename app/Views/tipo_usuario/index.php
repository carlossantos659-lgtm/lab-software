<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tipos de Usuário</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4fff4;
    padding:30px;
}

.container{
    max-width:800px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#4CAF50;
    margin-bottom:20px;
}

h3{
    color:#4CAF50;
    margin:20px 0 10px;
}

.btn-home{
    display:inline-block;
    padding:10px 15px;
    background:#FFF176;
    color:#333;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.btn-home:hover{
    background:#81C784;
    color:white;
}

hr{
    margin:20px 0;
    border:1px solid #ddd;
}

form p{
    display:flex;
    gap:10px;
    align-items:center;
    flex-wrap:wrap;
}

label{
    font-weight:bold;
    color:#333;
}

input{
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    flex:1;
    min-width:200px;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#FFF176;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#81C784;
    color:white;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#81C784;
    color:white;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.tipo-link{
    color:#4CAF50;
    font-weight:bold;
    text-decoration:none;
}

.tipo-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>👤 Tipos de Usuário</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Tipo de Usuário</h3>

    <?=form_open('TipoUsuarioController/salvar')?>

        <p>
            <label>Nome</label>

            <input
                name="nome"
                type="text"
                placeholder="Digite o tipo de usuário"
                required
            >

            <button type="submit">
                Cadastrar
            </button>
        </p>

    <?=form_close()?>

    <h3>📋 Tipos Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($tipos_Usuario as $t) : ?>

            <tr>

                <td><?=$t['id']?></td>

                <td>
                    <?=anchor(
                        'TipoUsuarioController/editar/'.$t['id'],
                        $t['nome'],
                        ['class'=>'tipo-link']
                    )?>
                </td>

            </tr>

        <?php endforeach ?>

        </tbody>

    </table>

</div>

</body>
</html>