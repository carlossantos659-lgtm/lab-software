<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gêneros</title>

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

.form-genero{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
}

input[type="text"]{
    flex:1;
    min-width:250px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    background:#FFF176;
    color:#333;
    border:none;
    padding:12px 20px;
    border-radius:8px;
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

.genero-link{
    color:#4CAF50;
    font-weight:bold;
    text-decoration:none;
}

.genero-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>📚 Cadastro de Gêneros</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Gênero</h3>

    <?=form_open('GeneroController/salvar', ['class'=>'form-genero'])?>

        <input
            type="text"
            name="nome"
            placeholder="Digite o nome do gênero"
            required
        >

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Gêneros Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($generos as $g) : ?>

            <tr>

                <td><?=$g['id']?></td>

                <td>
                    <?=anchor(
                        'GeneroController/editar/'.$g['id'],
                        $g['nome'],
                        ['class'=>'genero-link']
                    )?>
                </td>

            </tr>

        <?php endforeach ?>

        </tbody>

    </table>

</div>

</body>
</html>