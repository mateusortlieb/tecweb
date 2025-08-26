<?php
include ('inc/header.inc.php');
include ('classes/contato.class.php');
$contato = new contato();
?>
<h1>Agenda senac 2025 nyan</h1>
<BUTTon><a href="adicionarContato.php">Adicionar</a></BUTTon>

<table border="2" width="100%">
    <tr>
        <th>ID</th>
        <th>NOME</th>
        <th>ENDERECO</th>
        <th>EMAIL</th>
        <th>TELEFONE</th>
        <th>REDE SOCIAL</th>
        <th>PROFISSÃO</th>
        <th>NASCIMENTO</th>
        <th>FOTO</th>
        <th>ATIVO</th>
        <th>AÇÕES</th>
    </tr>
    <?php
        $lista = $contato->listar();
        foreach ($lista as $item):
    ?>
    <TBOdy>
        <tr>
            <td><?php echo $item ['id'];?></td>
            <td><?php echo $item ['nome'];?></td>
            <td><?php echo $item ['endereco'];?></td>
            <td><?php echo $item ['email'];?></td>
            <td><?php echo $item ['telefone'];?></td>
            <td><?php echo $item ['redeSocial'];?></td>
            <td><?php echo $item ['profissao'];?></td>
            <td><?php echo $item ['dtNasc'];?></td>
            <td><?php echo $item ['foto'];?></td>
            <td><?php echo $item ['ativo'];?></td>
            <td>
                <a href="editarContato.php?id=<?php echo $item['id']?>">Editar</a>
                <a href="#">Excluir</a>
            </td>
        </tr>
    </TBOdy>
    <?php
    endforeach;
    ?>
</table>



<?php
include ('inc/footer.inc.php');
?>