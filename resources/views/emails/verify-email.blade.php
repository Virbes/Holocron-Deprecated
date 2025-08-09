<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirma tu cuenta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            width: 60px;
            height: 60px;
            margin-bottom: 20px;
        }
        .title {
            color: #2563eb;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            font-size: 16px;
        }
        .content {
            margin-bottom: 30px;
        }
        .button {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #1d4ed8;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('images/favicon/favicon3.png') }}" alt="Logo" class="logo">
            <div class="title">¡Bienvenido a {{ config('app.name') }}!</div>
            <div class="subtitle">Confirma tu cuenta para comenzar</div>
        </div>

        <div class="content">
            <p>Hola <strong>{{ $user->name }} {{ $user->lastname }}</strong>,</p>
            
            <p>Gracias por registrarte en {{ config('app.name') }}. Para completar tu registro y activar tu cuenta, necesitamos que confirmes tu dirección de correo electrónico.</p>
            
            <p>Haz clic en el botón de abajo para verificar tu cuenta:</p>
            
            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="button" style="color: white;">Confirmar mi cuenta</a>
            </div>
            
            <div class="warning">
                <strong>Importante:</strong> Este enlace expirará en 24 horas por seguridad. Si no puedes hacer clic en el botón, copia y pega el siguiente enlace en tu navegador:
                <br><br>
                <a href="{{ $verificationUrl }}" style="color: #2563eb; word-break: break-all;">{{ $verificationUrl }}</a>
            </div>
            
            <p>Si no creaste esta cuenta, puedes ignorar este correo electrónico.</p>
        </div>

        <div class="footer">
            <p>Este es un correo automático, por favor no respondas a este mensaje.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>