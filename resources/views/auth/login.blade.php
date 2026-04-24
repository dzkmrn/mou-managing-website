<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Stakeholder Management System</title>
    
    <!-- CDN Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

    </style>
    
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="row">
            <div class="col-sm-6">
                <img src="/images/logo_login.png" alt="Splash Image" style="width: 465.524px; height: auto;" />
            </div>
            <div class="col-sm-6">
                <div class="title" style="font-size: 24px; font-weight: 600; text-align: center; padding-bottom: 8px;">
                <img src="/images/bcf_logo.png" alt="Logo" style="width: 166px; he4ght: auto;">
                <p>
                    Selamat Datang
                </p>
                <p>di Stakeholder Management System</p>
            </div>
            <div class="subtitle"
                style="font-size: 16px; font-style: normal; font-weight: 600; line-height: normal; text-align: center; margin-bottom: 30px; color: ##1F1F1F; padding-bottom: 8px;">
                Masuk untuk mengelola data mitra anda
            </div>
            <form action="{{ route('login.post') }}" method="POST" style="display: flex; flex-direction: column; align-items: center; width: fit-content;">
                @csrf
                <div class="form-group" style="margin-bottom: 15px; position: relative;">
                    <label for="username"
                        style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;  sans-serif;">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username anda" required
                        style="width: 472px; padding: 10px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;  sans-serif; font-style:italic; font-weight:400;"
                        onfocus="this.style.borderColor='#007bff';" onblur="this.style.borderColor='#ccc';">
                </div>
                <div class="form-group" style="margin-bottom: 15px; position: relative;">
                    <label for="password"
                        style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;  sans-serif;">Kata
                        Sandi:</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi anda" required
                            style="width: 472px; padding: 10px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;  sans-serif; sans-serif; font-style:italic; font-weight:400;"
                            onfocus="this.style.borderColor='#007bff';" onblur="this.style.borderColor='#ccc';">
                        <button type="button" id="togglePassword"
                            style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; outline: none;">
                            <i class="bi bi-eye">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                </svg>
                            </i>
                        </button>
                    </div>
                </div>
                <button type="submit"
                    style="width: 472px; padding: 10px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; background-color: #0D4690; color: white; cursor: pointer; box-sizing: border-box;  sans-serif;"
                    onmouseover="this.style.backgroundColor='#0D4690';"
                    onmouseout="this.style.backgroundColor='#0C3F82';">Masuk</button>
            </form>
            
            <script>
                const passwordInput = document.getElementById('password');
                const togglePasswordButton = document.getElementById('togglePassword');
                const eyeIcon = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                    </svg>
                `;
                const eyeSlashIcon = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                        <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                        <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                        <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                    </svg>
                `;
            
                togglePasswordButton.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? `<i class="bi bi-eye">${eyeIcon}</i>` : `<i class="bi bi-eye-slash">${eyeSlashIcon}</i>`;
                });
            </script>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
</body>

</html>
