<?php 
    include_once(__DIR__ . "/../include/header.php");


?>

<h3>Inserir Aluno</h3>

<form method="POST" action="">

    <div>
        <label for="txtName">Nome:</label>
        <input type="text" id="txtNome" name="nome" placeholder="Insira o nome">
    </div>

    <div>
        <label for="txtIdade">Idade:</label>
        <input type="text" id="txtidade" name="idade" placeholder="Insira a idade">
    </div>

    <div>
        <label for="selEstrangeiro">Estrangeiro:</label>
        <select id="selEstrangeiro" name="estrangeiro">
                <option value="">---Selecione---</option>
                <option value="S">Sim</option>
                <option value="N">Não</option>
        </select>
    </div>

    <div>
        <label for="selCurso">Curso:</label>
        <select id="selCurso" name="curso">
                <option value="">---Selecione---</option>
                <option value="S">Sim</option>
                <option value="N">Não</option>
        </select>
    </div>

</form>


<?php 
    include_once(__DIR__ . "/../include/header.php");


?>