<?php
require 'inc/header.inc.php';
include 'classes/contato.class.php';
$contato = new contato();

if(!empty($_GET['id'])){
    $id = $_id = $_GET['id'];
    $info = $contato->buscar($id);
    if(empty($info['email'])){
        header("location: /tecweb");
        exit;
    }
}else{
    header("Location: /tecweb");
    exit;
}
?>

<h1>EDITAR CONTATO</h1>

<form method="POST" action="editarContatoSubmit.php">
    <input type="hidden" name="id" value="<?php echo $info['id']; ?>">
    Nome: <br>
    <input type="text" name="nome" value="<?php echo $info['nome']; ?>"><br><br>
    endereco: <br>
    <input type="text" name="endereco" value="<?php echo $info['endereco']; ?>"><br><br>
    email: <br>
    <input type="mail" name="email" value="<?php echo $info['email']; ?>"><br><br>
    terefone: <br>
    <input type="text" name="telefone" value="<?php echo $info['telefone']; ?>"><br><br>
    Rede social: <br>
    <input type="text" name="redeSocial" value="<?php echo $info['redeSocial']; ?>"><br><br>
    proficao: <br>
    <input type="text" name="profissao" value="<?php echo $info['profissao']; ?>"><br><br>
    foto: <br>
    <input type="text" name="foto" value="<?php echo $info['foto']; ?>"><br><br>
    ativo: <br>
    <input type="text" name="ativo" value="<?php echo $info['ativo']; ?>"><br><br>
    data de nascimento: <br>
    <input type="date" name="dtNasc" value="<?php echo $info['dtNasc']; ?>"><br><br>

    <input type="submit" nome="lets dos bora" value="SALVAR">

</form>

<?php
require 'inc/footer.inc.php';
?>