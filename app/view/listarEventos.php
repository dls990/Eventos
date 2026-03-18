<?php
echo "<h1 style='text-align:center; font-family:Arial;'>Painel de Controle</h1>";

// --- BOTÕES DE AÇÃO NO TOPO (FORA DOS QUADRADOS) ---
echo "<div style='text-align:center; margin-bottom: 30px; display: flex; justify-content: center; gap: 15px;'>";
    
    // BOTÃO VOLTAR (Novo)
    echo "<a href='index.php' style='text-decoration: none; background: #95a5a6; color: white; padding: 12px 20px; border-radius: 8px; font-family: Arial; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>🏠 Voltar ao Início</a>";

    // Botão para Novo Evento
    echo "<a href='app/view/cadastrarEvento.php' style='text-decoration: none; background: #3498db; color: white; padding: 12px 20px; border-radius: 8px; font-family: Arial; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>+ Novo Evento</a>";
    
    // Botão para Nova Inscrição
    echo "<a href='inscricao.php?acao=novo' style='text-decoration: none; background: #27ae60; color: white; padding: 12px 20px; border-radius: 8px; font-family: Arial; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>+ Adicionar Participante</a>";

echo "</div>";
// -------------------------------------------------------

if (empty($eventos)) {
    echo "<p style='text-align:center; font-family:Arial;'>Nenhum evento encontrado!</p>";
    return;
}

echo "<div style='display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; font-family: Arial;'>";

foreach ($eventos as $evento) {
    $id = $evento['id'];
    
    echo "<div style='width: 250px; border: 1px solid #ddd; border-radius: 12px; padding: 15px; background: #fff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: space-between;'>";
        
        echo "<div>";
            echo "<span style='background: #34495e; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px;'>ID: {$id}</span>";
            echo "<h3 style='margin: 10px 0; color: #2c3e50;'>{$evento['nome']}</h3>";
            echo "<p style='font-size: 13px; color: #7f8c8d; height: 40px; overflow: hidden;'>{$evento['descricao']}</p>";
            
            echo "<div style='font-size: 13px; line-height: 1.6;'>";
                echo "📅 <strong>Data:</strong> " . date('d/m/Y', strtotime($evento['data'])) . "<br>";
                echo "⏰ <strong>Hora:</strong> {$evento['horario']}<br>";
                echo "📍 <strong>Local:</strong> {$evento['local']}<br>";
                echo "👥 <strong>Limite:</strong> {$evento['Participantes_max']} vagas";
            echo "</div>";
        echo "</div>";

        echo "<div style='margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee; display: flex; justify-content: space-between;'>";
            echo "<a href='app/view/editarEvento.php?id={$id}' style='text-decoration: none; color: #f39c12; font-weight: bold; font-size: 14px;'>Editar</a>";
            echo "<a href='app/view/deletarEvento.php?id={$id}' style='text-decoration: none; color: #e74c3c; font-weight: bold; font-size: 14px;' onclick=\"return confirm('Excluir evento?')\">Deletar</a>";
        echo "</div>";

    echo "</div>"; 
}

echo "</div>"; 
?>