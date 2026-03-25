<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $arquivo = "usuarios.json";

    if (!file_exists($arquivo)) {
        file_put_contents($arquivo, json_encode([]));
    }

    $conteudo = file_get_contents($arquivo);
    $usuarios = json_decode($conteudo, true);

    $ultimo_id = 0;
    foreach ($usuarios as $u) {
        if ($u["id"] > $ultimo_id) {
            $ultimo_id = $u["id"];
        }
    }

    $novo_id = $ultimo_id + 1;

    $username = $_POST["username"];
    $email    = $_POST["email"];
    $password = $_POST["password"];

    $usuarios[] = [
        "id" => $novo_id,
        "username" => $username,
        "email" => $email,
        "password" => $password
    ];

    file_put_contents(
        $arquivo,
        json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    echo "<h2>Cadastro realizado com sucesso!</h2>";
    echo "ID: $novo_id <br>";
    echo "Nome: $username <br>";
    echo "Email: $email";

} else {
    echo "Acesso inválido.";
}
?>