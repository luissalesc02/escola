<?php

error_reporting(E_ALL);
ini_set('display-errors', 1);

require_once "../../classes/professor.php";

$professor = new Professor();

$dados = $professor->listar();

include "../../includes/header.php";
include "../../includes/menu.php";

?>

<h2>Lista de Professores</h2>

<a href="cadastrar.php">
    Cadastrar Novo Professor
</a>

<br><br>

<table border="1">

    <tr>

        <th>ID</th>
        <th>Nome</th>
        <th>CPF</th>
        <th>Telefone</th>
        <th>Especialidade</th>

    </tr>

    <?php foreach ($dados as $linha): ?>

        <tr>

            <td><?= $linha['id_professor'] ?></td>
            <td><?= $linha['nome'] ?></td>
            <td><?= $linha['cpf'] ?></td>
            <td><?= $linha['telefone'] ?></td>
            <td><?= $linha['especialidade'] ?></td>

            <td>
                <a href="editar.php?id=<?= $linha['id_professor'] ?>">
                    Editar
                </a>


                <a
                    href="excluir.php?id=<?= $linha['id_professor'] ?>"
                    onclick="return confirm('Deseja realmente excluir este professor?')">
                    Excluir
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

<?php

include "../../includes/footer.php";

?>