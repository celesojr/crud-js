<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Meu teste de Front End</title>
</head>
<body>
    
        <div>              
                <h4>Cadastro de usuario</h4>
                <form id="cadUsuario" action="" method="post">
                    <label>Nome:</label><input type="text" name="nome" id="nome" />
                    <label>Email:</label><input type="text" name="email" id="email" />
                   
                    <br/><br/>
                    <input id="button" type="button" value="Salvar" id="salvar" />
                </form>
            </div>
    </body>
</html>
<script>
  
    $(document).ready(function(){
        $('#button').click(function(){
            var nome = $('#nome').val();
            var email = $('#email').val();
            
            $.ajax({
                url: 'http://localhost/crud/api.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({name: nome, email: email}),
                success: function(response) {
                    alert('Usuário cadastrado com sucesso! ID: ' + response.id , response.name, response.email);
                },
                error: function() {
                    alert('Erro ao cadastrar usuário.');
                }
            });
        });
    });

   
</script>   
