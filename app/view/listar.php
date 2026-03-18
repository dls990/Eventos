<?php
echo "<div style='text-align:center; font-family:Arial; padding: 20px;'>";
echo "<h1>Gerenciamento de Usuários</h1>";

echo "<div style='margin-bottom: 20px; display: flex; justify-content: center; gap: 10px;'>";
    echo "<a href='index.php' style='text-decoration: none; background: #95a5a6; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;'>🏠 Voltar</a>";
    echo "<a href='app/view/cadastrarUsuario.php' class='btn-novo'>+ Novo Usuário</a>";
echo "</div>";

if (empty($usuarios)) {
    echo "<p>Nenhum usuário encontrado!</p>";
    echo "</div>";
    return;
}

echo "<table>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
          </thead>";
    echo "<tbody>";

foreach ($usuarios as $usuario) {
    $id = $usuario['id'];
    echo "<tr>
            <td>{$id}</td>
            <td>{$usuario['nome']}</td>
            <td>{$usuario['email']}</td>
            <td>{$usuario['telefone']}</td>
            <td>
                <a href='app/view/editarUsuario.php?id={$id}' class='btn-acao edit'>Editar</a> 
                <a href='app/view/deletarUsuario.php?id={$id}' class='btn-acao del' onclick=\"return confirm('Excluir usuário?')\">Deletar</a>
            </td>
          </tr>";
}

    echo "</tbody>";
echo "</table>";
echo "</div>";
?>