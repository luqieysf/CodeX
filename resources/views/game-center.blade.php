<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CYBERPUNK GAME CENTER - NEURAL HUB</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }

        body {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Glitch background effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                linear-gradient(90deg, transparent 50%, rgba(0, 255, 255, 0.03) 50%),
                linear-gradient(transparent 50%, rgba(255, 0, 255, 0.03) 50%);
            background-size: 3px 3px;
            z-index: -1;
            opacity: 0.3;
        }

        /* Scanline effect */
        .scanline {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg,
                transparent,
                rgba(0, 255, 255, 0.8),
                transparent);
            animation: scanline 3s linear infinite;
            z-index: 999;
            pointer-events: none;
        }

        @keyframes scanline {
            0% { top: 0; }
            100% { top: 100%; }
        }

        .container {
            text-align: center;
            max-width: 1200px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .header {
            margin-bottom: 60px;
            position: relative;
        }

        .header h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            text-shadow: 0 0 20px #00ffff, 0 0 40px #00ffff;
            color: #00ffff;
            letter-spacing: 4px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
        }

        .header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ff00ff, transparent);
        }

        .header p {
            font-size: 1.3rem;
            color: #ff00ff;
            text-shadow: 0 0 10px #ff00ff;
            letter-spacing: 2px;
            margin-top: 20px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .game-card {
            background: linear-gradient(145deg, rgba(10, 10, 20, 0.95), rgba(20, 20, 40, 0.95));
            border-radius: 15px;
            padding: 35px 25px;
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.1),
                        0 0 40px rgba(255, 0, 255, 0.05),
                        inset 0 0 20px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .game-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg,
                transparent,
                rgba(0, 255, 255, 0.1),
                transparent);
            transform: rotate(45deg);
            transition: all 0.5s;
        }

        .game-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0, 255, 255, 0.3),
                        0 0 60px rgba(255, 0, 255, 0.2),
                        inset 0 0 30px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255, 0, 255, 0.5);
        }

        .game-card:hover::before {
            animation: shine 1.5s;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .game-icon {
            font-size: 4rem;
            margin-bottom: 25px;
            filter: drop-shadow(0 0 10px currentColor);
            transition: all 0.3s;
        }

        .game-card:hover .game-icon {
            transform: scale(1.2);
        }

        .game-card h2 {
            color: #00ffff;
            margin-bottom: 20px;
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 10px #00ffff;
        }

        .game-info {
            color: #ff00ff;
            margin-bottom: 25px;
            font-size: 1rem;
            letter-spacing: 1px;
            text-shadow: 0 0 5px #ff00ff;
            background: rgba(20, 20, 40, 0.6);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 1px solid rgba(255, 0, 255, 0.3);
        }

        .play-btn {
            background: linear-gradient(45deg, #00ffff, #009999);
            color: #0a0a14;
            border: 1px solid #00ffff;
            padding: 14px 40px;
            border-radius: 30px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: bold;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .play-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent);
            transition: left 0.5s;
        }

        .play-btn:hover {
            background: linear-gradient(45deg, #00ffff, #00cccc);
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.8),
                        0 0 40px rgba(0, 255, 255, 0.4);
        }

        .play-btn:hover::before {
            left: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5rem;
            }

            .header p {
                font-size: 1.1rem;
            }

            .games-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .game-card {
                padding: 25px 20px;
            }
        }

        /* Glitch text effect for header */
        .glitch {
            position: relative;
            display: inline-block;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            left: 2px;
            text-shadow: -2px 0 #ff00ff;
            animation: glitch-1 2s infinite linear alternate-reverse;
            opacity: 0.8;
        }

        .glitch::after {
            left: -2px;
            text-shadow: -2px 0 #00ffff;
            animation: glitch-2 3s infinite linear alternate-reverse;
            opacity: 0.8;
        }

        @keyframes glitch-1 {
            0%, 40%, 44%, 58%, 61%, 65%, 69%, 73%, 100% {
                transform: skewX(0deg);
            }
            41% { transform: skewX(10deg); }
            42% { transform: skewX(-10deg); }
            59% { transform: skewX(40deg) skewY(10deg); }
            60% { transform: skewX(-40deg) skewY(-10deg); }
            63% { transform: skewX(10deg) skewY(-5deg); }
            70% { transform: skewX(-50deg) skewY(-20deg); }
            71% { transform: skewX(10deg) skewY(-10deg); }
        }

        @keyframes glitch-2 {
            0%, 40%, 44%, 58%, 61%, 65%, 69%, 73%, 100% {
                transform: skewX(0deg);
            }
            41% { transform: skewX(-10deg); }
            42% { transform: skewX(10deg); }
            59% { transform: skewX(-40deg) skewY(-10deg); }
            60% { transform: skewX(40deg) skewY(10deg); }
            63% { transform: skewX(-10deg) skewY(5deg); }
            70% { transform: skewX(50deg) skewY(20deg); }
            71% { transform: skewX(-10deg) skewY(10deg); }
        }
    </style>
</head>
<body>
    <div class="scanline"></div>

    <div class="container">
        <div class="header">
            <h1 class="glitch" data-text="⚡ CYBER GAME ⚡">⚡ CYBER GAME ⚡</h1>
            <p>LOCAL MULTIPLAYER GAMES - NEURAL LINK ACTIVATED</p>
        </div>

        <div class="games-grid">
            <!-- Memory Game -->
            <div class="game-card">
                <div class="game-icon">🧠</div>
                <h2>MEMORY MATRIX</h2>
                <div class="game-info">🎯 2 NEURAL AGENTS</div>
                <a href="{{ route('games.memory') }}" class="play-btn" target="_blank">ACTIVATE LINK</a>
            </div>

            <!-- Skribbl -->
            <div class="game-card">
                <div class="game-icon">🎨</div>
                <h2>NEURAL DRAW</h2>
                <div class="game-info">🎯 2-5 HACKERS</div>
                <a href="{{ route('games.skribbl') }}" class="play-btn" target="_blank">ACTIVATE LINK</a>
            </div>

            <!-- Codenames -->
            <div class="game-card">
                <div class="game-icon">🕵️</div>
                <h2>CODE BREAKER</h2>
                <div class="game-info">🎯 4 OPERATIVES</div>
                <a href="{{ route('games.codenames') }}" class="play-btn" target="_blank">ACTIVATE LINK</a>
            </div>
        </div>
    </div>


    <script>
        // Add cyberpunk sound effect on hover
        document.querySelectorAll('.play-btn').forEach(button => {
            button.addEventListener('mouseenter', function() {
                // Create a subtle visual effect
                const ripple = document.createElement('div');
                ripple.style.cssText = `
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    width: 0;
                    height: 0;
                    border-radius: 50%;
                    background: rgba(0, 255, 255, 0.3);
                    transform: translate(-50%, -50%);
                    animation: ripple 0.6s ease-out;
                `;

                const style = document.createElement('style');
                style.textContent = `
                    @keyframes ripple {
                        to {
                            width: 200px;
                            height: 200px;
                            opacity: 0;
                        }
                    }
                `;

                document.head.appendChild(style);
                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                    style.remove();
                }, 600);
            });
        });

        // Add scanline effect variation
        setInterval(() => {
            const scanline = document.querySelector('.scanline');
            scanline.style.animation = 'none';
            setTimeout(() => {
                scanline.style.animation = 'scanline ' + (2 + Math.random()) + 's linear infinite';
            }, 10);
        }, 5000);
    </script>
</body>
</html>