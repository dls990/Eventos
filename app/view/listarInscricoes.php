<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Inscrições</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 20px; }
        .container { max-width: 900px; margin: auto; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #27ae60; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #27ae60; color: #fff; }
        .top-actions { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .btn { display: inline-block; padding: 8px 14px; background: #27ae60; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn:hover { background: #219150; }
        .message { padding: 10px; margin-bottom: 10px; border-radius: 5px; background: #eaf6ea; color: #2b7a2b; }
    </style>
</head>
<body>
<div class="container">
    <h2>Inscrições de Usuários em Eventos</h2>

    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'inscrito'): ?>
        <div class="message">Inscrição realizada com sucesso!</div>
    <?php endif; ?>
    <?php if (isset($_GET['erro']) && $_GET['erro'] === 'duplicado'): ?>
        <div class="message" style="background: #fde9e6; color: #c0392b;">Este participante já está inscrito neste evento.</div>
    <?php endif; ?>

    <div class="top-actions">
        <a href="inscricao.php?acao=novo" class="btn">+ Nova Inscrição</a>
        <a href="eventos.php" class="btn">Voltar para Eventos</a>
    </div>

    <?php if (empty($inscricoes)) : ?>
        <p>Nenhuma inscrição encontrada.</p>
    <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Evento</th>
                    <th>Usuário</th>
                    <th>Data do Evento</th>
                    <th>Local</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inscricoes as $inscricao): ?>
                    <tr>
                        <td><?= htmlspecialchars($inscricao['id']) ?></td>
                        <td><?= htmlspecialchars($inscricao['evento']) ?></td>
                        <td><?= htmlspecialchars($inscricao['usuario']) ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($inscricao['data_evento']))) ?></td>
                        <td><?= htmlspecialchars($inscricao['local_evento']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>