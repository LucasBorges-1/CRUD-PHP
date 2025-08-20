<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
</head>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        h1, h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        
        form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #3498db;
            outline: none;
        }
        
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s;
            margin-right: 10px;
        }
        
        button:hover {
            background-color: #2980b9;
        }
        
        button[type="button"] {
            background-color: #95a5a6;
        }
        
        button[type="button"]:hover {
            background-color: #7f8c8d;
        }
        
        .edit-form {
            background: #f9f9f9;
            border-left: 4px solid #3498db;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f5f7fa;
        }
        
        .btn-editar {
            background-color: #f39c12;
            padding: 8px 12px;
            font-size: 14px;
        }
        
        .btn-editar:hover {
            background-color: #e67e22;
        }
        
        .btn-excluir {
            background-color: #e74c3c;
            padding: 8px 12px;
            font-size: 14px;
        }
        
        .btn-excluir:hover {
            background-color: #c0392b;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        @media (max-width: 768px) {
            table {
                display: block;
                overflow-x: auto;
            }
            
            form {
                padding: 15px;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
<body>
    
    <form action="" method="post">
        <h1>Menu Principal</h1>
        <label for="nome">Nome: </label>
        <input name="nome" id="nome" type="text"> <br> <br>   
    
        <label for="cpf">CPF:</label>
        <input name="cpf" id="cpf" type="number"><br><br>

        <label for="endereco">Endereço:</label>
        <input name="endereco" id="endereco" type="text"><br><br>

        <button type="submit" name="submit" value="INSERIR">Cadastrar</button>
    </form>

    
    <div id="edit-form" class="edit-form" style="display: none;">
        <h2>Editar Pessoa</h2>
        <form action="" method="post">
            <input type="hidden" name="id_pessoa_edit" id="id_pessoa_edit">
            
            <label for="nome_edit">Nome: </label>
            <input name="nome_edit" id="nome_edit" type="text"> <br> <br>   
        
            <label for="cpf_edit">CPF:</label>
            <input name="cpf_edit" id="cpf_edit" type="number"><br><br>

            <label for="endereco_edit">Endereço:</label>
            <input name="endereco_edit" id="endereco_edit" type="text"><br><br>

            <button type="submit" name="submit" value="ATUALIZAR">Atualizar</button>
            <button type="button" onclick="cancelEdit()">Cancelar</button>
        </form>
    </div>


    <?php
        require_once 'processar.php';
        $connection = require('dbfactory.php');

        if ($_SERVER['REQUEST_METHOD'] == 'POST'){

            if(isset($_POST['submit']) && $_POST['submit'] === 'INSERIR'){
               inserir($_POST['nome'], $_POST['cpf'], $_POST['endereco'], $connection); 
            }
            
            if(isset($_POST['submit']) && $_POST['submit'] === 'DELETAR'){
                excluirUser($_POST['delete'], $connection);
            }

            if(isset($_POST['submit']) && $_POST['submit'] === 'ATUALIZAR'){
                atualizarUser(
                    $_POST['id_pessoa_edit'], 
                    $_POST['nome_edit'], 
                    $_POST['cpf_edit'], 
                    $_POST['endereco_edit'], 
                    $connection
                );
            }

        }

        selecionar($connection);
    ?>
    
</body>
<script>
function editarUsuario(id, nome, cpf, endereco) {
    
    document.getElementById('id_pessoa_edit').value = id;
    document.getElementById('nome_edit').value = nome;
    document.getElementById('cpf_edit').value = cpf;
    document.getElementById('endereco_edit').value = endereco;
    
    
    document.getElementById('edit-form').style.display = 'block';
    
 
    document.getElementById('edit-form').scrollIntoView({ behavior: 'smooth' });
}

function cancelEdit() {
    
    document.getElementById('edit-form').style.display = 'none';
    
   
    document.getElementById('id_pessoa_edit').value = '';
    document.getElementById('nome_edit').value = '';
    document.getElementById('cpf_edit').value = '';
    document.getElementById('endereco_edit').value = '';
}
</script>
</html>