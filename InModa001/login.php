?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InModa - Iniciar Sesión</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    .login-box { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .login-box:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
    .help-question-mark { position: fixed; bottom: 20px; right: 20px; font-size: 2rem; color: #e63946; cursor: pointer; transition: transform 0.2s ease; }
    .help-question-mark:hover { transform: scale(1.2); }
    .password-wrapper { position: relative; }
    .toggle-password { position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; color: #555; }
</style>
</head>
<body class="login-body">
<div class="login-container">
    <div class="login-box">
        <div class="logo-top">
            <img src="assets/images/inmoda-logo.png" alt="Logo InModa" />
        </div>
        <div class="welcome-section">
            <span class="hand-wave-icon">👋</span>
            <h1>¡Bienvenid@ a InModa!</h1>
            <p>Ingresa tus credenciales para continuar</p>
        </div>

        <?php if($error): ?>
            <p style="color:#ff4d4d; margin-top:10px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="login-form">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input id="usuario" name="usuario" type="text" placeholder="Ej. ADMIN o VENDEDOR" required />
            </div>
            <div class="form-group password-wrapper">
                <label for="clave">Contraseña</label>
                <input id="clave" name="clave" type="password" placeholder="Ingresa tu contraseña" required />
                <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
            </div>
            <button type="submit" class="btn-acceder">Acceder</button>
        </form>
    </div>
</div>

<div class="help-question-mark" onclick="alert('¿Necesitas ayuda? Escríbenos a soporte@inmoda.com')">?</div>

<script>
    const hand = document.querySelector('.hand-wave-icon');
    if(hand) {
        hand.addEventListener('mouseover', () => { hand.style.transform = 'rotate(20deg)'; });
        hand.addEventListener('mouseout', () => { hand.style.transform = 'rotate(0deg)'; });
    }

    document.querySelectorAll('.form-group input').forEach(input => {
        input.addEventListener('focus', () => { input.style.borderColor = '#1d3557'; });
        input.addEventListener('blur', () => { input.style.borderColor = ''; });
    });

    const btn = document.querySelector('.btn-acceder');
    btn.addEventListener('mouseover', () => { btn.style.opacity = '0.9'; });
    btn.addEventListener('mouseout', () => { btn.style.opacity = '1'; });

    function togglePassword() {
        const input = document.getElementById('clave');
        const icon = document.querySelector('.toggle-password');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>