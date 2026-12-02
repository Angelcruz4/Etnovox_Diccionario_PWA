<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mailMessage->subject ?? 'EtnoVox' }}</title>
    <style>
        /* ============================================
        ESTILOS ETNOVOX PARA CORREOS
        ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background-color: #0A0A0A;
            color: #F2F2F2;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .email-wrapper {
            background-color: #0A0A0A;
            padding: 40px 20px;
        }

        .email-container {
            max-width: 580px;
            margin: 0 auto;
            background: #1A1A1A;
            border-radius: 16px;
            border: 1px solid #6B6B6B;
            padding: 40px 45px;
        }

        /* ============================================
        HEADER
        ============================================ */
        .email-header {
            text-align: center;
            padding-bottom: 24px;
            border-bottom: 2px solid #6B6B6B;
            margin-bottom: 28px;
        }

        .email-logo {
            max-width: 100px;
            height: auto;
            display: block;
            margin: 0 auto 12px;
        }

        .email-header h1 {
            font-family: 'Montserrat', 'Segoe UI', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #F2F2F2;
            letter-spacing: -0.5px;
            margin: 0;
        }

        /* ============================================
        BODY
        ============================================ */
        .email-body {
            margin-bottom: 28px;
        }

        .email-body p {
            color: #CCCCCC;
            font-size: 15px;
            margin-bottom: 16px;
            line-height: 1.7;
        }

        .email-body p strong {
            color: #F2F2F2;
        }

        .email-body .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #F2F2F2;
            margin-bottom: 12px;
        }

        /* ============================================
        BOTÓN
        ============================================ */
        .btn-wrapper {
            text-align: center;
            margin: 28px 0;
        }

        .btn-reset {
            display: inline-block;
            background-color: #A6A6A6;
            color: #0A0A0A !important;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 36px;
            border-radius: 500px;
            font-family: 'Montserrat', 'Segoe UI', sans-serif;
            letter-spacing: 0.5px;
        }

        .btn-reset:hover {
            background-color: #F2F2F2;
        }

        /* ============================================
        INFO BOX
        ============================================ */
        .info-box {
            background-color: #0A0A0A;
            border: 1px solid #6B6B6B;
            border-radius: 8px;
            padding: 16px 20px;
            margin: 20px 0;
        }

        .info-box p {
            color: #CCCCCC;
            font-size: 13px;
            margin: 0;
        }

        .info-box p strong {
            color: #F2F2F2;
        }

        /* ============================================
        FOOTER
        ============================================ */
        .email-footer {
            text-align: center;
            padding-top: 24px;
            border-top: 2px solid #6B6B6B;
            margin-top: 28px;
        }

        .email-footer p {
            color: #6B6B6B;
            font-size: 12px;
            margin-bottom: 6px;
            line-height: 1.5;
        }

        .email-footer a {
            color: #A6A6A6;
            text-decoration: underline;
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 640px) {
            .email-container {
                padding: 28px 20px;
            }

            .email-header h1 {
                font-size: 18px;
            }

            .email-logo {
                max-width: 80px;
            }

            .btn-reset {
                font-size: 14px;
                padding: 12px 28px;
                width: 100%;
                text-align: center;
            }

            .email-body p {
                font-size: 14px;
            }

            .email-body .greeting {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .email-container {
                padding: 20px 16px;
            }

            .email-header h1 {
                font-size: 16px;
            }

            .email-logo {
                max-width: 65px;
            }

            .btn-reset {
                font-size: 13px;
                padding: 10px 20px;
            }

            .email-body p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #0A0A0A; padding: 30px 15px;">
        <tr>
            <td align="center">
                <div class="email-container">

                    {{-- HEADER --}}
                    <div class="email-header">

                        {{-- LOGO COMO IMAGEN ENLACE (para que funcione en todos los correos) --}}
                        <a href="{{ url('/') }}" target="_blank" style="display: block; text-decoration: none;">
                            <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="EtnoVox" class="email-logo" style="max-width: 100px; height: auto; display: block; margin: 0 auto 12px; filter: brightness(0) invert(1);">
                        </a>

                        <h1>{{ $mailMessage->subject ?? 'EtnoVox' }}</h1>
                    </div>

                    {{-- BODY --}}
                    <div class="email-body">

                        {{-- SALUDO --}}
                        @if (! empty($greeting))
                            <p class="greeting">{{ $greeting }}</p>
                        @else
                            @if ($level === 'error')
                                <p class="greeting">@lang('Whoops!')</p>
                            @else
                                <p class="greeting">¡Hola!</p>
                            @endif
                        @endif

                        {{-- LÍNEAS DEL MENSAJE --}}
                        @foreach ($introLines as $line)
                            <p>{!! $line !!}</p>
                        @endforeach

                        {{-- BOTÓN --}}
                        @if (isset($actionText))
                            <div class="btn-wrapper">
                                <a href="{{ $actionUrl }}" class="btn-reset" style="display: inline-block; background-color: #A6A6A6; color: #0A0A0A !important; text-decoration: none; font-weight: 700; font-size: 15px; padding: 14px 36px; border-radius: 500px; font-family: 'Montserrat', 'Segoe UI', sans-serif; letter-spacing: 0.5px;">
                                    {{ $actionText }}
                                </a>
                            </div>
                        @endif

                        {{-- LÍNEAS DE CIERRE --}}
                        @foreach ($outroLines as $line)
                            <p>{!! $line !!}</p>
                        @endforeach

                        {{-- ENLACE DE RESPALDO (por si el botón falla) --}}
                        @if (isset($actionUrl))
                            <p style="font-size: 13px; color: #6B6B6B; margin-top: 16px; word-break: break-all;">
                                <span style="color: #6B6B6B;">Si el botón no funciona, copia este enlace:</span>
                                <br>
                                <span style="color: #A6A6A6; font-size: 12px;">
                                    {{ $actionUrl }}
                                </span>
                            </p>
                        @endif

                        {{-- SALUTACIÓN --}}
                        @if (! empty($mailMessage->salutation))
                            <p style="margin-top: 20px; color: #CCCCCC;">{{ $mailMessage->salutation }}</p>
                        @endif
                    </div>

                    {{-- FOOTER --}}
                    <div class="email-footer">
                        <p>
                            © {{ date('Y') }} <strong style="color: #CCCCCC;">EtnoVox</strong>.
                            Rompiendo barreras lingüísticas.
                        </p>
                        <p style="font-size: 11px; color: #6B6B6B;">
                            Este es un mensaje automático, por favor no respondas a este correo.
                        </p>
                        <p style="font-size: 11px; color: #6B6B6B; margin-top: 8px;">
                            <a href="{{ route('terminos') }}" style="color: #A6A6A6; text-decoration: underline;">Términos</a>
                            &nbsp;|&nbsp;
                            <a href="{{ route('privacidad') }}" style="color: #A6A6A6; text-decoration: underline;">Privacidad</a>
                            &nbsp;|&nbsp;
                            <a href="{{ route('ayuda') }}" style="color: #A6A6A6; text-decoration: underline;">Ayuda</a>
                        </p>
                    </div>

                </div>
            </td>
        </tr>
    </table>

</body>
</html>