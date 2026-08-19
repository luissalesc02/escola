<?php

require_once  "../../classes/professor.php";

$professor = new Professor();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $professor->cadastrar(
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['telefone'],
        $_POST['especialidade']
    );

    header("Location: listar.php");
    exit;
}

include "../../includes/header.php";
include "../../includes/menu.php";

?>

<h2>Cadastrar Professor</h2>

<form method="POST">

    <p>
        Nome:<br>
        <input type="text" name="nome" minlength="3" maxlength="40" pattern="[A-Za-zÀ-ÿ\s]+" title="O nome deve conter apenas letras." required>
    </p>

    <p>
        CPF:<br>
        <input type="text"
            name="cpf"
            pattern="\d{3}\.\d{3}\.\d{3}-\d{2}"
            placeholder="123.456.789-00"
            title="Digite o CPF no formato: 123.456.789-00"
            required>
    </p>

    <p>
        Telefone:<br>
        <input type="text"
            name="telefone"
            pattern="\(\d{2}\)\s\d{4,5}-\d{4}"
            placeholder="(11) 99999-9999"
            title="Digite no formato (00) 0000-0000 ou (00) 00000-0000"
            required>
    </p>

    <p>
        Especialidade:<br>
        <input type="text" name="especialidade" minlength="3" maxlength="20" pattern="[A-Za-zÀ-ÿ\s]+" title="A especialidade deve conter apenas letras." required>
    </p>

    <br>

    <button type="submit">
        Salvar
    </button>
</form>

<?php
include "../../includes/footer.php";
?>