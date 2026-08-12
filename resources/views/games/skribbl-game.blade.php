<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CYBERPUNK SKRIBBL - NEURAL DRAW</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Courier New', monospace;
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
            min-height: 100vh;
            color: #fff;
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

        /* Setup Modal */
        #playerSetup {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .setup-modal {
            background: linear-gradient(135deg, #0a0a14, #1a1a2e);
            border-radius: 10px;
            padding: 40px;
            width: 90%;
            max-width: 500px;
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.3);
            position: relative;
        }

        .setup-modal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg,
                #ff00ff, #00ffff, #ff00ff);
            animation: scan 3s linear infinite;
        }

        @keyframes scan {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .modal-title {
            color: #00ffff;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 0 0 10px #00ffff;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-label {
            display: block;
            color: #ff00ff;
            margin-bottom: 10px;
            font-size: 1rem;
            letter-spacing: 2px;
        }

        .cyber-input {
            width: 100%;
            padding: 15px;
            background: rgba(20, 20, 40, 0.8);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 5px;
            color: #00ffff;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
        }

        .cyber-input:focus {
            outline: none;
            border-color: #ff00ff;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }

        .cyber-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
        }

        .cyber-btn::before {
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

        .cyber-btn:hover::before {
            left: 100%;
        }

        .cyber-btn.primary {
            background: linear-gradient(45deg, #00ffff, #009999);
            color: #0a0a14;
            border: 1px solid #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .cyber-btn.primary:hover {
            background: linear-gradient(45deg, #00ffff, #00cccc);
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.7);
        }

        .cyber-btn.secondary {
            background: linear-gradient(45deg, #ff00ff, #990099);
            color: white;
            border: 1px solid #ff00ff;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }

        .cyber-btn.secondary:hover {
            background: linear-gradient(45deg, #ff00ff, #cc00cc);
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(255, 0, 255, 0.7);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        /* Game Container */
        #gameContainer {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            display: none;
        }

        .game-header {
            background: rgba(10, 10, 20, 0.95);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            color: #00ffff;
            font-size: 2.5rem;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-shadow: 0 0 15px #00ffff;
        }

        .header-info {
            text-align: right;
        }

        .info-text {
            color: #ff00ff;
            font-size: 1.1rem;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        /* Word Reveal Overlay - New design */
        #wordReveal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            flex-direction: column;
        }

        .countdown-display {
            font-size: 10rem;
            font-weight: bold;
            color: #00ffff;
            text-shadow: 0 0 30px #00ffff;
            margin-bottom: 50px;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
        }

        .word-display {
            font-size: 5rem;
            font-weight: bold;
            color: #ff00ff;
            text-shadow: 0 0 20px #ff00ff;
            letter-spacing: 10px;
            font-family: 'Courier New', monospace;
            text-align: center;
            padding: 40px;
            background: rgba(20, 20, 40, 0.9);
            border-radius: 10px;
            border: 2px solid #ff00ff;
            box-shadow: 0 0 40px rgba(255, 0, 255, 0.5);
        }

        /* Game Grid */
        .game-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        /* Drawing Area */
        .drawing-area {
            background: rgba(10, 10, 20, 0.95);
            border-radius: 10px;
            padding: 25px;
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }

        #drawingCanvas {
            width: 100%;
            height: 500px;
            background: rgba(20, 20, 40, 0.8);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 8px;
            cursor: crosshair;
            display: block;
        }

        .tools-container {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .tool-btn {
            padding: 12px 25px;
            background: rgba(20, 20, 40, 0.8);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 5px;
            color: #00ffff;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 1px;
        }

        .tool-btn:hover {
            border-color: #ff00ff;
            color: #ff00ff;
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }

        .tool-btn.active {
            background: linear-gradient(45deg, #00ffff, #009999);
            color: #0a0a14;
            border-color: #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .tool-control {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            background: rgba(20, 20, 40, 0.8);
            border-radius: 5px;
            border: 1px solid rgba(0, 255, 255, 0.3);
        }

        .control-label {
            color: #ff00ff;
            font-weight: bold;
            white-space: nowrap;
        }

        .cyber-slider {
            -webkit-appearance: none;
            width: 100px;
            height: 8px;
            background: rgba(0, 255, 255, 0.2);
            border-radius: 4px;
            outline: none;
        }

        .cyber-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            background: #ff00ff;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 10px #ff00ff;
        }

        .color-picker {
            width: 40px;
            height: 40px;
            border: 2px solid #00ffff;
            border-radius: 50%;
            cursor: pointer;
            padding: 0;
            background: transparent;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .sidebar-section {
            background: rgba(10, 10, 20, 0.95);
            border-radius: 10px;
            padding: 25px;
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }

        .section-title {
            color: #00ffff;
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 0 10px #00ffff;
        }

        /* Player Guesses */
        .guesses-list {
            max-height: 200px;
            overflow-y: auto;
        }

        .guess-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            background: rgba(20, 20, 40, 0.8);
            border-radius: 5px;
            border: 1px solid rgba(0, 255, 255, 0.2);
        }

        .player-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .player-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff00ff, #00ffff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #0a0a14;
        }

        .player-name {
            color: #00ffff;
            font-weight: bold;
        }

        .player-drawer {
            color: #ff00ff;
            font-weight: bold;
            text-shadow: 0 0 10px #ff00ff;
        }

        .cyber-checkbox {
            width: 24px;
            height: 24px;
            cursor: pointer;
            background: rgba(20, 20, 40, 0.8);
            border: 2px solid #00ffff;
            border-radius: 4px;
            appearance: none;
            position: relative;
        }

        .cyber-checkbox:checked {
            background: #00ffff;
        }

        .cyber-checkbox:checked::after {
            content: '✓';
            position: absolute;
            color: #0a0a14;
            font-size: 16px;
            font-weight: bold;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Scoreboard */
        .score-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            background: rgba(20, 20, 40, 0.8);
            border-radius: 5px;
            border: 1px solid rgba(0, 255, 255, 0.2);
        }

        .score-rank {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff00ff, #00ffff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #0a0a14;
        }

        .score-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff00ff;
            text-shadow: 0 0 10px #ff00ff;
        }

        /* Timer */
        .timer-display {
            font-size: 5rem;
            font-weight: bold;
            color: #00ffff;
            text-align: center;
            text-shadow: 0 0 20px #00ffff;
            margin: 20px 0;
        }

        .timer-status {
            color: #ff00ff;
            text-align: center;
            font-size: 1.2rem;
            letter-spacing: 2px;
        }

        /* Word Hint */
        .word-hint-box {
            padding: 30px;
            background: rgba(20, 20, 40, 0.8);
            border-radius: 8px;
            border: 2px solid #ff00ff;
            text-align: center;
        }

        .word-hint {
            font-size: 2.5rem;
            font-weight: bold;
            letter-spacing: 15px;
            color: #00ffff;
            font-family: 'Courier New', monospace;
            margin-bottom: 15px;
        }

        /* Controls */
        .controls-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .control-btn {
            padding: 18px;
            border: none;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .control-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .control-btn.next {
            background: linear-gradient(45deg, #00ffff, #009999);
            color: #0a0a14;
            border: 1px solid #00ffff;
        }

        .control-btn.restart {
            background: linear-gradient(45deg, #ffff00, #ff9900);
            color: #0a0a14;
            border: 1px solid #ffff00;
        }

        .control-btn.end {
            background: linear-gradient(45deg, #ff0000, #990000);
            color: white;
            border: 1px solid #ff0000;
        }

        .control-btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 0 25px currentColor;
        }

        /* Message animations */
        .message {
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="scanline"></div>

    <!-- Player Setup Modal -->
    <div id="playerSetup">
        <div class="setup-modal">
            <h2 class="modal-title">🖥️ NEURAL DRAW SETUP</h2>

            <div class="input-group">
                <label class="input-label">HACKERS IN SESSION (2-5):</label>
                <input type="number" id="playerCount" min="2" max="5" value="2" class="cyber-input">
            </div>

            <div class="input-group">
                <label class="input-label">DATA CATEGORY:</label>
                <select id="categorySelect" class="cyber-input">
                    <option value="animals">ROBOTIC FAUNA</option>
                    <option value="food">SYNTHETIC SUSTENANCE</option>
                    <option value="objects">CYBER ARTIFACTS</option>
                    <option value="movies">HOLO-FILMS</option>
                    <option value="random">RANDOM DATASTREAM</option>
                </select>
            </div>

            <div class="button-group">
                <button onclick="startLocalGame()" class="cyber-btn primary">
                    ⚡ INITIATE NEURAL LINK
                </button>
                <button onclick="window.location.href='{{ route('game.center') }}'" class="cyber-btn secondary">
                    ← TERMINAL ACCESS
                </button>
            </div>
        </div>
    </div>

    <!-- Main Game Container -->
    <div id="gameContainer">
        <!-- Header -->
        <div class="game-header">
            <div>
                <h1 class="header-title">🧠 CYBERPUNK SKRIBBL</h1>
                <p class="info-text" id="currentRoundInfo">NEURAL ROUND 01 of 03</p>
            </div>
            <div class="header-info">
                <p class="info-text">CATEGORY: <span id="currentCategory" class="info-text">ROBOTIC FAUNA</span></p>
                <p class="info-text">CURRENT ARTIST: <span id="currentDrawerName" class="info-text">HACKER 01</span></p>
                <button class="cyber-btn end" onclick="endGame()">
                    🏁 SYSTEM SHUTDOWN
                </button>
            </div>
        </div>

        <!-- Word Reveal Overlay - NEW DESIGN -->
        <div id="wordReveal">
            <div class="countdown-display" id="countdown">5</div>
            <div class="word-display" id="wordToDraw" style="display: none;">??????</div>
        </div>

        <!-- Main Game Area -->
        <div class="game-grid">
            <!-- Left Column: Drawing Area -->
            <div class="drawing-area">
                <!-- Canvas -->
                <canvas id="drawingCanvas" width="800" height="500"></canvas>

                <!-- Tools -->
                <div class="tools-container">
                    <button class="tool-btn active" onclick="setTool('brush')">🖌️ NEURAL BRUSH</button>
                    <button class="tool-btn" onclick="setTool('eraser')">🧹 DATA ERASER</button>
                    <button class="tool-btn" onclick="clearCanvas()">🗑️ MEMORY WIPE</button>

                    <div class="tool-control">
                        <span class="control-label">BRUSH SIZE:</span>
                        <input type="range" id="brushSize" min="1" max="30" value="5" class="cyber-slider" onchange="updateBrushSize(this.value)">
                        <span id="brushSizeValue" class="control-label">05</span>
                    </div>

                    <div class="tool-control">
                        <span class="control-label">NEON COLOR:</span>
                        <input type="color" id="brushColor" value="#00ffff" class="color-picker" onchange="updateBrushColor(this.value)">
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="sidebar">
                <!-- Player Guesses -->
                <div class="sidebar-section">
                    <h3 class="section-title">✅ HACKER GUESSES</h3>
                    <div id="playerGuesses" class="guesses-list">
                        <!-- Player guess items will be added here -->
                    </div>
                </div>

                <!-- Scoreboard -->
                <div class="sidebar-section">
                    <h3 class="section-title">🏆 NEURAL SCORES</h3>
                    <div id="scoreboard" class="guesses-list">
                        <!-- Scores will be added here -->
                    </div>
                </div>

                <!-- Timer -->
                <div class="sidebar-section">
                    <h3 class="section-title">⏱️ SYSTEM TIMER</h3>
                    <div class="timer-display" id="timer">60</div>
                    <p class="timer-status" id="timerStatus">NEURAL DRAWING ACTIVE</p>
                </div>

                <!-- Word Hint -->
                <div class="sidebar-section">
                    <h3 class="section-title">🔤 DATASTREAM</h3>
                    <div class="word-hint-box">
                        <div id="wordHint" class="word-hint">
                            _ _ _ _ _ _
                        </div>
                        <p class="timer-status">DECODE THE SIGNAL</p>
                    </div>
                </div>

                <!-- Controls -->
                <div class="sidebar-section">
                    <h3 class="section-title">🎮 CONTROL PANEL</h3>
                    <div class="controls-container">
                        <button id="nextTurnBtn" onclick="nextTurn()" disabled class="control-btn next">
                            ⏭️ NEXT HACKER
                        </button>
                        <button onclick="restartRound()" class="control-btn restart">
                            🔄 REBOOT ROUND
                        </button>
                        <button onclick="endGame()" class="control-btn end">
                            🏁 SYSTEM SHUTDOWN
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Game state - NO LOGIC CHANGES
        let gameState = {
            players: [],
            currentPlayerIndex: 0,
            scores: {},
            currentWord: '',
            round: 1,
            totalRounds: 3,
            timer: 60,
            timerInterval: null,
            isDrawing: false,
            gameActive: false,
            category: 'animals',
            words: {
                animals: ['ROBOT', 'DRONE', 'CYBER-CAT', 'MECH-DOG', 'ROBO-BIRD', 'ELECTRO-FISH', 'NANO-BUG', 'HOLO-BUTTERFLY'],
                food: ['ENERGY BAR', 'PIZZA', 'BURGER', 'SUSHI', 'ICE CREAM', 'DONUT', 'TACO', 'SODA'],
                objects: ['PHONE', 'LAPTOP', 'DRONE', 'GLASSES', 'WATCH', 'CAR', 'BIKE', 'CUBE'],
                movies: ['ROBOT', 'SPACESHIP', 'ALIEN', 'SUPERHERO', 'MONSTER', 'GHOST', 'PIRATE', 'WIZARD'],
                random: ['STAR', 'HEART', 'HOUSE', 'TREE', 'SUN', 'MOON', 'CLOUD', 'FLOWER']
            }
        };

        // Drawing variables
        let canvas, ctx;
        let drawing = false;
        let currentTool = 'brush';
        let brushSize = 5;
        let brushColor = '#00ffff';

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            canvas = document.getElementById('drawingCanvas');
            ctx = canvas.getContext('2d');
            setupCanvas();
            setTool('brush');
        });

        // Start local game - NO LOGIC CHANGES
        function startLocalGame() {
            const playerCount = parseInt(document.getElementById('playerCount').value);
            const category = document.getElementById('categorySelect').value;

            if (playerCount < 2 || playerCount > 5) {
                alert('[SYSTEM] ERROR: REQUIRES 2-5 HACKERS');
                return;
            }

            document.getElementById('playerSetup').style.display = 'none';
            document.getElementById('gameContainer').style.display = 'block';

            gameState.category = category;
            gameState.players = [];
            gameState.scores = {};

            for (let i = 1; i <= playerCount; i++) {
                const player = {
                    name: `HACKER ${i.toString().padStart(2, '0')}`,
                    hasGuessed: false,
                    isDrawing: i === 1
                };
                gameState.players.push(player);
                gameState.scores[player.name] = 0;
            }

            updatePlayerGuesses();
            updateScoreboard();

            const categoryNames = {
                animals: 'ROBOTIC FAUNA',
                food: 'SYNTHETIC SUSTENANCE',
                objects: 'CYBER ARTIFACTS',
                movies: 'HOLO-FILMS',
                random: 'RANDOM DATASTREAM'
            };

            document.getElementById('currentCategory').textContent = categoryNames[category];
            document.getElementById('currentDrawerName').textContent = 'HACKER 01';
            document.getElementById('currentRoundInfo').textContent = `NEURAL ROUND ${gameState.round.toString().padStart(2, '0')} of ${gameState.totalRounds.toString().padStart(2, '0')}`;

            startNewRound();
        }

        // Start a new round - NO LOGIC CHANGES
        function startNewRound() {
            gameState.gameActive = true;
            gameState.isDrawing = true;

            gameState.players.forEach(player => {
                player.hasGuessed = false;
            });

            const words = gameState.words[gameState.category];
            gameState.currentWord = words[Math.floor(Math.random() * words.length)];

            clearCanvas();
            updatePlayerGuesses();
            updateWordHint();

            // CHANGED: Show countdown first, then word
            showCountdownThenWord();
        }

        // CHANGED: Show countdown first, then word (like codename game)
        function showCountdownThenWord() {
            const overlay = document.getElementById('wordReveal');
            const countdownElement = document.getElementById('countdown');
            const wordElement = document.getElementById('wordToDraw');

            overlay.style.display = 'flex';
            countdownElement.style.display = 'block';
            wordElement.style.display = 'none';
            countdownElement.textContent = '3';

            let count = 3;
            const countdownInterval = setInterval(() => {
                count--;
                countdownElement.textContent = count;

                if (count <= 0) {
                    clearInterval(countdownInterval);
                    // Show word after countdown
                    countdownElement.style.display = 'none';
                    wordElement.style.display = 'block';
                    wordElement.textContent = gameState.currentWord;

                    // Hide overlay and start timer after 3 seconds of showing word
                    setTimeout(() => {
                        overlay.style.display = 'none';
                        startTimer();
                    }, 3000);
                }
            }, 1000);
        }

        // Start the timer - NO LOGIC CHANGES
        function startTimer() {
            gameState.timer = 60;
            document.getElementById('timer').textContent = gameState.timer.toString().padStart(2, '0');
            document.getElementById('timerStatus').textContent = 'NEURAL DRAWING ACTIVE';

            clearInterval(gameState.timerInterval);

            gameState.timerInterval = setInterval(() => {
                gameState.timer--;
                document.getElementById('timer').textContent = gameState.timer.toString().padStart(2, '0');

                if (gameState.timer <= 0) {
                    clearInterval(gameState.timerInterval);
                    endRound();
                }
            }, 1000);
        }

        // Update word hint - NO LOGIC CHANGES
        function updateWordHint() {
            const hint = gameState.currentWord.split('').map(() => '_').join(' ');
            document.getElementById('wordHint').textContent = hint;
        }

        // Update player guesses - NO LOGIC CHANGES
        function updatePlayerGuesses() {
            const container = document.getElementById('playerGuesses');
            container.innerHTML = '';

            gameState.players.forEach((player, index) => {
                const isCurrentDrawer = index === gameState.currentPlayerIndex;
                const item = document.createElement('div');
                item.className = 'guess-item';
                item.innerHTML = `
                    <div class="player-info">
                        <div class="player-avatar">${index + 1}</div>
                        <span class="${isCurrentDrawer ? 'player-drawer' : 'player-name'}">
                            ${player.name} ${isCurrentDrawer ? '[ARTIST]' : ''}
                        </span>
                    </div>
                    ${!isCurrentDrawer ?
                        `<input type="checkbox" class="cyber-checkbox" ${player.hasGuessed ? 'checked' : ''}
                              onchange="markGuess(${index}, this.checked)">` :
                        '<span class="player-drawer">[ARTIST]</span>'
                    }
                `;
                container.appendChild(item);
            });
        }

        // Mark a player's guess - NO LOGIC CHANGES
        function markGuess(playerIndex, hasGuessed) {
            if (gameState.currentPlayerIndex === playerIndex) return;

            gameState.players[playerIndex].hasGuessed = hasGuessed;

            const allGuessed = gameState.players.every((player, index) =>
                index === gameState.currentPlayerIndex || player.hasGuessed
            );

            if (allGuessed) {
                clearInterval(gameState.timerInterval);
                endRound();
            }
        }

        // Update scoreboard - NO LOGIC CHANGES
        function updateScoreboard() {
            const container = document.getElementById('scoreboard');
            container.innerHTML = '';

            const sortedPlayers = [...gameState.players].sort((a, b) =>
                gameState.scores[b.name] - gameState.scores[a.name]
            );

            sortedPlayers.forEach((player, index) => {
                const item = document.createElement('div');
                item.className = 'score-item';
                item.innerHTML = `
                    <div class="player-info">
                        <div class="score-rank">${index + 1}</div>
                        <span class="player-name">${player.name}</span>
                    </div>
                    <span class="score-value">${gameState.scores[player.name]}</span>
                `;
                container.appendChild(item);
            });
        }

        // End the current round - NO LOGIC CHANGES
        function endRound() {
            gameState.gameActive = false;
            gameState.isDrawing = false;

            const drawer = gameState.players[gameState.currentPlayerIndex];
            let drawerScore = 0;

            gameState.players.forEach((player, index) => {
                if (index !== gameState.currentPlayerIndex && player.hasGuessed) {
                    gameState.scores[player.name] += 10;
                    drawerScore += 5;
                }
            });

            gameState.scores[drawer.name] += drawerScore;

            updateScoreboard();
            document.getElementById('timerStatus').textContent = 'ROUND TERMINATED';
            document.getElementById('nextTurnBtn').disabled = false;
            document.getElementById('wordHint').textContent = gameState.currentWord;
        }

        // Move to next player's turn - NO LOGIC CHANGES
        function nextTurn() {
            document.getElementById('nextTurnBtn').disabled = true;

            gameState.currentPlayerIndex = (gameState.currentPlayerIndex + 1) % gameState.players.length;

            if (gameState.currentPlayerIndex === 0) {
                gameState.round++;
                if (gameState.round > gameState.totalRounds) {
                    endGame();
                    return;
                }
                document.getElementById('currentRoundInfo').textContent = `NEURAL ROUND ${gameState.round.toString().padStart(2, '0')} of ${gameState.totalRounds.toString().padStart(2, '0')}`;
            }

            document.getElementById('currentDrawerName').textContent = gameState.players[gameState.currentPlayerIndex].name;
            startNewRound();
        }

        // Restart current round - NO LOGIC CHANGES
        function restartRound() {
            if (confirm('[SYSTEM] REBOOT CURRENT NEURAL ROUND?')) {
                clearInterval(gameState.timerInterval);
                startNewRound();
            }
        }

        // End the entire game - NO LOGIC CHANGES
        function endGame() {
            if (confirm('[SYSTEM] TERMINATE NEURAL SESSION?')) {
                clearInterval(gameState.timerInterval);
                gameState.gameActive = false;

                let message = '⚡ FINAL NEURAL SCORES ⚡\n\n';
                const sortedScores = Object.entries(gameState.scores)
                    .sort((a, b) => b[1] - a[1]);

                sortedScores.forEach(([player, score], index) => {
                    message += `${index + 1}. ${player}: ${score} NEURAL POINTS\n`;
                });

                alert(message);
                goToTerminal();
            }
        }

        // Go to terminal/home page
        function goToTerminal() {
            window.location.href = '{{ route('game.center') }}';
        }

        // Canvas functions
        function setupCanvas() {
            // Clear canvas with dark background
            ctx.fillStyle = '#0a0a14';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Set up drawing event listeners
            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseout', stopDrawing);

            // Touch events for mobile
            canvas.addEventListener('touchstart', function(e) {
                e.preventDefault();
                startDrawingTouch(e);
            });
            canvas.addEventListener('touchmove', function(e) {
                e.preventDefault();
                drawTouch(e);
            });
            canvas.addEventListener('touchend', stopDrawing);
        }

        function startDrawing(e) {
            if (!gameState.isDrawing) return;
            drawing = true;
            draw(e);
        }

        function startDrawingTouch(e) {
            if (!gameState.isDrawing) return;
            drawing = true;
            const touch = e.touches[0];
            draw({
                clientX: touch.clientX,
                clientY: touch.clientY,
                preventDefault: function() {}
            });
        }

        function draw(e) {
            if (!drawing) return;

            ctx.lineWidth = brushSize;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            if (currentTool === 'brush') {
                ctx.strokeStyle = brushColor;
            } else if (currentTool === 'eraser') {
                ctx.strokeStyle = '#0a0a14'; // Match background
            }

            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            ctx.lineTo(x, y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(x, y);
        }

        function drawTouch(e) {
            if (!drawing) return;
            const touch = e.touches[0];
            draw({
                clientX: touch.clientX,
                clientY: touch.clientY,
                preventDefault: function() {}
            });
        }

        function stopDrawing() {
            drawing = false;
            ctx.beginPath();
        }

        function setTool(tool) {
            currentTool = tool;

            // Update active state for buttons
            document.querySelectorAll('.tool-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Get the button that was clicked
            let clickedButton;
            if (event && event.target) {
                clickedButton = event.target;
                // If a child element was clicked, find the parent button
                while (clickedButton && !clickedButton.classList.contains('tool-btn')) {
                    clickedButton = clickedButton.parentElement;
                }
            }

            if (clickedButton && clickedButton.classList.contains('tool-btn')) {
                clickedButton.classList.add('active');
            }
        }

        function updateBrushSize(size) {
            brushSize = parseInt(size);
            document.getElementById('brushSizeValue').textContent = brushSize.toString().padStart(2, '0');
        }

        function updateBrushColor(color) {
            brushColor = color;
        }

        function clearCanvas() {
            ctx.fillStyle = '#0a0a14';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (!gameState.gameActive) return;

            switch(e.key.toLowerCase()) {
                case 'b':
                    setTool('brush');
                    break;
                case 'e':
                    setTool('eraser');
                    break;
                case 'c':
                    clearCanvas();
                    break;
                case 'n':
                    if (!document.getElementById('nextTurnBtn').disabled) {
                        nextTurn();
                    }
                    break;
                case 'r':
                    restartRound();
                    break;
                case 'escape':
                    endGame();
                    break;
            }
        });

        // Initialize brush size display
        updateBrushSize(5);
    </script>
</body>
</html>