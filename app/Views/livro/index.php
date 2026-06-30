<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Livros</title>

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
    max-width:1100px;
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
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

label{
    font-weight:bold;
    color:#333;
}

input,
select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    grid-column:1 / -1;
    padding:12px;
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

.livro-link{
    color:#4CAF50;
    font-weight:bold;
    text-decoration:none;
}

.livro-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>📚 Cadastro de Livros</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Livro</h3>

    <?=form_open('LivroController/salvar')?>

        <div>
            <label>ISBN</label>
            <input type="number" name="isbn" required>
        </div>

        <div>
            <label>Quantidade de páginas</label>
            <input type="number" name="paginas" required>
        </div>

        <div>
            <label>Ano</label>
            <input type="number" name="ano" required>
        </div>

        <div>
            <label>Obra</label>
            <select name="id_obra" required>
                <option value="" disabled selected>Selecione...</option>
                <?php foreach($Obra as $o) : ?>
                    <option value="<?=$o['id']?>">
                        <?=$o['titulo']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div>
            <label>Editora</label>
            <select name="id_editora" required>
                <option value="" disabled selected>Selecione...</option>
                <?php foreach($Editora as $e) : ?>
                    <option value="<?=$e['id']?>">
                        <?=$e['nome']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Livros Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>ISBN</th>
                <th>PÁGINAS</th>
                <th>ANO</th>
                <th>OBRA</th>
                <th>EDITORA</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($Livro as $l) : ?>

            <tr>

                <td><?=$l['id']?></td>

                <td>
                    <?=anchor(
                        'LivroController/editar/'.$l['id'],
                        $l['isbn'],
                        ['class'=>'livro-link']
                    )?>
                </td>

                <td><?=$l['paginas']?></td>

                <td><?=$l['ano']?></td>

                <td>
                    <?php foreach($Obra as $o) : ?>
                        <?php if($l['id_obra'] == $o['id']) : ?>
                            <?=$o['titulo']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>

                <td>
                    <?php foreach($Editora as $e) : ?>
                        <?php if($l['id_editora'] == $e['id']) : ?>
                            <?=$e['nome']?>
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