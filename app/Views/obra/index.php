<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Obras</title>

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
    max-width:900px;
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

form{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:flex-end;
}

label{
    font-weight:bold;
    color:#333;
    display:block;
    margin-bottom:5px;
}

input,
select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    min-width:200px;
}

button{
    padding:12px 20px;
    background:#FFF176;
    border:none;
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

.obra-link{
    color:#4CAF50;
    font-weight:bold;
    text-decoration:none;
}

.obra-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>📖 Cadastro de Obras</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Nova Obra</h3>

    <?=form_open('ObraController/salvar')?>

        <div>
            <label>Título</label>
            <input type="text" name="titulo" required>
        </div>

        <div>
            <label>Gênero</label>
            <select name="id_genero" required>
                <option disabled selected>Selecione...</option>
                <?php foreach($generos as $g) : ?>
                    <option value="<?=$g['id']?>">
                        <?=$g['nome']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div>
            <button type="submit">
                Cadastrar
            </button>
        </div>

    <?=form_close()?>

    <h3>📋 Obras Cadastradas</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>TÍTULO</th>
                <th>GÊNERO</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($obras as $obra) : ?>
            <tr>

                <td><?=$obra['id']?></td>

                <td>
                    <?=anchor(
                        'ObraController/editar/'.$obra['id'],
                        $obra['titulo'],
                        ['class'=>'obra-link']
                    )?>
                </td>

                <td>
                    <?php foreach($generos as $genero) : ?>
                        <?php if($obra['id_genero'] == $genero['id']) : ?>
                            <?=$genero['nome']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>

            </tr>
        <?php endforeach ?>

        </tbody>

    </table>

</div>

</body>
</html>