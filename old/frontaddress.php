<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Address</title>
</head>
<body>
    
        <div>              
                <h4>Novo Endereço</h4>
                <form  action="" method="post">
                    <label>Endereço:</label><input type="text" name="nameaddress" id="nameaddress" />
                    <label>Numeró:</label><input type="text" name="numberaddress" id="numberaddress" />
                   
                    <br/><br/>
                    <input id="button" type="button" value="Salvar" id="salvar" />
                </form>
            </div>
    </body>
</html>
<script>
  
    $(document).ready(function(){
        $('#button').click(function(){
            var nome = $('#nameaddress').val();
            var email = $('#numberaddress').val();
            
            $.ajax({
                url: 'http://localhost/crud/api.php?address',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({name: nome, email: email}),
                success: function(response) {
                    alert('Endereço Cadastrado Com Sucesso! ID: ' + response.id , response.name, response.email);
                },
                error: function() {
                    alert('Erro ao cadastrar Endereço.');
                }
            });
        });
    });

   
</script>   
