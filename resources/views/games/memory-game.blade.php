<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cyberpunk Memory Matrix</title>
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
            padding: 20px;
        }

        .game-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(10, 10, 20, 0.95);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.3);
            border: 1px solid rgba(0, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        /* Scanline effect */
        .game-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg,
                transparent,
                rgba(0, 255, 255, 0.8),
                transparent);
            animation: scanline 3s linear infinite;
            z-index: 1;
        }

        @keyframes scanline {
            0% { top: 0; }
            100% { top: 100%; }
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
        }

        .header h1 {
            color: #00ffff;
            font-size: 2.5rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 10px #00ffff;
            margin-bottom: 10px;
        }

        .header p {
            color: #ff00ff;
            font-size: 1.1rem;
            letter-spacing: 2px;
        }

        .players-info {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .player-card {
            flex: 1;
            padding: 20px;
            border-radius: 8px;
            background: rgba(20, 20, 40, 0.8);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            border: 1px solid rgba(0, 255, 255, 0.2);
        }

        .player-card.active {
            background: rgba(0, 255, 255, 0.15);
            border: 1px solid #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
            transform: translateY(-3px);
        }

        .player-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff00ff, #00ffff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .player-card.active .player-avatar {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .player-card h3 {
            color: #00ffff;
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .player-card.active h3 {
            color: #ffffff;
            text-shadow: 0 0 10px #00ffff;
        }

        .player-score {
            font-size: 32px;
            font-weight: bold;
            margin-left: auto;
            color: #ff00ff;
            text-shadow: 0 0 10px #ff00ff;
        }

        .turn-indicator {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            margin: 20px 0;
            padding: 15px;
            background: rgba(20, 20, 40, 0.8);
            border-radius: 8px;
            border-left: 4px solid #ff00ff;
            border-right: 4px solid #00ffff;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .game-board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .game-board {
                grid-template-columns: repeat(6, 1fr);
                gap: 15px;
            }
        }

        .memory-card {
            aspect-ratio: 1;
            background: linear-gradient(145deg, #1a1a2e, #16213e);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transform-style: preserve-3d;
            transition: transform 0.6s;
            position: relative;
            user-select: none;
            border: 1px solid rgba(0, 255, 255, 0.3);
        }

        .memory-card:hover {
            transform: scale(1.05);
            border-color: #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .memory-card.flipped {
            transform: rotateY(180deg);
            background: rgba(10, 10, 20, 0.9);
            border: 2px solid #ff00ff;
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.5);
        }

        .memory-card.matched {
            background: linear-gradient(145deg, #00ffff, #009999);
            border-color: #00ffff;
            cursor: default;
        }

        .memory-card.matched .card-front {
            color: #0a0a14;
        }

        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .card-front {
            transform: rotateY(180deg);
            color: #00ffff;
            font-size: 32px;
            text-shadow: 0 0 10px currentColor;
        }

        .card-back {
            background: linear-gradient(145deg, #16213e, #1a1a2e);
            color: rgba(255, 255, 255, 0.7);
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .card-back::after {
            content: '??';
            position: absolute;
            font-size: 24px;
            opacity: 0.3;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }

        .btn-primary {
            background: linear-gradient(45deg, #00ffff, #009999);
            color: #0a0a14;
            border: 1px solid #00ffff;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #00ffff, #00cccc);
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.7);
        }

        .btn-secondary {
            background: linear-gradient(45deg, #ff00ff, #990099);
            color: white;
            border: 1px solid #ff00ff;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }

        .btn-secondary:hover {
            background: linear-gradient(45deg, #ff00ff, #cc00cc);
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.7);
        }

        .winner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .winner-modal {
            background: linear-gradient(135deg, #0a0a14, #1a1a2e);
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            border: 2px solid #00ffff;
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        .winner-modal::before {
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

        .winner-emoji {
            font-size: 60px;
            margin-bottom: 20px;
            filter: drop-shadow(0 0 10px #ff00ff);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .message {
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
            text-align: center;
            font-weight: bold;
            letter-spacing: 1px;
            border: 1px solid;
            position: relative;
            overflow: hidden;
        }

        .message.success {
            background: rgba(0, 255, 255, 0.1);
            color: #00ffff;
            border-color: #00ffff;
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
        }

        .message.info {
            background: rgba(255, 0, 255, 0.1);
            color: #ff00ff;
            border-color: #ff00ff;
            box-shadow: 0 0 10px rgba(255, 0, 255, 0.3);
        }

        .message.warning {
            background: rgba(255, 255, 0, 0.1);
            color: #ffff00;
            border-color: #ffff00;
            box-shadow: 0 0 10px rgba(255, 255, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="game-container">
        <!-- Header -->
        <div class="header">
            <h1>CYBERPUNK MATRIX</h1>
            <p>LOCAL MULTIPLAYER V1.0</p>
        </div>

        <!-- Players Info -->
        <div class="players-info">
            <div class="player-card active" id="player-1">
                <div class="player-avatar">👑</div>
                <div>
                    <h3>PLAYER 01</h3>
                    <small style="color: #00ffff; font-size: 12px;">SYSTEM ADMIN</small>
                </div>
                <div class="player-score" id="score-1">0</div>
            </div>

            <div class="player-card" id="player-2">
                <div class="player-avatar">👤</div>
                <div>
                    <h3>PLAYER 02</h3>
                    <small style="color: #ff00ff; font-size: 12px;">NETRUNNER</small>
                </div>
                <div class="player-score" id="score-2">0</div>
            </div>
        </div>

        <!-- Turn Indicator -->
        <div class="turn-indicator" id="turnIndicator">
            ⚡ <span id="currentPlayerName">PLAYER 01</span> ACCESS GRANTED
        </div>

        <!-- Game Board -->
        <div class="game-board" id="gameBoard">
            <!-- Cards will be generated by JavaScript -->
        </div>

        <!-- Messages -->
        <div id="messageArea"></div>

        <!-- Controls -->
        <div class="controls">
            <button class="btn btn-primary" onclick="restartGame()">🔄 REBOOT SYSTEM</button>
            <button class="btn btn-secondary" onclick="goBack()">⬅ BACK TO TERMINAL</button>
        </div>
    </div>

    <!-- Winner Overlay -->
    <div class="winner-overlay" id="winnerOverlay">
        <div class="winner-modal">
            <div class="winner-emoji">🏆</div>
            <h2 style="color: #00ffff; margin-bottom: 10px;" id="winnerTitle">SYSTEM DOMINATED</h2>
            <p style="color: #ffffff; margin-bottom: 30px; font-size: 18px;" id="winnerMessage">PLAYER 01 TAKES CONTROL</p>

            <div style="margin: 25px 0;">
                <div style="display: flex; justify-content: center; gap: 40px;">
                    <div style="text-align: center;">
                        <div style="font-size: 32px; font-weight: bold; color: #00ffff;" id="finalScore1">8</div>
                        <div style="color: #ffffff; letter-spacing: 2px;">PLAYER 01</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 32px; font-weight: bold; color: #ff00ff;" id="finalScore2">4</div>
                        <div style="color: #ffffff; letter-spacing: 2px;">PLAYER 02</div>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary" onclick="restartGame()" style="margin-right: 15px;">NEW BREACH</button>
            <button class="btn btn-secondary" onclick="goBack()">DISCONNECT</button>
        </div>
    </div>

    <script>
        // Game Configuration - Cyberpunk themed
        const GAME_CONFIG = {
            players: [
                { name: "PLAYER 01", score: 0 },
                { name: "PLAYER 02", score: 0 }
            ],
            // Cyberpunk-themed emojis
            emojis: ['👾', '🤖', '🦾', '💾', '💿', '📡', '🔋', '🛰️', '⚡', '🔌', '🖥️', '📱'],
            flipDelay: 1000
        };

        // Game State - NO CHANGES
        let gameState = {
            cards: [],
            flippedCards: [],
            matchedPairs: 0,
            totalPairs: 0,
            gameStarted: false,
            gameOver: false,
            currentPlayer: 0
        };

        // DOM Elements - NO CHANGES
        const gameBoard = document.getElementById('gameBoard');
        const currentPlayerName = document.getElementById('currentPlayerName');
        const winnerOverlay = document.getElementById('winnerOverlay');
        const winnerTitle = document.getElementById('winnerTitle');
        const winnerMessage = document.getElementById('winnerMessage');
        const messageArea = document.getElementById('messageArea');
        const finalScore1 = document.getElementById('finalScore1');
        const finalScore2 = document.getElementById('finalScore2');

        // Initialize Game - NO CHANGES
        function initGame() {
            gameState = {
                cards: [],
                flippedCards: [],
                matchedPairs: 0,
                totalPairs: 0,
                gameStarted: true,
                gameOver: false,
                currentPlayer: 0
            };

            GAME_CONFIG.players[0].score = 0;
            GAME_CONFIG.players[1].score = 0;
            updateScores();

            gameBoard.innerHTML = '';
            messageArea.innerHTML = '';

            setCurrentPlayer(0);

            createCards();

            showMessage("SYSTEM INITIALIZED. PLAYER 01, BEGIN BREACH.", "info");
        }

        // Create and shuffle cards - NO CHANGES
        function createCards() {
            const selectedEmojis = GAME_CONFIG.emojis.slice(0, 6);
            const pairs = [...selectedEmojis, ...selectedEmojis];

            for (let i = pairs.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [pairs[i], pairs[j]] = [pairs[j], pairs[i]];
            }

            gameState.totalPairs = selectedEmojis.length;

            pairs.forEach((emoji, index) => {
                const card = {
                    id: index,
                    emoji: emoji,
                    flipped: false,
                    matched: false
                };

                gameState.cards.push(card);

                const cardElement = document.createElement('div');
                cardElement.className = 'memory-card';
                cardElement.dataset.id = index;
                cardElement.innerHTML = `
                    <div class="card-front">${emoji}</div>
                    <div class="card-back"></div>
                `;

                cardElement.addEventListener('click', () => flipCard(index));
                gameBoard.appendChild(cardElement);
            });
        }

        // Flip a card - NO CHANGES
        function flipCard(cardId) {
            if (gameState.gameOver || !gameState.gameStarted) return;

            const card = gameState.cards[cardId];
            const cardElement = document.querySelector(`[data-id="${cardId}"]`);

            if (card.matched || card.flipped) return;
            if (gameState.flippedCards.length >= 2) return;

            card.flipped = true;
            cardElement.classList.add('flipped');
            gameState.flippedCards.push(cardId);

            if (gameState.flippedCards.length === 2) {
                setTimeout(checkMatch, GAME_CONFIG.flipDelay);
            }
        }

        // Check if flipped cards match - NO CHANGES
        function checkMatch() {
            const [firstId, secondId] = gameState.flippedCards;
            const firstCard = gameState.cards[firstId];
            const secondCard = gameState.cards[secondId];
            const firstElement = document.querySelector(`[data-id="${firstId}"]`);
            const secondElement = document.querySelector(`[data-id="${secondId}"]`);

            if (firstCard.emoji === secondCard.emoji) {
                firstCard.matched = true;
                secondCard.matched = true;
                firstElement.classList.add('matched');
                secondElement.classList.add('matched');

                GAME_CONFIG.players[gameState.currentPlayer].score++;
                updateScores();

                gameState.flippedCards = [];
                gameState.matchedPairs++;

                showMessage(`✅ MATCH FOUND! +1 TO ${GAME_CONFIG.players[gameState.currentPlayer].name}`, "success");

                if (gameState.matchedPairs === gameState.totalPairs) {
                    endGame();
                    return;
                }

                showMessage(`${GAME_CONFIG.players[gameState.currentPlayer].name} CONTINUES BREACH`, "info");

            } else {
                setTimeout(() => {
                    firstCard.flipped = false;
                    secondCard.flipped = false;
                    firstElement.classList.remove('flipped');
                    secondElement.classList.remove('flipped');

                    gameState.flippedCards = [];
                    switchPlayer();

                    showMessage(`❌ BREACH FAILED! ${GAME_CONFIG.players[gameState.currentPlayer].name} TURN`, "warning");
                }, GAME_CONFIG.flipDelay);
            }
        }

        // Switch to next player - NO CHANGES
        function switchPlayer() {
            document.getElementById(`player-${gameState.currentPlayer + 1}`).classList.remove('active');
            gameState.currentPlayer = gameState.currentPlayer === 0 ? 1 : 0;
            document.getElementById(`player-${gameState.currentPlayer + 1}`).classList.add('active');
            currentPlayerName.textContent = GAME_CONFIG.players[gameState.currentPlayer].name;
        }

        // Set current player - NO CHANGES
        function setCurrentPlayer(playerIndex) {
            document.querySelectorAll('.player-card').forEach(card => {
                card.classList.remove('active');
            });

            gameState.currentPlayer = playerIndex;
            document.getElementById(`player-${playerIndex + 1}`).classList.add('active');
            currentPlayerName.textContent = GAME_CONFIG.players[playerIndex].name;
        }

        // Update scores display - NO CHANGES
        function updateScores() {
            GAME_CONFIG.players.forEach((player, index) => {
                document.getElementById(`score-${index + 1}`).textContent = player.score;
            });
        }

        // Show message - NO CHANGES (just cyberpunk text)
        function showMessage(text, type = "info") {
            const messages = document.querySelectorAll('.message');
            messages.forEach(msg => {
                setTimeout(() => {
                    if (msg.parentElement) {
                        msg.remove();
                    }
                }, 3000);
            });

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            messageDiv.textContent = text;
            messageArea.appendChild(messageDiv);
        }

        // End game - NO CHANGES (just cyberpunk text)
        function endGame() {
            gameState.gameOver = true;

            const player1Score = GAME_CONFIG.players[0].score;
            const player2Score = GAME_CONFIG.players[1].score;

            let winnerText, winnerMessageText;

            if (player1Score > player2Score) {
                winnerText = "🏆 PLAYER 01 DOMINATES";
                winnerMessageText = `PLAYER 01 SECURED ${player1Score} DATA CORES`;
            } else if (player2Score > player1Score) {
                winnerText = "🏆 PLAYER 02 DOMINATES";
                winnerMessageText = `PLAYER 02 SECURED ${player2Score} DATA CORES`;
            } else {
                winnerText = "⚡ SYSTEM DEADLOCK";
                winnerMessageText = `BOTH AGENTS SECURED ${player1Score} CORES`;
            }

            winnerTitle.textContent = winnerText;
            winnerMessage.textContent = winnerMessageText;
            finalScore1.textContent = player1Score;
            finalScore2.textContent = player2Score;

            // Log the winning score to the CodeX leaderboard.
            fetch('{{ route('games.score') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    game: 'memory',
                    score: Math.max(player1Score, player2Score),
                    meta: { p1: player1Score, p2: player2Score },
                }),
            }).catch(() => {});

            setTimeout(() => {
                winnerOverlay.style.display = 'flex';
            }, 1000);
        }

        // Restart game - NO CHANGES
        function restartGame() {
            winnerOverlay.style.display = 'none';
            initGame();
        }

        // Go back to game center
        function goBack() {
            window.location.href = '{{ route('game.center') }}';
        }

        // Initialize game on load - NO CHANGES
        document.addEventListener('DOMContentLoaded', function() {
            initGame();

            document.addEventListener('keydown', function(e) {
                if (e.key === 'r' || e.key === 'R') {
                    restartGame();
                } else if (e.key === 'Escape') {
                    goBack();
                }
            });
        });
    </script>
</body>
</html>