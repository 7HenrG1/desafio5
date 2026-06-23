<?php

$titulo = '';
$premio = '';
$valor = '';
$dataSorteio = '';
$quantidade = 0;
$imagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo'] ?? '');
    $premio = trim($_POST['premio'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    $dataSorteio = $_POST['data'] ?? '';
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if ($quantidade < 50 || $quantidade > 500) {
        $erro = "A quantidade deve ser entre 50 e 500 bilhetes.";
    }

    if (!$erro && isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];

        if (in_array($_FILES['imagem']['type'], $permitidos)) {

            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }

            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);

            $novoNome = uniqid() . '.' . $ext;

            $destino = "uploads/" . $novoNome;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $imagem = $destino;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gerador de Rifas</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f1f1f1;
    margin:0;
    padding:20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

form{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

input, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    box-sizing:border-box;
}

button{
    background:#28a745;
    color:white;
    border:none;
    padding:12px 20px;
    cursor:pointer;
    border-radius:5px;
}

.imprimir{
    background:#007bff;
    margin-bottom:20px;
}

.bilhetes{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:15px;
}

.bilhete{
    background:white;
    border:2px dashed #444;
    display:flex;
    min-height:180px;
    page-break-inside:avoid;
}

.info{
    flex:1;
    padding:10px;
}

.numero{
    width:90px;
    background:#ffc107;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
    font-weight:bold;
    border-left:2px dashed #444;
}

img{
    width:100%;
    max-height:100px;
    object-fit:cover;
    margin-top:10px;
}

.erro{
    color:red;
    font-weight:bold;
    margin-top:10px;
}

@media print{

    form,
    .imprimir{
        display:none;
    }

    body{
        background:white;
    }

    .bilhete{
        break-inside:avoid;
    }
}

</style>
</head>
<body>

<div class="container">

<h1>Gerador de Bilhetes de Rifa</h1>

<form method="POST" enctype="multipart/form-data">

    <label>Título da Rifa</label>
    <input type="text" name="titulo" required>

    <label>Prêmio(s)</label>
    <textarea name="premio" required></textarea>

    <label>Valor do Bilhete</label>
    <input type="number" step="0.01" name="valor" required>

    <label>Data do Sorteio</label>
    <input type="date" name="data" required>

    <label>Quantidade (50 a 500)</label>
    <input type="number" name="quantidade" min="50" max="500" required>

    <label>Imagem do Prêmio</label>
    <input type="file" name="imagem" accept="image/*">

    <button type="submit">Gerar Bilhetes</button>

</form>

<?php if($erro): ?>
    <p class="erro"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<?php if(!$erro && $quantidade > 0): ?>

<button class="imprimir" onclick="window.print()">
    Imprimir Bilhetes
</button>

<div class="bilhetes">

<?php for($i=1;$i<=$quantidade;$i++): ?>

    <div class="bilhete">

        <div class="info">

            <h3><?= htmlspecialchars($titulo) ?></h3>

            <strong>Prêmio:</strong>
            <p><?= nl2br(htmlspecialchars($premio)) ?></p>

            <strong>Valor:</strong>
            R$ <?= number_format($valor,2,',','.') ?>

            <br><br>

            <strong>Sorteio:</strong>
            <?= date('d/m/Y', strtotime($dataSorteio)) ?>

            <?php if($imagem): ?>
                <img src="<?= htmlspecialchars($imagem) ?>" alt="">
            <?php endif; ?>

        </div>

        <div class="numero">
            <?= str_pad($i,3,'0',STR_PAD_LEFT) ?>
        </div>

    </div>

<?php endfor; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>