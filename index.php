<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Teste 4.Events</title>
</head>
<body align="center">
<h1>Lista de Frutas</h1>
<table border="1" id="frutaTable" align="center">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Ação</th>
        </tr>
        <tr>
    <tbody></tbody>
    
        </tr>
    </thead>


    
</body>
</html>

<script>
    
        fetch('http://localhost/crud/api.php')
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('#frutaTable tbody');
                data.forEach(fruta => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${fruta.id}</td>
                        <td>${fruta.nome}</td>
                        <td>${fruta.preco}</td>
                        <td><a href="delete.php?id=${fruta.id}">Deletar</a></td>
                    `;
                    tbody.appendChild(row); 
              
                });
            })
            .catch(error => console.error('Erro ao carregar as frutas:', error));
    </script>
