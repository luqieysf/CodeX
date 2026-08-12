<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CODENAMES | CYBERPUNK</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', 'Segoe UI', monospace;
        }

        body {
            background: linear-gradient(135deg, #0a0a0f 0%, #1a1a2e 100%);
            min-height: 100vh;
            padding: 10px;
            color: #00ffea;
            overflow-x: hidden;
            text-shadow: 0 0 10px rgba(0, 255, 234, 0.3);
        }

        .game-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid rgba(0, 255, 234, 0.3);
            border-radius: 8px;
            background: rgba(10, 15, 30, 0.7);
            box-shadow:
                0 0 20px rgba(0, 255, 234, 0.2),
                inset 0 0 20px rgba(0, 255, 234, 0.1);
        }

        /* Header */
        .header {
            text-align: center;
            padding: 12px;
            border-bottom: 1px solid rgba(0, 255, 234, 0.3);
            background: rgba(0, 0, 0, 0.4);
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 4px;
            letter-spacing: 2px;
            background: linear-gradient(90deg, #ff0080, #00ffea);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-transform: uppercase;
        }

        /* Game Area - Single column for mobile */
        .game-area {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding: 15px;
        }

        /* Game Board - 4x4 Grid */
        .game-board {
            background: rgba(0, 5, 15, 0.6);
            border-radius: 6px;
            padding: 12px;
            border: 1px solid rgba(0, 255, 234, 0.2);
        }

        .word-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }

        .word-card {
            aspect-ratio: 1;
            background: rgba(0, 20, 40, 0.7);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            cursor: pointer;
            padding: 8px;
            transition: all 0.2s;
            user-select: none;
            position: relative;
            overflow: hidden;
            color: #ffffff;
            border: 1px solid rgba(0, 255, 234, 0.1);
            text-transform: uppercase;
        }

        .word-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(0, 255, 234, 0.4);
            border-color: #00ffea;
        }

        .word-card.revealed {
            cursor: default;
            transform: none !important;
            border-width: 2px;
        }

        .word-card.red.revealed {
            background: linear-gradient(135deg, #ff0055, #cc0044);
            border-color: #ff4488;
            box-shadow: 0 0 10px rgba(255, 0, 85, 0.5);
        }

        .word-card.blue.revealed {
            background: linear-gradient(135deg, #0088ff, #0066cc);
            border-color: #00aaff;
            box-shadow: 0 0 10px rgba(0, 136, 255, 0.5);
        }

        .word-card.neutral.revealed {
            background: linear-gradient(135deg, #666699, #555577);
            border-color: #8888aa;
            box-shadow: 0 0 10px rgba(102, 102, 153, 0.3);
        }

        .word-card.assassin.revealed {
            background: linear-gradient(135deg, #000000, #222222);
            border-color: #ff0000;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.6);
        }

        /* Color indicators */
        .word-card.red:not(.revealed)::after,
        .word-card.blue:not(.revealed)::after,
        .word-card.neutral:not(.revealed)::after,
        .word-card.assassin:not(.revealed)::after {
            content: '';
            position: absolute;
            top: 4px;
            right: 4px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .word-card.red:not(.revealed)::after { background: #ff0055; }
        .word-card.blue:not(.revealed)::after { background: #0088ff; }
        .word-card.neutral:not(.revealed)::after { background: #666699; }
        .word-card.assassin:not(.revealed)::after { background: #ff0000; }

        /* Info Panel */
        .info-panel {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .team-info, .turn-info {
            background: rgba(0, 10, 25, 0.7);
            border-radius: 6px;
            padding: 12px;
            border: 1px solid rgba(0, 255, 234, 0.2);
        }

        .team-section {
            margin-bottom: 10px;
        }

        .team-section h3 {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
            font-size: 0.9rem;
            color: #00ffea;
        }

        .team-words {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .word-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            border: 1px solid;
        }

        .word-dot.red {
            background: rgba(255, 0, 85, 0.2);
            border-color: #ff0055;
            color: #ff4488;
        }
        .word-dot.blue {
            background: rgba(0, 136, 255, 0.2);
            border-color: #0088ff;
            color: #00aaff;
        }
        .word-dot.found {
            opacity: 0.4;
            transform: scale(0.9);
        }

        .current-turn {
            text-align: center;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 1rem;
            font-weight: bold;
            border: 1px solid;
            background: rgba(0, 0, 0, 0.4);
        }

        .current-turn.red {
            border-color: #ff0055;
            color: #ff4488;
        }
        .current-turn.blue {
            border-color: #0088ff;
            color: #00aaff;
        }

        /* Timer & Controls */
        .timer-controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 10px;
        }

        .timer, .controls {
            background: rgba(0, 10, 25, 0.7);
            border-radius: 6px;
            padding: 12px;
            border: 1px solid rgba(0, 255, 234, 0.2);
        }

        .timer-display {
            font-size: 2rem;
            font-weight: bold;
            font-family: 'Courier New', monospace;
            margin-bottom: 8px;
            color: #00ffea;
            text-align: center;
        }

        /* Controls */
        .controls {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn {
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0088ff, #0066cc);
            color: white;
            border: 1px solid #00aaff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(0, 136, 255, 0.5);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff0055, #cc0044);
            color: white;
            border: 1px solid #ff4488;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(255, 0, 85, 0.5);
        }

        .btn-secondary {
            background: rgba(0, 20, 40, 0.8);
            color: #00ffea;
            border: 1px solid rgba(0, 255, 234, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(0, 40, 80, 0.9);
            transform: translateY(-2px);
        }

        /* Instructions */
        .instructions {
            margin-top: 15px;
            padding: 12px;
            background: rgba(0, 10, 25, 0.7);
            border-radius: 6px;
            font-size: 0.8rem;
            line-height: 1.3;
            border: 1px solid rgba(0, 255, 234, 0.2);
        }

        /* Clue Card Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: rgba(10, 15, 30, 0.95);
            border-radius: 8px;
            padding: 20px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            border: 1px solid rgba(0, 255, 234, 0.3);
        }

        .countdown {
            font-size: 3rem;
            font-weight: bold;
            color: #ff0080;
            margin-bottom: 15px;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        #clueCardGrid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin-bottom: 15px;
        }

        #clueCardGrid .word-card {
            font-size: 12px;
            padding: 6px;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <!-- Header -->
        <div class="header">
            <h1>CODENAMES</h1>
            <p style="font-size: 0.8rem; color: #8a8aff;">CYBERPUNK 4×4 EDITION</p>
        </div>

        <!-- Game Area -->
        <div class="game-area">
            <!-- Main Game Board -->
            <div class="game-board">
                <div class="word-grid" id="wordGrid">
                    <!-- Word cards will be generated here -->
                </div>

                <!-- Info Panel -->
                <div class="info-panel">
                    <!-- Red Team -->
                    <div class="team-info">
                        <div class="team-section">
                            <h3>🔴 RED (5)</h3>
                            <div class="team-words" id="redWords"></div>
                        </div>
                        <div class="team-section">
                            <h3>🔵 BLUE (4)</h3>
                            <div class="team-words" id="blueWords"></div>
                        </div>
                    </div>

                    <!-- Turn Info -->
                    <div class="turn-info">
                        <div class="current-turn red" id="currentTurn">
                            🔴 RED'S TURN
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div>
                                <div style="font-size: 1.5rem; color: #ff4488;" id="redFound">0</div>
                                <div style="font-size: 0.7rem;">RED FOUND</div>
                            </div>
                            <div>
                                <div style="font-size: 1.5rem; color: #00aaff;" id="blueFound">0</div>
                                <div style="font-size: 0.7rem;">BLUE FOUND</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timer & Controls -->
                <div class="timer-controls">

                <!-- Timer -->
                <div class="timer">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <div style="font-size: 0.8rem;">TIMER: <span id="timerStatus">OFF</span></div>
                        <label style="font-size: 0.8rem; display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" id="timerToggle" onchange="toggleTimer()">
                            Enable Timer
                        </label>
                    </div>
                    <div class="timer-display" id="timer">01:00</div>
                    <button class="btn btn-secondary" onclick="startTimer()" style="margin-top: 10px; width: 100%;" id="startTimerBtn">
                        ⏱️ START TIMER (1 MIN)
                    </button>
                </div>

                    <!-- Controls -->
                    <div class="controls">
                        <button class="btn btn-primary" onclick="startGame()">
                            🎮 START GAME
                        </button>
                        <button class="btn btn-secondary" onclick="showClueCard()" id="showClueBtn">
                            👁️ SHOW CLUE CARD
                        </button>
                        <button class="btn btn-danger" onclick="endGame()">
                            🏁 END GAME
                        </button>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="instructions">
                <p><strong>🎮 HOW TO PLAY:</strong> Click "Start Game". Spymasters see colored dots. Click cards to reveal. Red team (5 words) starts. Blue team (4 words). Avoid the assassin!</p>
            </div>
        </div>
    </div>

    <!-- Clue Card Modal -->
    <div class="modal-overlay" id="clueCardModal">
        <div class="modal-content">
            <!-- Countdown Screen -->
            <div id="countdownScreen">
                <div class="countdown" id="countdown">3</div>
                <h2 style="color: #00ffea; margin-bottom: 10px;">SHOWING CLUE CARD...</h2>
            </div>

            <!-- Clue Card Screen -->
            <div id="clueCardScreen" style="display: none;">
                <h2 style="margin-bottom: 15px; color: #00ffea;">🕵️ CLUE CARD</h2>
                <div class="word-grid" id="clueCardGrid"></div>
                <div style="margin-top: 15px; font-size: 0.8rem; color: #8a8aff;">
                    <div>🔴 Red (5) | 🔵 Blue (4) | ⚪ Neutral (6) | 💀 Assassin (1)</div>
                </div>
                <button class="btn btn-primary" onclick="closeClueCard()" style="margin-top: 15px; width: 100%;">
                    ✅ GOT IT
                </button>
            </div>
        </div>
    </div>

    <script>
        // Game Configuration - 4x4 Version
        const gameConfig = {
            redWords: 5,     // Reduced for 4x4 grid
            blueWords: 4,    // Reduced for 4x4 grid
            neutralWords: 6, // 6 neutral cards
            assassinWords: 1, // 1 assassin
            totalWords: 16,  // 4x4 = 16 cards
            currentTeam: 'red',
            turnTimer: 30,
            words: [
                "CYBER", "NEON", "GRID", "HACK",
                "CODE", "DATA", "VIRUS", "ROBOT",
                "LASER", "DRONE", "CHIP", "WIRE",
                "CORE", "FUEL", "NODE", "LINK"
            ]
        };

        // Game State
        let gameState = {
            board: [],
            revealed: [],
            redFound: 0,
            blueFound: 0,
            gameStarted: false,
            winner: null,
            timer: null,
            timeLeft: 30
        };

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log("Game loading...");
            createBoard();
            updateWordDots();
        });

        // Create the 4x4 game board
        function createBoard() {
            console.log("Creating 4x4 board...");
            const grid = document.getElementById('wordGrid');
            grid.innerHTML = '';

            // Create word assignments for 4x4 grid
            let assignments = [];

            // Add red words (5)
            for (let i = 0; i < gameConfig.redWords; i++) {
                assignments.push('red');
            }

            // Add blue words (4)
            for (let i = 0; i < gameConfig.blueWords; i++) {
                assignments.push('blue');
            }

            // Add neutral words (6)
            for (let i = 0; i < gameConfig.neutralWords; i++) {
                assignments.push('neutral');
            }

            // Add assassin word (1)
            assignments.push('assassin');

            // Shuffle assignments
            assignments = shuffleArray(assignments);

            // Shuffle words
            const shuffledWords = shuffleArray([...gameConfig.words]);

            // Create word cards
            gameState.board = [];

            for (let i = 0; i < gameConfig.totalWords; i++) {
                const word = shuffledWords[i];
                const type = assignments[i];

                gameState.board.push({
                    word: word,
                    type: type,
                    revealed: false,
                    index: i
                });

                const card = document.createElement('div');
                card.className = 'word-card';
                card.dataset.index = i;
                card.dataset.type = type;
                card.textContent = word;

                // Add click event listener
                card.addEventListener('click', function() {
                    console.log(`Card ${i} clicked`);
                    selectWord(i);
                });

                grid.appendChild(card);
            }

            console.log(`Created ${gameState.board.length} cards`);
        }

        // Select a word
        function selectWord(index) {
            console.log(`Processing click on card ${index}`);

            if (!gameState.gameStarted) {
                alert("Please click 'Start Game' first!");
                return;
            }

            if (gameState.winner) {
                alert("Game already finished!");
                return;
            }

            const card = gameState.board[index];
            if (card.revealed) {
                alert("Card already revealed!");
                return;
            }

            // Reveal the card
            card.revealed = true;
            gameState.revealed.push(index);

            // Update card appearance
            const cardElement = document.querySelector(`[data-index="${index}"]`);
            cardElement.classList.add('revealed', card.type);
            cardElement.textContent = card.word;

            // Check result
            switch(card.type) {
                case 'red':
                    gameState.redFound++;
                    updateScoreDisplay();
                    updateWordDots();

                    if (gameState.redFound === gameConfig.redWords) {
                        endGame('red');
                    } else {
                        alert("✅ Red word found! Continue guessing.");
                    }
                    break;

                case 'blue':
                    gameState.blueFound++;
                    updateScoreDisplay();
                    updateWordDots();

                    if (gameState.blueFound === gameConfig.blueWords) {
                        endGame('blue');
                    } else {
                        // If blue team clicks their own word during red's turn, switch
                        if (gameConfig.currentTeam === 'red') {
                            alert("❌ That's a blue word! Switching to blue team.");
                            switchTurn();
                        } else {
                            alert("✅ Blue word found! Continue guessing.");
                        }
                    }
                    break;

                case 'neutral':
                    alert("⚪ Neutral word! Switching turns...");
                    switchTurn();
                    break;

                case 'assassin':
                    const winningTeam = gameConfig.currentTeam === 'red' ? 'blue' : 'red';
                    alert(`💀 ASSASSIN! Game over!\n\n${winningTeam.toUpperCase()} WINS!`);
                    endGame(winningTeam);
                    break;
            }
        }

        // Start game
        function startGame() {
            console.log("Starting game...");

            if (!confirm("Start a new game?")) return;

            // Reset game state
            gameState = {
                board: [],
                revealed: [],
                redFound: 0,
                blueFound: 0,
                gameStarted: true,
                winner: null,
                timer: null,
                timeLeft: gameConfig.turnTimer
            };

            // Red team starts
            gameConfig.currentTeam = 'red';

            // Create new board
            createBoard();

            // Update displays
            updateTurnDisplay();
            updateScoreDisplay();
            updateWordDots();

            // Start timer
            startTimer();

            alert("Game started! 🔴 Red team goes first (5 words to find)");
        }

        // Switch turns
        function switchTurn() {
            gameConfig.currentTeam = gameConfig.currentTeam === 'red' ? 'blue' : 'red';
            updateTurnDisplay();

            // Reset timer
            clearInterval(gameState.timer);
            gameState.timeLeft = gameConfig.turnTimer;
            document.getElementById('timer').textContent = gameState.timeLeft;

            // Start new timer
            startTimer();

            alert(`${gameConfig.currentTeam === 'red' ? '🔴 Red' : '🔵 Blue'} team's turn!`);
        }

        // Update turn display
        function updateTurnDisplay() {
            const turnElement = document.getElementById('currentTurn');
            turnElement.textContent = gameConfig.currentTeam === 'red' ? '🔴 RED\'S TURN' : '🔵 BLUE\'S TURN';
            turnElement.className = `current-turn ${gameConfig.currentTeam}`;
        }

        // Update score display
        function updateScoreDisplay() {
            document.getElementById('redFound').textContent = gameState.redFound;
            document.getElementById('blueFound').textContent = gameState.blueFound;
        }

        // Update word dots
        function updateWordDots() {
            // Red words
            const redWordsContainer = document.getElementById('redWords');
            redWordsContainer.innerHTML = '';

            for (let i = 0; i < gameConfig.redWords; i++) {
                const dot = document.createElement('div');
                dot.className = `word-dot red ${i < gameState.redFound ? 'found' : ''}`;
                dot.textContent = i + 1;
                redWordsContainer.appendChild(dot);
            }

            // Blue words
            const blueWordsContainer = document.getElementById('blueWords');
            blueWordsContainer.innerHTML = '';

            for (let i = 0; i < gameConfig.blueWords; i++) {
                const dot = document.createElement('div');
                dot.className = `word-dot blue ${i < gameState.blueFound ? 'found' : ''}`;
                dot.textContent = i + 1;
                blueWordsContainer.appendChild(dot);
            }
        }

        // Show clue card
        function showClueCard() {
            if (!gameState.gameStarted) {
                alert("Start a game first!");
                return;
            }

            const modal = document.getElementById('clueCardModal');
            const countdownScreen = document.getElementById('countdownScreen');
            const clueCardScreen = document.getElementById('clueCardScreen');

            // Show countdown screen
            countdownScreen.style.display = 'block';
            clueCardScreen.style.display = 'none';

            // Show modal
            modal.classList.add('active');

            // Create clue card grid
            const clueGrid = document.getElementById('clueCardGrid');
            clueGrid.innerHTML = '';

            gameState.board.forEach((card, index) => {
                const clueCard = document.createElement('div');
                clueCard.className = `word-card ${card.type}`;
                clueCard.textContent = card.word;
                clueGrid.appendChild(clueCard);
            });

            // Start 3-second countdown
            let count = 3;
            document.getElementById('countdown').textContent = count;

            const countdownInterval = setInterval(() => {
                count--;
                document.getElementById('countdown').textContent = count;

                if (count <= 0) {
                    clearInterval(countdownInterval);

                    // Switch to clue card screen
                    countdownScreen.style.display = 'none';
                    clueCardScreen.style.display = 'block';
                }
            }, 1000);
        }

        // Close clue card
        function closeClueCard() {
            document.getElementById('clueCardModal').classList.remove('active');
        }

        // Replace the startTimer() function with this:
        function startTimer() {
            if (!timerEnabled) {
                alert("Turn on the timer first by checking 'Enable Timer'");
                return;
            }

            if (timerRunning) {
                if (!confirm("Timer is already running. Restart?")) return;
            }

            timerRunning = true;
            gameState.timeLeft = 60; // 1 minute = 60 seconds
            updateTimerDisplay();

            clearInterval(gameState.timer);

            gameState.timer = setInterval(() => {
                gameState.timeLeft--;
                updateTimerDisplay();

                if (gameState.timeLeft <= 0) {
                    clearInterval(gameState.timer);
                    timerRunning = false;
                    alert("⏰ Time's up! Switching turns...");
                    switchTurn();
                }
            }, 1000);
        }

        // Add this new function for timer toggle:
        function toggleTimer() {
            timerEnabled = document.getElementById('timerToggle').checked;
            document.getElementById('timerStatus').textContent = timerEnabled ? 'ON' : 'OFF';
            document.getElementById('timerStatus').style.color = timerEnabled ? '#00ff00' : '#ff0000';

            if (!timerEnabled) {
                clearInterval(gameState.timer);
                timerRunning = false;
                document.getElementById('timer').textContent = '01:00';
            }
        }

        // Add this new function to format timer display:
        function updateTimerDisplay() {
            const minutes = Math.floor(gameState.timeLeft / 60);
            const seconds = gameState.timeLeft % 60;
            document.getElementById('timer').textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            // Change color when time is low
            if (gameState.timeLeft <= 10) {
                document.getElementById('timer').style.color = '#ff0000';
            } else if (gameState.timeLeft <= 30) {
                document.getElementById('timer').style.color = '#ffaa00';
            } else {
                document.getElementById('timer').style.color = '#00ffea';
            }
        }

        // End game
        function endGame(winner) {
            gameState.gameStarted = false;
            gameState.winner = winner;

            clearInterval(gameState.timer);

            let message = winner === 'red' ?
                "🎉 RED TEAM WINS!" :
                "🎉 BLUE TEAM WINS!";

            message += `\n\nFinal Score:`;
            message += `\n🔴 Red: ${gameState.redFound}/${gameConfig.redWords}`;
            message += `\n🔵 Blue: ${gameState.blueFound}/${gameConfig.blueWords}`;

            alert(message);

            // Reveal all cards
            gameState.board.forEach((card, index) => {
                if (!card.revealed) {
                    const cardElement = document.querySelector(`[data-index="${index}"]`);
                    cardElement.classList.add('revealed', card.type);
                    cardElement.textContent = card.word;
                }
            });
        }

        // End game manually
        function endGame() {
            if (confirm("End the current game?")) {
                location.reload();
            }
        }

        // Utility function to shuffle array
        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
    </script>
</body>
</html>