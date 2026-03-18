<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Inscrição</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #27ae60; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { width: 100%; padding: 10px; background: #27ae60; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #219150; }
        .back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Nova Inscrição</h2>
    <form action="inscricao.php?acao=salvar" method="POST">
        
        <label>Escolha o Evento:</label>
        <select name="id_evento" required>
            <option value="">-- Selecione --</option>
            <?php foreach ($eventos as $ev): ?>
                <option value="<?= $ev['id'] ?>"><?= $ev['nome'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Escolha o Participante:</label>
        <select name="id_usuario" required>
            <option value="">-- Selecione --</option>
            <?php foreach ($usuarios as $us): ?>
                <option value="<?= $us['id'] ?>"><?= $us['nome'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Confirmar Inscrição</button>
        <a href="eventos.php" class="back">Cancelar</a>
    </form>
</div>




</body>
</html>