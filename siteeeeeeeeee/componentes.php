<?php
// 1: lista de favoritos 
function lista_favoritos($favoritos) {
    echo '<ul class="lista-favoritos">';
    foreach ($favoritos as $categoria => $item) {
        if ($categoria === 'Página oficial') {
            $url = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
            echo '<li><a href="' . $url . '" target="_blank" rel="noopener noreferrer" class="link-oficial">Página oficial</a></li>';
        } else {
            echo '<li><strong>' . htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') . ':</strong> ' . htmlspecialchars($item, ENT_QUOTES, 'UTF-8') . '</li>';
        }
    }
    echo '</ul>';
}

// 2: card do membro 
function card_membro($nome, $cor, $favoritos, $id, $imagem) {
    echo '<article class="card" id="card-' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '" style="border-top: 6px solid ' . htmlspecialchars($cor, ENT_QUOTES, 'UTF-8') . ';">';
    echo '<h3>' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . '</h3>';
    echo '<div class="imagem-area">';
    echo '<img src="' . htmlspecialchars($imagem, ENT_QUOTES, 'UTF-8') . '" alt="Imagem de ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . '" loading="lazy">';
    echo '</div>';
    lista_favoritos($favoritos);
    echo '</article>';
}

// 3: caixa de destaque 
function caixa_destaque($titulo, $texto) {
    echo '<section class="destaque">';
    echo '<h2>' . $titulo . '</h2>';
    echo '<p>' . $texto . '</p>';
    echo '</section>';
}
?>
