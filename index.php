<?php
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

<div id="res"></div>

<?php include 'includes/rodape.php'; ?>