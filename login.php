$usuario = $_POST["nome"];
$senha = $_POST["senha"];
if($usuario === "admin" && $senha === ""){
    return(echo "Login realizado com sucesso!");
}else{
    return ( echo "Usuário ou senha inválidos.");
}