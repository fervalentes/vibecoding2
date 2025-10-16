<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login Admin - Tiny Dreams</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --jasmine-blue:#007C91;
      --jasmine-dark:#003D4D;
      --gold:#F7D774;
      --bg-gradient: linear-gradient(135deg,var(--jasmine-blue),#00B4D8);
      --radius:16px;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: 'Poppins',system-ui,Arial;
      background: var(--bg-gradient);
      color:var(--jasmine-dark);
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      -webkit-font-smoothing:antialiased;
    }

    .login-container {
      background: rgba(255,255,255,0.95);
      border-radius: var(--radius);
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      padding: 40px;
      width: 100%;
      max-width: 420px;
      animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-section {
      text-align: center;
      margin-bottom: 30px;
    }

    .logo {
      width: 80px;
      height: 80px;
      border-radius: 20px;
      background: var(--gold);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--jasmine-dark);
      font-weight: 700;
      font-size: 32px;
      margin-bottom: 16px;
      box-shadow: 0 8px 24px rgba(247, 215, 116, 0.4);
    }

    h1 {
      margin: 0 0 8px;
      color: var(--jasmine-dark);
      font-size: 1.8rem;
    }

    .subtitle {
      color: #6a8690;
      margin: 0;
      font-size: 0.95rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: var(--jasmine-dark);
      font-weight: 500;
      font-size: 0.95rem;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 14px;
      border: 2px solid #e5eef1;
      border-radius: 10px;
      font-size: 1rem;
      font-family: 'Poppins', sans-serif;
      transition: all 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: var(--jasmine-blue);
      box-shadow: 0 0 0 3px rgba(0, 124, 145, 0.1);
    }

    .btn-login {
      width: 100%;
      padding: 14px;
      background: var(--jasmine-dark);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 1.05rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      font-family: 'Poppins', sans-serif;
    }

    .btn-login:hover {
      background: var(--jasmine-blue);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 124, 145, 0.3);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .btn-login:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: none;
    }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 0.9rem;
      display: none;
    }

    .alert.show {
      display: block;
      animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .alert-error {
      background: #fee;
      color: #c33;
      border: 1px solid #fcc;
    }

    .alert-success {
      background: #efe;
      color: #3c3;
      border: 1px solid #cfc;
    }

    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 20px;
    }

    .remember-me input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }

    .remember-me label {
      margin: 0;
      font-weight: 400;
      cursor: pointer;
    }

    .demo-credentials {
      margin-top: 24px;
      padding: 16px;
      background: #f0f8fa;
      border-radius: 8px;
      border-left: 4px solid var(--jasmine-blue);
    }

    .demo-credentials h3 {
      margin: 0 0 12px;
      font-size: 0.95rem;
      color: var(--jasmine-dark);
    }

    .demo-credentials p {
      margin: 4px 0;
      font-size: 0.85rem;
      color: #6a8690;
    }

    .demo-credentials code {
      background: white;
      padding: 2px 6px;
      border-radius: 4px;
      font-family: monospace;
      color: var(--jasmine-blue);
    }

    footer {
      text-align: center;
      margin-top: 24px;
      color: #6a8690;
      font-size: 0.85rem;
    }

    @media (max-width: 480px) {
      .login-container {
        margin: 20px;
        padding: 30px 24px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="logo-section">
      <div class="logo">TD</div>
      <h1>Área Administrativa</h1>
      <p class="subtitle">Tiny Dreams Dashboard</p>
    </div>

    <div id="alert" class="alert"></div>

    <form id="loginForm">
      <div class="form-group">
        <label for="username">Usuário</label>
        <input type="text" id="username" name="username" required autocomplete="username" placeholder="Digite seu usuário">
      </div>

      <div class="form-group">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Digite sua senha">
      </div>

      <div class="remember-me">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Manter-me conectado</label>
      </div>

      <button type="submit" class="btn-login" id="btnLogin">Entrar no Dashboard</button>
    </form>

    <div class="demo-credentials">
      <h3>🔑 Credenciais de Demonstração</h3>
      <p><strong>Usuário:</strong> <code>admin</code></p>
      <p><strong>Senha:</strong> <code>tinydreams2025</code></p>
    </div>

    <footer>
      © 2025 Tiny Dreams - Sistema Protegido
    </footer>
  </div>

  <script>
    // Configuração de credenciais (em produção, isso seria validado no backend)
    const ADMIN_CREDENTIALS = {
      'admin': 'tinydreams2025',
      'jasmine': 'aladdin123',
      'superadmin': 'funkopop2025'
    };

    const SESSION_KEY = 'td_admin_session';
    const SESSION_DURATION = 24 * 60 * 60 * 1000; // 24 horas

    // Verifica se já está logado ao carregar a página
    function checkExistingSession() {
      try {
        const session = localStorage.getItem(SESSION_KEY);
        if (session) {
          const data = JSON.parse(session);
          const now = Date.now();
          if (data.expires > now) {
            // Sessão válida, redireciona para o dashboard
            redirectToDashboard();
            return true;
          } else {
            // Sessão expirada
            localStorage.removeItem(SESSION_KEY);
          }
        }
      } catch (e) {
        console.error('Erro ao verificar sessão:', e);
      }
      return false;
    }

    function showAlert(message, type = 'error') {
      const alert = document.getElementById('alert');
      alert.textContent = message;
      alert.className = `alert alert-${type} show`;
      setTimeout(() => {
        alert.classList.remove('show');
      }, 5000);
    }

    function createSession(username, remember) {
      const sessionData = {
        username: username,
        loginTime: Date.now(),
        expires: Date.now() + SESSION_DURATION,
        remember: remember
      };
      
      try {
        localStorage.setItem(SESSION_KEY, JSON.stringify(sessionData));
        if (remember) {
          // Se "lembrar-me" estiver marcado, também salva em sessionStorage como backup
          sessionStorage.setItem(SESSION_KEY, JSON.stringify(sessionData));
        }
      } catch (e) {
        console.error('Erro ao criar sessão:', e);
      }
    }

    function redirectToDashboard() {
      showAlert('Login realizado com sucesso! Redirecionando...', 'success');
      setTimeout(() => {
        // Redireciona para o dashboard
        window.location.href = 'dash.html';
      }, 1000);
    }

    function handleLogin(e) {
      e.preventDefault();
      
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const remember = document.getElementById('remember').checked;
      const btnLogin = document.getElementById('btnLogin');

      // Validação básica
      if (!username || !password) {
        showAlert('Por favor, preencha todos os campos.');
        return;
      }

      // Desabilita o botão durante a validação
      btnLogin.disabled = true;
      btnLogin.textContent = 'Validando...';

      // Simula um delay de rede (em produção, seria uma chamada ao backend)
      setTimeout(() => {
        // Verifica credenciais
        if (ADMIN_CREDENTIALS[username] && ADMIN_CREDENTIALS[username] === password) {
          createSession(username, remember);
          redirectToDashboard();
        } else {
          showAlert('Usuário ou senha incorretos. Tente novamente.');
          btnLogin.disabled = false;
          btnLogin.textContent = 'Entrar no Dashboard';
          document.getElementById('password').value = '';
          document.getElementById('password').focus();
        }
      }, 800);
    }

    // Event listeners
    document.getElementById('loginForm').addEventListener('submit', handleLogin);

    // Verifica sessão ao carregar
    if (!checkExistingSession()) {
      // Se não houver sessão válida, foca no campo de usuário
      document.getElementById('username').focus();
    }

    // Previne que o formulário seja enviado múltiplas vezes
    let isSubmitting = false;
    document.getElementById('loginForm').addEventListener('submit', (e) => {
      if (isSubmitting) {
        e.preventDefault();
        return false;
      }
      isSubmitting = true;
      setTimeout(() => { isSubmitting = false; }, 2000);
    });
  </script>
</body>
</html>