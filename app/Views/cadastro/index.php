<!doctype html>
<html lang="pt-BR">

<head>
    <title>Cadastro com Ajax</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center">
            <h3>Cadastro (Ajax + MVC)</h3>
            <a href="/MvcJquery/public/user" class="btn btn-sm btn-secondary">Voltar Users</a>
        </div>

        <hr>

        <!-- FORM -->
        <form id="Form" class="d-flex flex-wrap gap-2">

            <input id="nome" name="nome" placeholder="Nome" type="text" class="form-control w-auto">
            <input id="idade" name="idade" placeholder="Idade" type="number" class="form-control w-auto">
            <input id="endereco" name="endereco" placeholder="Endereço" type="text" class="form-control w-auto">

            <input id="datanasc" name="datanasc" type="date" class="form-control w-auto">

            <button class="btn btn-success">Cadastrar</button>
        </form>

        <!-- TABELA -->
        <div class="mt-5">
            <h5>Lista de Cadastros</h5>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Nome</th>
                        <th>Idade</th>
                        <th>Endereço</th>
                        <th>Data Nasc</th>
                    </tr>
                </thead>

                <tbody id="tbody"></tbody>
            </table>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // 🔥 INSERIR
        function setDados() {

            const dados = {
                nome: $("#nome").val(),
                idade: $("#idade").val(),
                endereco: $("#endereco").val(),
                datanasc: $("#datanasc").val()
            }

            $.post('/MvcJquery/public/cadastro/setDados', dados, function(res) {

                if (res.success) {
                    $("#Form")[0].reset()
                    getDados()
                } else {
                    alert("Erro ao cadastrar")
                }

            }, 'json')
        }

        // 🔥 LISTAR
        function getDados() {

            $.getJSON('/MvcJquery/public/cadastro/getDados', function(data) {

                const tbody = $("#tbody")
                tbody.empty()

                data.forEach(item => {

                    const tr = $("<tr>")

                    tr.append($("<td>").text(item.nome))
                    tr.append($("<td>").text(item.idade))
                    tr.append($("<td>").text(item.endereco))
                    tr.append($("<td>").text(item.datanasc))

                    tbody.append(tr)
                })
            })
        }

        // 🚀 INICIALIZAÇÃO
        $(document).ready(function() {

            $("#Form").on("submit", function(e) {
                e.preventDefault()
                setDados()
            })

            getDados()
        })
    </script>

</body>

</html>