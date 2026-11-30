<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Recuperação de Acesso</title>

        <link rel="stylesheet" href="{{ asset('css/mail.css') }}">
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h2>Recuperação de Acesso</h2>
            </div>
            <div class="email-body">
                <p>Olá {{ $data['toName'] }},</p>
                <p>Recebemos sua solicitação para redefinir a senha da conta {{ $data['toEmail'] }}.</p>
                <p>Utilize o botão abaixo para prosseguir com a redefinição:</p>
                <div class="email-button">
                    <a href="{{ env('APP_URL') }}/forgout/{{ $data['token'] }}" style="font-size: 20px; background-color: #0D0D04;">Recuperar Minha Senha</a>
                </div>
                <p class="email-footer">
                    Se você não solicitou esta alteração, ignore este e-mail.
                    </br>
                    Este código é válido por tempo limitado.
                </p>
            </div>
            <div class="email-footer">
                <p>{{ env('APP_NAME') }} • {{ env('MAIL_FROM_ADDRESS') }}</p>
            </div>
        </div>
    </body>
</html>