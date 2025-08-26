<?php
require 'inc/header.inc.php';
?>

<h1>ADICIONAR CONTATO</h1>

<form method="POST" action="adicionarContatoSubmit.php">
    Nome: <br>
    <input type="text" name="nome"><br><br>
    endereco: <br>
    <input type="text" name="endereco"><br><br>
    email: <br>
    <input type="mail" name="email"><br><br>
    terefone: <br>
    <input type="text" name="telefone"><br><br>
    Rede social: <br>
    <input type="text" name="redeSocial"><br><br>
    proficao: <br>
    <input type="text" name="profissao"><br><br>
    data de nascimento: <br>
    <input type="date" name="dtNasc"><br><br>
    foto: <br>
    <input type="text" name="foto"><br><br>
    Ativo: <br>
    <input type="text" name="ativo"><br><br>

    <input type="submit" nome="lets dos bora" value="ADICIONAR">

</form>

<?php
require 'inc/footer.inc.php';
?>