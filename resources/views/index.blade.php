<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Prova-doutbox</title>
    </head>
    <body>
        <div style="border: 3px solid black">
            <h2>Criar Cobranca</h2>
            <form action="/register" method="post">
                @csrf
                <input name="valor" type="number" min="0.01" step="0.01">
                <button>Criar QrCode</button>
            </form>
        </div>
    </body>
</html>


