<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usuários</title>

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
    max-width:1300px;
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
    grid-template-columns:repeat(3, 1fr);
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
    font-size:14px;
}

th{
    background:#81C784;
    color:white;
    padding:10px;
    text-align:left;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
    vertical-align:top;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.user-link{
    color:#4CAF50;
    font-weight:bold;
    text-decoration:none;
}

.user-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>👤 Cadastro de Usuários</h2>

    <?=anchor(
        'HomeController/index',
        '🏠 Home',
        ['class'=>'btn-home']
    )?>

    <hr>

    <h3>➕ Novo Usuário</h3>

    <?=form_open('UsuarioController/salvar')?>

        <div>
            <label>CPF</label>
            <input type="number" name="cpf" required>
        </div>

        <div>
            <label>Nome</label>
            <input type="text" name="nome" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div>
            <label>Telefone</label>
            <input type="number" name="telefone">
        </div>

        <div>
            <label>Endereço</label>
            <input type="text" name="endereco">
        </div>

        <div>
            <label>Número</label>
            <input type="number" name="numero">
        </div>

        <div>
            <label>Bairro</label>
            <input type="text" name="bairro">
        </div>

        <div>
            <label>Cidade</label>
            <input type="text" name="cidade">
        </div>

        <div>
            <label>UF</label>
            <select name="uf" required>
                <option disabled selected>Selecione...</option>
                <option>Acre</option>
                <option>Alagoas</option>
                <option>Amapá</option>
                <option>Amazonas</option>
                <option>Bahia</option>
                <option>Ceará</option>
                <option>Distrito Federal</option>
                <option>Espírito Santo</option>
                <option>Goiás</option>
                <option>Maranhão</option>
                <option>Mato Grosso</option>
                <option>Mato Grosso do Sul</option>
                <option>Minas Gerais</option>
                <option>Pará</option>
                <option>Paraíba</option>
                <option>Paraná</option>
                <option>Pernambuco</option>
                <option>Piauí</option>
                <option>Rio de Janeiro</option>
                <option>Rio Grande do Norte</option>
                <option>Rio Grande do Sul</option>
                <option>Rondônia</option>
                <option>Roraima</option>
                <option>Santa Catarina</option>
                <option>São Paulo</option>
                <option>Sergipe</option>
                <option>Tocantins</option>
            </select>
        </div>

        <div>
            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento">
        </div>

        <div>
            <label>Tipo de Usuário</label>
            <select name="id_tipo_usuario" required>
                <option disabled selected>Selecione...</option>
                <?php foreach($TipoUsuario as $t) : ?>
                    <option value="<?=$t['id']?>">
                        <?=$t['nome']?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <button type="submit">
            Cadastrar
        </button>

    <?=form_close()?>

    <h3>📋 Usuários Cadastrados</h3>

    <table>

        <thead>
            <tr>
                <th>CPF</th>
                <th>NOME</th>
                <th>EMAIL</th>
                <th>TELEFONE</th>
                <th>ENDEREÇO</th>
                <th>Nº</th>
                <th>BAIRRO</th>
                <th>CIDADE</th>
                <th>UF</th>
                <th>NASCIMENTO</th>
                <th>TIPO</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($Usuario as $u) : ?>

            <tr>

                <td>
                    <?=anchor(
                        'UsuarioController/editar/'.$u['cpf'],
                        $u['cpf'],
                        ['class'=>'user-link']
                    )?>
                </td>

                <td><?=$u['nome']?></td>
                <td><?=$u['email']?></td>
                <td><?=$u['telefone']?></td>
                <td><?=$u['endereco']?></td>
                <td><?=$u['numero']?></td>
                <td><?=$u['bairro']?></td>
                <td><?=$u['cidade']?></td>
                <td><?=$u['uf']?></td>
                <td><?=date('d/m/Y', strtotime($u['data_nascimento']))?></td>

                <td>
                    <?php foreach($TipoUsuario as $tipo) : ?>
                        <?php if($tipo['id'] == $u['id_tipo_usuario']) : ?>
                            <?=$tipo['nome']?>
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