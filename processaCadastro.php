<?php
// Verificação de segurança: garante que o acesso ocorreu via formulário POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recebimento e armazenamento dos dados em variáveis
    // Os índices do $_POST devem corresponder exatamente aos atributos "name" do HTML
    $nomeColaborador = isset($_POST['nome1']) ? htmlspecialchars($_POST['nome1']) : 'Não informado';
    $idadeColaborador = isset($_POST['idade2']) ? (int)$_POST['idade2'] : 0;
    $profissaoColaborador = isset($_POST['profissao3']) ? htmlspecialchars($_POST['profissao3']) : 'Não informada';
    $salarioPretendido = isset($_POST['salario4']) ? (float)$_POST['salario4'] : 0.0;
    $experienciaAnterior = isset($_POST['experiencia5']) ? htmlspecialchars($_POST['experiencia5']) : 'Sem histórico';

    // Formatando o salário para o padrão de moeda brasileiro (R$)
    $salarioFormatado = number_format($salarioPretendido, 2, ',', '.');
    
} else {
    // Redireciona para o formulário se o arquivo for acessado diretamente no navegador
    header("Location: cadastro.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro - Lojas Brincos & Cia</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-content w3-margin-top" style="max-width: 600px;">
        <div class="w3-card-4 w3-white w3-padding-large w3-round">
            
            <header class="w3-container w3-pink w3-center w3-round">
                <h2>Confirmação de Cadastro</h2>
                <p>Lojas Brincos & Companhia</p>
            </header>

            <!-- Exibição dos dados coletados (uma informação por linha) -->
            <div class="w3-container w3-margin-top">
                <ul class="w3-ul w3-border w3-round">
                    <li><b>Nome Completo:</b> <?php echo $nomeColaborador; ?></li>
                    <li><b>Idade:</b> <?php echo $idadeColaborador; ?> anos</li>
                    <li><b>Profissão:</b> <?php echo $profissaoColaborador; ?></li>
                    <li><b>Salário Pretendido:</b> R$ <?php echo $salarioFormatado; ?></li>
                    <li><b>Experiência Anterior:</b> <?php echo nl2br($experienciaAnterior); ?></li>
                </ul>
            </div>

            <!-- Mensagem personalizada obrigatória contendo Nome, Profissão e Experiência -->
            <div class="w3-panel w3-pale-green w3-leftbar w3-border-green w3-margin-top w3-padding">
                <h3>Cadastro recebido com sucesso!</h3>
                <p>
                    Agradecemos o interesse, <b><?php echo $nomeColaborador; ?></b>! Analisaremos o seu perfil para a vaga de 
                    <b><?php echo $profissaoColaborador; ?></b>. O histórico informado (<i>"<?php echo $experienciaAnterior; ?>"</i>) 
                    será avaliado pela nossa equipe de Recursos Humanos em breve.
                </p>
            </div>

            <!-- Botão/Link para retornar ao formulário -->
            <div class="w3-center w3-margin-top">
                <a href="cadastro.html" class="w3-button w3-dark-grey w3-round-large w3-hover-black">
                    &laquo; Voltar ao Formulário
                </a>
            </div>

        </div>
    </div>

</body>
</html>