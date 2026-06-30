<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Empréstimo</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:linear-gradient(135deg,#E3F2FD,#BBDEFB);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:100%;
    max-width:600px;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

h2{
    color:#1565C0;
    text-align:center;
    margin-bottom:15px;
}

hr{
    margin-bottom:20px;
    border:1px solid #BBDEFB;
}

form{
    display:flex;
    flex-direction:column;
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

.botoes{
    display:flex;
    gap:10px;
    margin-top:15px;
}

button,
.btn-voltar{
    flex:1;
    padding:12px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    text-align:center;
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

    <h2>📖 Editar Empréstimo #<?= $Emprestimo['id'] ?></h2>

    <hr>

    <?=form_open('EmprestimoController/salvar')?>

        <input
            type="hidden"
            name="id"
            value="<?=$Emprestimo['id']?>"
        >

        <label>Data de Início</label>
        <input
            type="date"
            name="data_inicio"
            value="<?=$Emprestimo['data_inicio']?>"
            required
        >

        <label>Data de Devolução</label>
        <input
            type="date"
            name="data_fim"
            value="<?=$Emprestimo['data_fim']?>"
            required
        >

        <label>Usuário</label>
        <select name="id_usuario" required>
            <option value="" disabled>
                Selecione...
            </option>

            <?php foreach($Usuario as $u) : ?>
                <option
                    value="<?=$u['cpf']?>"
                    <?=($Emprestimo['id_usuario'] == $u['cpf']) ? 'selected' : ''?>
                >
                    <?=$u['nome']?>
                </option>
            <?php endforeach ?>
        </select>

        <label>Livro</label>
        <select name="id_livro" required>
            <option value="" disabled>
                Selecione...
            </option>

            <?php foreach($Livro as $l) : ?>
                <option
                    value="<?=$l['id']?>"
                    <?=($Emprestimo['id_livro'] == $l['id']) ? 'selected' : ''?>
                >
                    <?=$l['isbn']?>
                </option>
            <?php endforeach ?>
        </select>

        <div class="botoes">

            <button type="submit">
                Atualizar
            </button>

            <?=anchor(
                'EmprestimoController/index',
                'Voltar',
                ['class'=>'btn-voltar']
            )?>

        </div>

    <?=form_close()?>

</div>

</body>
</html>