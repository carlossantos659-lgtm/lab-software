<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Usuário</title>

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
    max-width:750px;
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
    grid-template-columns:repeat(2, 1fr);
    gap:12px;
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

    <h2>👤 Usuário #<?=$Usuario['cpf']?></h2>

    <hr>

    <?=form_open('UsuarioController/salvar')?>

        <div>
            <label>CPF</label>
            <input type="number" name="cpf" value="<?=$Usuario['cpf']?>" required>
        </div>

        <div>
            <label>Nome</label>
            <input type="text" name="nome" value="<?=$Usuario['nome']?>" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?=$Usuario['email']?>" required>
        </div>

        <div>
            <label>Telefone</label>
            <input type="number" name="telefone" value="<?=$Usuario['telefone']?>">
        </div>

        <div>
            <label>Endereço</label>
            <input type="text" name="endereco" value="<?=$Usuario['endereco']?>">
        </div>

        <div>
            <label>Número</label>
            <input type="number" name="numero" value="<?=$Usuario['numero']?>">
        </div>

        <div>
            <label>Bairro</label>
            <input type="text" name="bairro" value="<?=$Usuario['bairro']?>">
        </div>

        <div>
            <label>Cidade</label>
            <input type="text" name="cidade" value="<?=$Usuario['cidade']?>">
        </div>

        <div>
            <label>UF</label>
            <select name="uf" required>
                <option disabled>Selecione...</option>

                <?php
                $ufs = [
                    "Acre","Alagoas","Amapá","Amazonas","Bahia","Ceará","Distrito Federal",
                    "Espírito Santo","Goiás","Maranhão","Mato Grosso","Mato Grosso do Sul",
                    "Minas Gerais","Pará","Paraíba","Paraná","Pernambuco","Piauí",
                    "Rio de Janeiro","Rio Grande do Norte","Rio Grande do Sul","Rondônia",
                    "Roraima","Santa Catarina","São Paulo","Sergipe","Tocantins"
                ];

                foreach($ufs as $uf):
                ?>
                    <option value="<?=$uf?>" <?=($Usuario['uf'] == $uf) ? 'selected' : ''?>>
                        <?=$uf?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento" value="<?=$Usuario['data_nascimento']?>">
        </div>

        <div class="full">
            <label>Tipo de Usuário</label>
            <select name="id_tipo_usuario" required>

                <?php foreach($TipoUsuario as $t) : ?>
                    <option value="<?=$t['id']?>" <?=($t['id'] == $Usuario['id_tipo_usuario']) ? 'selected' : ''?>>
                        <?=$t['nome']?>
                    </option>
                <?php endforeach ?>

            </select>
        </div>

        <button type="submit">
            Atualizar
        </button>

    <?=form_close()?>

</div>

</body>
</html>