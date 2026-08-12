<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CODEX // Neural Authentication</title>
    <link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
    <!-- Include SweetAlert2 for beautiful pop-ups -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="matrix-bg"></div>
    
    <div class="container">
        <div class="header">
            <h1 class="title glitch">CODEX NETWORK</h1>
            <p class="subtitle">NEURAL IMPRINT AUTHENTICATION</p>
            <div class="terminal-text" id="terminalStatus">
                > SYSTEM READY FOR AUTHENTICATION<br>
                > ENTER CREDENTIALS...
            </div>
        </div>

        <!-- LOGIN FORM (default) -->
        <form id="loginForm" class="auth-form">
            @csrf
            <div class="form-group">
                <label class="label" for="login_real_name">REAL NAME</label>
                <input type="text" 
                       id="login_real_name" 
                       name="real_name" 
                       class="input-field" 
                       placeholder="Enter your legal designation"
                       required>
            </div>

            <div class="form-group">
                <label class="label" for="login_cyber_nickname">CYBER NICKNAME</label>
                <input type="text" 
                       id="login_cyber_nickname" 
                       name="cyber_nickname" 
                       class="input-field" 
                       placeholder="Enter your digital handle"
                       required>
                <small style="color: rgba(0, 240, 255, 0.6); display: block; margin-top: 0.5rem;">
                    Your neural imprint identity
                </small>
            </div>

            <div class="button-group">
                <button type="submit" class="cyber-button primary">
                    AUTHENTICATE IMPRINT
                </button>
                
                <button type="button" id="showRegisterBtn" class="cyber-button secondary">
                    REGISTER NEW IMPRINT
                </button>
            </div>
        </form>

        <!-- REGISTER FORM (hidden by default) -->
        <form id="registerForm" class="auth-form" style="display: none;">
            @csrf
            <div class="form-group">
                <label class="label" for="register_real_name">REAL NAME</label>
                <input type="text" 
                       id="register_real_name" 
                       name="real_name" 
                       class="input-field" 
                       placeholder="Enter your legal designation"
                       required>
            </div>

            <div class="form-group">
                <label class="label" for="register_cyber_nickname">CYBER NICKNAME</label>
                <input type="text" 
                       id="register_cyber_nickname" 
                       name="cyber_nickname" 
                       class="input-field" 
                       placeholder="Choose your digital handle"
                       required>
                <small style="color: rgba(0, 240, 255, 0.6); display: block; margin-top: 0.5rem;">
                    This will be your permanent network identity
                </small>
            </div>

            <div class="button-group">
                <button type="submit" class="cyber-button primary">
                    REGISTER NEURAL IMPRINT
                </button>
                
                <button type="button" id="showLoginBtn" class="cyber-button secondary">
                    BACK TO AUTHENTICATION
                </button>
            </div>
        </form>

        <div class="footer">
            <div class="system-info">
                <span>v2.0.1 // NEURAL AUTHENTICATION SYSTEM</span>
                <span>STATUS: <span style="color: #00ff41;">SECURE</span></span>
                <span>{{ date('Y-m-d H:i:s') }} UTC</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const showRegisterBtn = document.getElementById('showRegisterBtn');
            const showLoginBtn = document.getElementById('showLoginBtn');
            const terminalStatus = document.getElementById('terminalStatus');
            
            // Toggle between login and register forms
            showRegisterBtn.addEventListener('click', function() {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                terminalStatus.innerHTML = '> INITIATING NEW IMPRINT REGISTRATION<br>> ENTER NEW IDENTITY...';
            });
            
            showLoginBtn.addEventListener('click', function() {
                registerForm.style.display = 'none';
                loginForm.style.display = 'block';
                terminalStatus.innerHTML = '> SYSTEM READY FOR AUTHENTICATION<br>> ENTER CREDENTIALS...';
            });
            
            // Handle login form submission
            loginForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const submitBtn = loginForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'AUTHENTICATING...';
                submitBtn.disabled = true;
                
                try {
                    const formData = new FormData(loginForm);
                    
                    const response = await fetch("{{ route('login') }}", {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (response.ok && result.status === 'success') {
                        // Login successful
                        Swal.fire({
                            title: 'AUTHENTICATION SUCCESSFUL',
                            html: '<div style="font-family: monospace; color: #00ff41;">' +
                                  '> NEURAL IMPRINT VERIFIED<br>' +
                                  '> WELCOME: ' + result.data.cyber_nickname + '<br>' +
                                  '> STATUS: AUTHENTICATED</div>',
                            icon: 'success',
                            background: '#0a0a0a',
                            color: '#fff',
                            confirmButtonText: 'PROCEED',
                            confirmButtonColor: '#00ff41',
                            customClass: {
                                popup: 'cyber-popup',
                                title: 'cyber-title'
                            }
                        }).then(() => {
                            // Redirect to team assign page
                            window.location.href = result.redirect;
                        });
                    } else {
                        // Login failed
                        throw new Error(result.message || 'Authentication failed');
                    }
                    
                } catch (error) {
                    Swal.fire({
                        title: 'AUTHENTICATION FAILED',
                        text: error.message,
                        icon: 'error',
                        background: '#0a0a0a',
                        color: '#fff',
                        confirmButtonText: 'RETRY',
                        confirmButtonColor: '#ff003c'
                    });
                } finally {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            });
            
            // Handle register form submission
            registerForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const submitBtn = registerForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'PROCESSING...';
                submitBtn.disabled = true;
                
                try {
                    const formData = new FormData(registerForm);
                    
                    const response = await fetch("{{ route('register') }}", {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.status === 'already_exists') {
                        // Imprint already exists
                        Swal.fire({
                            title: 'IMPRINT ALREADY EXISTS',
                            html: '<div style="font-family: monospace; color: #ffcc00;">' +
                                  '> IDENTITY ALREADY REGISTERED<br>' +
                                  '> REAL NAME: ' + result.data.real_name + '<br>' +
                                  '> NICKNAME: ' + result.data.cyber_nickname + '<br>' +
                                  '> REGISTERED: ' + result.data.created_at + '</div>',
                            icon: 'warning',
                            background: '#0a0a0a',
                            color: '#fff',
                            confirmButtonText: 'ACKNOWLEDGE',
                            confirmButtonColor: '#00b3ff',
                            customClass: {
                                popup: 'cyber-popup',
                                title: 'cyber-title'
                            }
                        }).then(() => {
                            // Switch back to login form
                            registerForm.style.display = 'none';
                            loginForm.style.display = 'block';
                            terminalStatus.innerHTML = '> SYSTEM READY FOR AUTHENTICATION<br>> ENTER CREDENTIALS...';
                        });
                    } else if (response.ok && result.status === 'success') {
                        // Registration successful
                        Swal.fire({
                            title: 'NEURAL IMPRINT REGISTERED',
                            html: '<div style="font-family: monospace; color: #00ff41;">' +
                                  '> IMPRINT SUCCESSFULLY CAPTURED<br>' +
                                  '> REAL NAME: ' + result.data.real_name + '<br>' +
                                  '> NICKNAME: ' + result.data.cyber_nickname + '<br>' +
                                  '> ACCESS CODE: ' + result.data.access_code + '<br>' +
                                  '> STATUS: ACTIVE</div>',
                            icon: 'success',
                            background: '#0a0a0a',
                            color: '#fff',
                            confirmButtonText: 'PROCEED',
                            confirmButtonColor: '#00ff41',
                            customClass: {
                                popup: 'cyber-popup',
                                title: 'cyber-title'
                            }
                        }).then(() => {
                            // Redirect to team assign page
                            window.location.href = result.redirect;
                        });
                    } else {
                        throw new Error(result.message || 'Registration failed');
                    }
                    
                } catch (error) {
                    Swal.fire({
                        title: 'REGISTRATION FAILED',
                        text: error.message,
                        icon: 'error',
                        background: '#0a0a0a',
                        color: '#fff',
                        confirmButtonText: 'RETRY',
                        confirmButtonColor: '#ff003c'
                    });
                } finally {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            });
        });
    </script>
    
    <style>
        .auth-form {
            transition: all 0.3s ease;
        }
        .cyber-popup {
            border: 1px solid #00ff41;
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.3);
        }
        .cyber-title {
            font-family: 'Courier New', monospace;
            color: #00ff41;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
    </style>
</body>
</html>