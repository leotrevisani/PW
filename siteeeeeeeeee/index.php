<?php
$titulo = "Início - Nossas Coisas Preferidas";
include 'header.php';
include 'componentes.php';


$membros = [
    [
        'id' => 'bianca',
        'nome' => 'Bianca',
        'cor' => '#a200ff',
        'imagem' => 'https://media.gq.com/photos/620ed39b49b19af103baea31/4:3/w_1999,h_1499,c_limit/conan-gray-gq-march-2022-03.jpg',
        'favoritos' => [
            'Coisa preferida' => 'Conan Gray',
            'Página oficial' => 'https://conangray.com',
            'Motivo' => 'Pois eu gosto muita da voz dele e das músicas, ele também tem uma personalidade muito parecida com a minha, então me identifico muito com ele.',
            'História' => 'Conan Lee Gray é um cantor, compositor e ex-YouTuber norte-americano nascido em 5 de dezembro de 1998, em Lemon Grove, na Califórnia, e criado em Georgetown, no Texas. Ele ficou conhecido por músicas de apelo emocional e letras ligadas a vivências juvenis e relacionamentos, com sucessos como "Idle Town", "Maniac" e "Heather".'
        ]
    ],
    [
        'id' => 'gael',
        'nome' => 'Gael',
        'cor' => '#ffda60',
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXSvWQ8kytXAWyg3nso7MTxR6cPvHcrcV2vEBSudQF2w&s=10',
        'favoritos' => [
            'Coisa preferida' => 'Vasco da Gama',
            'Página oficial' => 'https://vasco.com.br',
            'Motivo' => 'Comecei a torcer para o Vasco porque foi o clube que mais chamou minha atenção. Em 2015, comecei a acompanhar o time e, desde então, passei a gostar cada vez mais dele. O que mais me faz gostar do Vasco é a paixão da torcida, que continua apoiando o clube independentemente da situação. Afinal, apesar de o time muitas vezes não apresentar bons resultados e passar por momentos difíceis, a torcida nunca o abandona. Isso me faz ter ainda mais orgulho de ser vascaíno, pois mostra que torcer para o Vasco vai muito além de ganhar títulos ou vencer partidas. É um sentimento que permanece em qualquer situação.',
            'História' => 'O Club de Regatas Vasco da Gama foi fundado em 21 de agosto de 1898, no Rio de Janeiro, por um grupo de remadores portugueses. Inicialmente, o clube era voltado para o remo, mas, com o passar dos anos, começou a investir também no futebol, tornando-se um dos clubes mais tradicionais do Brasil.

O Vasco conquistou seu primeiro grande destaque no futebol ao vencer o Campeonato Carioca de 1923. Na época, o clube chamou a atenção por montar uma equipe com jogadores negros, pobres e operários, enfrentando o preconceito e a discriminação social e racial. Essa luta ficou marcada na história do futebol brasileiro.

Em 1927, foi inaugurado o estádio de São Januário, construído com a ajuda financeira dos próprios torcedores. O estádio se tornou um dos maiores símbolos do clube e representa a força da torcida vascaína.

Ao longo de sua história, o Vasco conquistou grandes títulos, como quatro Campeonatos Brasileiros (1974, 1989, 1997 e 2000), a Copa Libertadores de 1998 e a Copa do Brasil de 2011. Também revelou grandes jogadores, como Roberto Dinamite, Romário, Edmundo e Juninho Pernambucano. 

Atualmente, o Vasco continua sendo um dos clubes mais tradicionais do futebol brasileiro, conhecido por sua torcida apaixonada, sua história de superação e sua luta contra o preconceito. Suas cores são preto e branco, com a faixa diagonal e a cruz de malta como símbolos principais.'
        ]
    ],
    [
        'id' => 'leonardo',
        'nome' => 'Leonardo',
        'cor' => '#002466',
        'imagem' => 'https://images.squarespace-cdn.com/content/v1/606d159a953867291018f801/6cf9fc95-a97a-42dd-840b-e4a48e26637b/HK_header.jpg',
        'favoritos' => [
            'Coisa preferida' => 'Hollow Knight',
            'Página oficial' => 'https://hollowknight.com',
            'Motivo' => 'Por ter sofrido muito kk, mas eu ganhei o jogo do nada em Março de 2023, e nunca parei jogar, mesmo sofrendo horrores com ele kk, até ser meu jogo favorito atualmente',
            'História' => 'Antes de o reino existir, a deusa da luz Radiância era adorada na região, mas foi esquecida quando o Rei Pálido chegou, deu inteligência aos insetos e fundou o próspero reino de Hallownest. Rancorosa, a divindade passou a invadir os sonhos dos habitantes, criando a Infecção: uma praga laranja que destruía a mente das criaturas e as tornava agressivas.
Para conter uma ameaça que não podia ser morta, o Rei Pálido gerou milhares de filhos nas profundezas do Abismo, onde foram corrompidos pela escuridão do Vazio. O objetivo era criar um receptáculo totalmente oco, sem mente ou sentimentos, capaz de absorver e aprisionar a Radiância para sempre.
Apenas um deles foi escolhido como o Cavaleiro Vazio e selado no Templo do Ovo Negro com a praga dentro de si, enquanto os outros foram descartados. Porém, o escolhido desenvolveu um pequeno laço afetivo pelo Rei Pálido, e essa falha emocional permitiu que a Radiância voltasse a vazar e destruísse o reino.
Anos depois, com Hallownest em ruínas, um dos irmãos descartados escapa do Abismo: O Cavaleiro, o protagonista do jogo. Com a ajuda de Hornet, ele rompe os selos do templo para enfrentar seu irmão corrompido, podendo assumir o lugar dele como prisão ou destruir a própria Radiância de vez.'
        ]
    ],
    [
        'id' => 'lucas',
        'nome' => 'Lucas',
        'cor' => '#ff0303',
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcToLVn0Iba9QVLI8sr9rUfOMrjZURUkloeFGYKFTHuy1g&s=10',
        'favoritos' => [
            'Coisa preferida' => 'Fórmula 1',
            'Página oficial' => 'https://formula1.com',
            'Motivo' => 'eu gosto porque é divertido ver a velocidade e a engenharia por trás dos esportes',
            'História' => 'A Fórmula 1 começou oficialmente em 1950, com a primeira corrida em Silverstone, na Inglaterra. Naquela década inicial, os carros tinham motores dianteiros e quase nenhuma segurança, sendo a categoria dominada pelas fabricantes italianas e pelo piloto argentino Juan Manuel Fangio, que conquistou cinco títulos mundiais.

Nos anos 1960 e 1970, equipes britânicas como Lotus e Cooper revolucionaram o esporte ao passar o motor para a traseira dos carros e introduzir asas aerodinâmicas. Foi também nessa época que a F1 se transformou em um grande negócio comercial e viu o brilho de lendas como Jackie Stewart, Niki Lauda e o brasileiro Emerson Fittipaldi, nosso primeiro bicampeão.

As décadas de 1980 e 1990 marcaram a era dos motores turbo ultra-potentes e da eletrônica embarcada, além das maiores rivalidades da história, protagonizadas por Ayrton Senna, Alain Prost, Nelson Piquet e Nigel Mansell. Contudo, o acidente fatal de Senna em 1994 chocou o mundo e forçou uma revolução definitiva na segurança dos carros e das pistas.

Na virada para os anos 2000, o alemão Michael Schumacher e a Ferrari estabeleceram uma hegemonia histórica, conquistando cinco títulos seguidos e levando Schumacher à marca de sete campeonatos. Nos anos seguintes, uma nova geração assumiu o protagonismo, com conquistas de Fernando Alonso e o tetracampeonato de Sebastian Vettel pela Red Bull.

A partir de 2014, a categoria entrou na era dos motores híbridos, período amplamente dominado pela Mercedes e por Lewis Hamilton, que igualou os sete títulos de Schumacher. Mais recentemente, nos anos 2020, o esporte viveu um enorme crescimento de popularidade global e viu a ascensão de Max Verstappen, que inaugurou uma nova fase de domínio com a Red Bull.'
        ]
    ]
];

caixa_destaque(
    "Bem-vindo!",
    "Cada pessoa do grupo tem seus gostos. Escolha um nome no menu para ir direto à área dessa pessoa."
);
?>

<h2 id="membros">Membros do grupo</h2>
<div class="grade">
    <?php
    foreach ($membros as $m) {
        echo '<section id="' . htmlspecialchars($m['id'], ENT_QUOTES, 'UTF-8') . '" class="area-membro">';
        card_membro($m['nome'], $m['cor'], $m['favoritos'], $m['id'], $m['imagem']);
        echo '</section>';
    }
    ?>
</div>

<div id="curiosidade">
    <?php
    caixa_destaque(
        "Curiosidade",
        "Somos em " . count($membros) . " pessoas e cada um tem gostos bem diferentes!"
    );
    ?>
</div>

<?php include 'footer.php'; ?>
