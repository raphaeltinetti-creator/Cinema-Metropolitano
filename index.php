<?php
function PrecoSessao(string $tipo){
    if($tipo == 'sessao2D'){
        return  28.00;
    } else if ($tipo == 'sessao3D'){
        return  36.00;
    } else if ($tipo == 'vip'){
        return  50.00;
    } else {
        return 0;
    }
}

function MeiaEntrada(int $age, $est){
    
    if ($est || $age < 12 || $age >= 60){
        return true;
    } else {
        return false;
    }
}

function PermissaoClassi( int $idade, string $class){
    if ($class == 'livre'){
        return true;
    } 
    
    else if($idade >= $class){
        return true;
    } 
    else {
        return false;
    }
}

function PrecoFinalIngress($tipo, $age, $est, $dia){
    $Restipo = PrecoSessao($tipo);
    $IdaEst = MeiaEntrada($age, $est);
    
    if ($IdaEst == true){

    $valorDesconto = $Restipo * (50 / 100); 
    $PrecoFinal = $Restipo - $valorDesconto;

        return $PrecoFinal;
    } else if ($dia == 'terca'){
        $valorDesconto = $Restipo * (20/100);
        $PrecoFinal = $Restipo - $valorDesconto;
        return $PrecoFinal;
    } else {
        return $Restipo;
    }
}

function FormatarReais($num){
    return 'R$ ' . number_format($num, 2,',','.');
}

$resultado = '';
$idade ='';
$sessao = '';
$classificacao ='';
$dia = '';
$quantidade = '';
$estudante = '';
$combo = '';
$tipo_resultado = '';

if (isset($_POST['botao'])){
$idade = (int) $_POST['idade'];
$sessao = $_POST['sessao'];
$classificacao = $_POST['class'];
$dia = $_POST['dia'];
$quantidade = (int) $_POST['ingresso'];
$estudante = isset($_POST['caixaCheck']);
$combo = isset($_POST['comboCheck']);

if($idade < 0 || $_POST['idade'] == '' || $idade > 120){
    $tipo_resultado = 'erro';
    $resultado = 'ERRO de idade';
} else if ($quantidade > 6 || $quantidade < 1){
    $tipo_resultado = 'erro';
    $resultado = 'ERRO de quantidade de ingresso';
} else if($sessao == 'selecione'|| $classificacao =='selecione' || $dia =='selecione'){
    $tipo_resultado = 'erro';
    $resultado =  'ERRO de seleção';
} else {
    $resposta = PermissaoClassi($idade,$classificacao);
     if($resposta == false){
        $tipo_resultado = 'bloqueado';
        $resultado = 'Bloqueado por falta de idade adequada!';
    } else {
        $preco = PrecoFinalIngress($sessao, $idade, $estudante, $dia);
         if($combo == true){
            $valorCombo = 22;
        }
          else {
            $valorCombo = 0;
        }
        $precoCombo = $preco + $valorCombo;
        $multi = $precoCombo * $quantidade;
        $total = FormatarReais($multi);
        $tipo_resultado = 'aprovado';
        $resultado = 'Preço do ingresso: '.FormatarReais($preco).' Combo: '.FormatarReais($valorCombo).' Total: '.$total ;
    }
}
}
include 'includes/cabecalho.php';
?>

<form id="formulario" class="form" method="post" action="">
    <label for="idade">Idade: </label>
    <input type="number" name="idade" id="idade">

    <label for="caixaCheck">Estudante?: </label>
    <input type="checkbox" name="caixaCheck" id="caixaCheck">

    <p id="aviso" class="hide">Apresente a carteirinha</p>

    <label for="sessao">Sessão:</label>
    <select name="sessao" id="sessao">
        <option value="selecione">Selecione</option>
        <option value="sessao2D">2D</option>
        <option value="sessao3D">3D</option>
        <option value="vip">VIP</option>
    </select>

    <label for="class">Classificação do filme:</label>
    <select name="class" id="class">
        <option value="selecione">Selecione</option>
        <option value="livre">Livre</option>
        <option value="10">10</option>
        <option value="12">12</option>
        <option value="14">14</option>
        <option value="16">16</option>
        <option value="18">18</option>
    </select>

    <label for="dia">Dia da semana:</label>
    <select name="dia" id="dia">
        <option value="selecione">Selecione</option>
        <option value="segunda">Segunda-Feira</option>
        <option value="terca">Terça-Feira</option>
        <option value="quarta">Quarta-Feira</option>
        <option value="quinta">Quinta-Feira</option>
        <option value="sexta">Sexta-Feira</option>
        <option value="sabado">Sábado</option>
        <option value="domingo">Domingo</option>
    </select>
 
    <label for="comboCheck">Deseja combo:</label>
    <input type="checkbox" name="comboCheck" id="comboCheck">

    <label for="ingresso">Quantidade de ingressos:</label>
    <input type="number" name="ingresso" id="ingresso">

    <button type="submit" id="botao" value="enviar" name="botao">Enviar</button>
</form>

<div id="res" class="<?= $tipo_resultado ?>">
    <?php
     echo $resultado;
    ?>

</div>
<?php include 'includes/rodape.php'; ?>