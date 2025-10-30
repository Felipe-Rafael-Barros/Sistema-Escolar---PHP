<?php
include ("app/models/aluno.php");
include ("app/config/db.php");

$aluno = new Aluno("Felipe Barros");

echo $aluno->resposta();;