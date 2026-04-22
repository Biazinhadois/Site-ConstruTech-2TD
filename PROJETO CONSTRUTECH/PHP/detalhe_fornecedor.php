<?php
require_once './init.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$ids = array_column($_SESSION['fornecedores'], 'id_2');

$index = array_search($id, $ids);

if ($index !== false) {

    $fornecedor = $_SESSION['fornecedores'][$index];
} else {
    header('Location: 404.php');
    exit();
}


?>

<!DOCTYPE html>
<html lang="br-pt">

<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Electrolize&family=Outfit:wght@100..900&family=Palette+Mosaic&family=Wellfleet&display=swap"
        rel="stylesheet">
    <title>Cadastro de Produtos</title>
    <link rel="stylesheet" href="../CSS/style.CSS">
</head>

<body>
    <?php
    require_once 'partials/header.php';
    ?>


    <main class="conteudo_fornecedor">
        <form action="detalhe_fornecedor.php?id=<?php echo $fornecedor['id_2']; ?>" method="POST"></form>
        <h1 class="titulo_fornecedor">Detalhe do fornecedor: <?php echo $fornecedor['fornecedor']; ?> </h1>

        <section class="card">
            <h3>Informações Básicas:</h3>
            <div class="grid-info">

                <div><img src="../IMAGENS/marcas.png" width="23px" /> Marcas Principais: 
                    <?php echo $fornecedor['marca_principal']; ?>
                </div>
                <div><img src="../IMAGENS/razao_social.png" width="23px" /> Razão Social: 
                <?php echo $fornecedor['razao_social']; ?></div>
                <div><img src="../IMAGENS/cnpj.png" width="22px" /> CNPJ: <?php echo $fornecedor['cnpj']; ?></div>
                <div><img src="../IMAGENS/endereco.png" width="20px" /> Endereço:<?php echo $fornecedor['endereco']; ?>
                </div>
            </div>
        </section>
        <div class="mini-grid">
            <section class="card">
                <div class="grid-info">

                    <h3><img src="../IMAGENS/telefone.png" width="21px" />Contato Principal</h3>
                    <br>
                    <p><img src="../IMAGENS/nome.png" width="21px" />Vendedor: 
                        <?php echo $fornecedor['nome_consultor']; ?>
                    </p>
                    <p><img src="../IMAGENS/email_pedido.png" width="20px" />E-mail: <?php echo $fornecedor['email']; ?>
                    </p>
                    <p><img src="../IMAGENS/comercial.png" width="21px" />Contato / Whatsapp comercial: 
                        <?php echo $fornecedor['contato']; ?>
                    </p>
                </div>
            </section>
            <section class="card">
                <div class="grid-info">

                    <h3><img src="../IMAGENS/troca_devolucao.png" width="20px" />Trocas e Devoluções</h3>
                    <br>
                    <span>
                        <p><img src="../IMAGENS/check.png" width="20px" />Aceitação de trocas / Devolução:
                        <ul>
                            <li>
                                <?php echo $fornecedor['troca_devolucao']; ?>
                            </li>
                        </ul>
                        </p>
                    </span>

                    <p><img src="../IMAGENS/prazo_entrega.png" width="25px" />Prazo de Entrega: 
                        <?php echo $fornecedor['prazo_entrega']; ?></p>
                </div>
            </section>
        </div>

        <div class="mini-grid">
            <section class="card">
                <div class="grid-info">
                    <h3><img src="../IMAGENS/observacao.png" width="25px" />Observações:</h3>
                    <br>
                    <p><img src="../IMAGENS/pagamento.png" width="22px" />Condição de pagamento: 
                        <?php echo $fornecedor['pagamento_condicacao']; ?>
                    </p>
                    <p><img src="../IMAGENS/pedido_min.png" width="25px" /> Pedido minimo: 
                        <?php echo $fornecedor['pedido_min']; ?>
                    </P>
                    <p><img src="../IMAGENS/confiabilidade.png" width="25px" /> Confiabilidade: 
                        <?php echo $fornecedor['confiabilidade']; ?>
                    </P>

                </div>
            </section>
            <section class="card">
                <br> <br>
                <h3>Retornar a pagina fornecedores:</h3>
                <a href="./fornecedores.php" class="voltar_btn">Voltar</a>

            </section>
        </div>
        </div>
        </form>

    </main>



</body>

</html>