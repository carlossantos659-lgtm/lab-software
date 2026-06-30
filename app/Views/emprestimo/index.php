<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Empréstimos</title>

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
    max-width:1100px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

h2{
    text-align:center;
    color:#1565C0;
    margin-bottom:20px;
}

h3{
    color:#1976D2;
    margin:20px 0 15px;
}

.btn-home{
    display:inline-block;
    background:#2196F3;
    color:#fff;
    padding:12px 18px;
    border-radius:8px;
    text-decoration:none;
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
    display:grid;
    gap:12px;
}

label{
    font-weight:bold;
    color:#333;
}

input,
select{
    width:100%;
    padding:12px;
    border:2px solid #90CAF9;
    border-radius:8px;
    outline:none;
    transition:.3s;
}

input:focus,
select:focus{
    border-color:#2196F3;
    box-shadow:0 0 8px rgba(33,150,243,.3);
}

button{
    width:200px;
    background:#2196F3;
    color:#fff;
    border:none;
    padding:12px;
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

.link-id{
    color:#1565C0;
    text-decoration:none;
    font-weight:bold;
}

.link-id:hover{
    color:#0D47A1;
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>📖 Controle de Empréstimos</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Empréstimo</h3>

    <?=form_open('EmprestimoController/salvar')?>

        <label>Data de Início</label>
        <input type="date" name="data_inicio" required>

        <label>Data de Devolução</label>
        <input type="date" name="data_fim" required>

        <label>Usuário</label>
        <select name="id_usuario" required>
            <option value="" selected disabled>
                Selecione um usuário...
            </option>

            <?php foreach($Usuario as $u) : ?>
                <option value="<?=$u['cpf']?>">
                    <?=$u['nome']?>
                </option>
            <?php endforeach ?>
        </select>

        <label>Livro</label>
        <select name="id_livro" required>
            <option value="" selected disabled>
                Selecione um livro...
            </option>

            <?php foreach($Livro as $l) : ?>
                <option value="<?=$l['id']?>">
                    <?=$l['isbn']?>
                </option>
            <?php endforeach ?>
        </select>

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Empréstimos Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>DATA INÍCIO</th>
                <th>DATA DEVOLUÇÃO</th>
                <th>LIVRO</th>
                <th>USUÁRIO</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($Emprestimo as $e) : ?>

            <tr>

                <td>
                    <?=anchor(
                        'EmprestimoController/editar/'.$e['id'],
                        $e['id'],
                        ['class'=>'link-id']
                    )?>
                </td>

                <td><?=$e['data_inicio']?></td>

                <td><?=$e['data_fim']?></td>

                <td>
                    <?php foreach($Livro as $l) : ?>
                        <?php if($e['id_livro'] == $l['id']) : ?>
                            <?=$l['isbn']?>
                        <?php endif ?>
                    <?php endforeach ?>
                </td>

                <td>
                    <?php foreach($Usuario as $u) : ?>
                        <?php if($e['id_usuario'] == $u['cpf']) : ?>
                            <?=$u['nome']?>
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