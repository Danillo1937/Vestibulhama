<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="/Vestibulhama/Src/cadastroQuestao/cadastroQuestao.css">
</head>
<body>
<?php
     include_once('../navbar/navbar.html');
     ?>
  <h1>Adicionar Nova <span>Questão</span></h1>

  <form method="post" action="cadastrarQuestao.php">
    <label for="faculdade">Faculdade</label>
    <input type="text" id="faculdade" name="faculdade">

    <label for="materia">Matéria</label>
    <input type="text" id="materia" name="materia">

    <label for="enunciado">Enunciado da Questão</label>
    <input type="text" id="enunciado" name="enunciado">

    <label for="foto">Foto Complementar da Questão</label>
    <input type="text" id="foto" name="foto">

    <label for="correta">Alternativa Correta (A, B, C, D, E)</label>
    <input type="text" id="correta" name="correta">

    <label for="altA">Alternativa A</label>
    <input type="text" id="altA" name="altA">

    <label for="altB">Alternativa B</label>
    <input type="text" id="altB" name="altB">

    <label for="altC">Alternativa C</label>
    <input type="text" id="altC" name="altC">

    <label for="altD">Alternativa D</label>
    <input type="text" id="altD" name="altD">

    <label for="altE">Alternativa E</label>
    <input type="text" id="altE" name="altE">

    <label for="ano">Ano da Prova</label>
    <select id="ano" name="ano">
      <option value="2024">2024</option>
      <option value="2023">2023</option>
      <option value="2022">2022</option>
    </select>

    <div class="buttons">
      <button type="submit" class="btn">Adicionar Prova</button>
      <button type="button" class="btn btn-alt">Adicionar Mais</button>
    </div>
  </form>
  <?php
  include_once('../footer/footer.html');
  ?>
</body>

</html>