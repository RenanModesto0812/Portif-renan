<?php
$nome = addcslashes($_POST['nome']);
$email = addcslashes($_POST['email']);
$telefone = addcslashes($_POST['telefone']);
$mensagem = addcslashes($_POST['mensagem']);

$para = "renanmodesto50@gmail.com";

$assunto = "mensagem = portifólio";

$corpo = "nome: ".$nome."\n"."email: ".$email."\n"."telefone: ".$telefone."\n"."mensagem".$mensagem;

$cabeca = "from: blacklightyt50@gmail.com"."\n"."reply-to:".$email."\n"."x=mailer:PHP/".phpversion();

if(mail($para, $assunto, $corpo, $cabeca)){
    echo("E-mail enviado com sucesso");
}else{
    echo("houve um erro ao enviar o email");
}


?>