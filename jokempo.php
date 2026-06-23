<?php
// Inicializando variáveis para exibição
$jogada_usuario = "";
$jogada_computador = "";
$resultado = "";
$gif_resultado = "";

// Mapeamento dos números para os nomes das jogadas
$opcoes = [
    1 => "Pedra",
    2 => "Papel",
    3 => "Tesoura"
];

// GIFs para ilustrar o resultado (substitua pelos links dos seus GIFs favoritos)
$gifs = [
    "empate" => "https://media.giphy.com/media/l36kU7oCEx5cxZfj9C/giphy.gif",
    "vitoria" => "https://media.giphy.com/media/26u4cqiYI307VImJa/giphy.gif",
    "derrota" => "https://media.giphy.com/media/d2lcHJTG5Tscg/giphy.gif"
];

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['escolha'])) {
    $escolha_usuario = intval($_POST['escolha']);
    $escolha_computador = rand(1, 3);

    $jogada_usuario = $opcoes[$escolha_usuario];
    $jogada_computador = $opcoes[$escolha_computador];

    // Função para determinar o vencedor
    $resultado = determinarVencedor($escolha_usuario, $escolha_computador);
}

function determinarVencedor($usuario, $computador) {
    global $gifs;
    
    if ($usuario == $computador) {
        return ["status" => "Empate!", "classe" => "empate", "gif" => $gifs['empate']];
    }

    // Regras de vitória do jogador
    if (
        ($usuario == 1 && $computador == 3) || // Pedra ganha de Tesoura
        ($usuario == 2 && $computador == 1) || // Papel ganha de Pedra
        ($usuario == 3 && $computador == 2)    // Tesoura ganha de Papel
    ) {
        return ["status" => "Você Venceu! 🎉", "classe" => "vitoria", "gif" => $gifs['vitoria']];
    } else {
        return ["status" => "O Computador Venceu! 🤖", "classe" => "derrota", "gif" => $gifs['derrota']];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogo Jo-Ken-Pô</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 25px;
        }
        .botoes-escolha {
            display: flex;
            justify-content: space-around;
            margin-bottom: 25px;
        }
        .btn-jogar {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 15px 25px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
        }
        .btn-jogar:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
        .resultado-box {
            margin-top: 25px;
            padding: 15px;
            border-radius: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .status {
            font-size: 22px;
            font-weight: bold;
            margin: 15px 0;
        }
        /* Cores dinâmicas para o resultado */
        .vitoria { color: #2ecc71; }
        .derrota { color: #e74c3c; }
        .empate { color: #f39c12; }

        .gif-resultado {
            max-width: 200px;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .btn-reset {
            margin-top: 15px;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-reset:hover { background-color: #2980b9; }
    </style>
</head>
<body>

<div class="container">
    <h1>Jo-Ken-Pô!</h1>
    
    <form method="POST" action="">
        <div class="botoes-escolha">
            <button type="submit" name="escolha" value="1" class="btn-jogar">🪨 Pedra</button>
            <button type="submit" name="escolha" value="2" class="btn-jogar">📄 Papel</button>
            <button type="submit" name="escolha" value="3" class="btn-jogar">✂️ Tesoura</button>
        </div>
    </form>

    <?php if (!empty($resultado)): ?>
        <div class="resultado-box">
            <p><strong>Você escolheu:</strong> <?php echo $jogada_usuario; ?></p>
            <p><strong>O Computador escolheu:</strong> <?php echo $jogada_computador; ?></p>
            
            <div class="status <?php echo $resultado['classe']; ?>">
                <?php echo $resultado['status']; ?>
            </div>

            <div>
                <img class="gif-resultado" src="<?php echo $resultado['gif']; ?>" alt="Animação do resultado">
            </div>

            <a href=""><button class="btn-reset">Jogar Novamente</button></a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>