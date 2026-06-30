<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Livro</title>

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
    max-width:650px;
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

.full{
    grid-column:1 / -1;
}

button{
    grid-column:1 / -1;
    padding:12px;
    background:#81C784;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#66BB6A;
}
</style>
</head>
<body>

<div class="container">

    <h2>📚 Livro #<?= $Livro['id'] ?></h2>

    <hr>

    <?=form_open('LivroController/salvar')?>

        <div>
            <label>ISBN</label>
            <input type="number" name="isbn" value="<?=$Livro['isbn']?>" required>
        </div>

        <div>
            <label>Quantidade de páginas</label>
            <input type="number" name="paginas" value="<?=$Livro['paginas']?>" required>
        </div>

        <div class="full">
            <label>Ano</label>
            <input type="number" name="ano" value="<?=$Livro['ano']?>" required>
        </div>

        <div>
            <label>Obra</label>
            <select name="id_obra" required>
                <option disabled>Selecione...</option>

                <?php foreach($Obra as $o) : ?>
                    <option value="<?=$o['id']?>"
                        <?=($Livro['id_obra'] == $o['id']) ? 'selected' : ''?>>
                        <?=$o['titulo']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div>
            <label>Editora</label>
            <select name="id_editora" required>
                <option disabled>Selecione...</option>

                <?php foreach($Editora as $e) : ?>
                    <option value="<?=$e['id']?>"
                        <?=($Livro['id_editora'] == $e['id']) ? 'selected' : ''?>>
                        <?=$e['nome']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <input type="hidden" name="id" value="<?=$Livro['id']?>">

        <button type="submit">
            Atualizar
        </button>

    <?=form_close()?>

</div>

</body>
</html>