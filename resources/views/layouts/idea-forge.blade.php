<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idea Forge</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Share Tech Mono', monospace;
            background: #000;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated Cyberpunk Background */
        .cyber-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background:
                radial-gradient(circle at 20% 30%, rgba(0, 255, 65, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 179, 255, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(255, 0, 60, 0.02) 0%, transparent 50%);
        }

        .grid-lines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image:
                linear-gradient(rgba(0, 255, 65, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 65, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .scan-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 65, 0.5), transparent);
            animation: scan 3s linear infinite;
            z-index: -1;
            box-shadow: 0 0 20px #00ff41;
        }

        @keyframes scan {
            0% { top: 0%; }
            100% { top: 100%; }
        }

        .data-stream {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
        }

        .data-stream::before {
            content: '';
            position: absolute;
            width: 2px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, #00ff41, transparent);
            animation: stream 15s linear infinite;
            left: 20%;
        }

        .data-stream::after {
            content: '';
            position: absolute;
            width: 2px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, #00b3ff, transparent);
            animation: stream 12s linear infinite reverse;
            left: 70%;
            animation-delay: 2s;
        }

        @keyframes stream {
            0% { top: -100%; }
            100% { top: 100%; }
        }

        /* Glitch Effect Title */
        .glitch-title {
            position: relative;
            font-size: 5rem;
            font-weight: 900;
            color: #00ff41;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-shadow:
                0.05em 0 0 #00ff41,
                -0.05em -0.025em 0 #ff003c,
                -0.025em 0.05em 0 #00b3ff;
            animation: glitch 2.5s infinite;
        }

        .glitch-title::before,
        .glitch-title::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.8;
        }

        .glitch-title::before {
            animation: glitch-1 0.8s infinite;
            color: #ff003c;
            z-index: -1;
        }

        .glitch-title::after {
            animation: glitch-2 0.8s infinite;
            color: #00b3ff;
            z-index: -2;
        }

        @keyframes glitch {
            0%, 14%, 15%, 49%, 50%, 99%, 100% {
                text-shadow:
                    0.05em 0 0 #00ff41,
                    -0.05em -0.025em 0 #ff003c,
                    -0.025em 0.05em 0 #00b3ff;
            }
            15%, 49% {
                text-shadow:
                    -0.05em -0.025em 0 #00ff41,
                    0.025em 0.025em 0 #ff003c,
                    -0.05em -0.05em 0 #00b3ff;
            }
            50%, 99% {
                text-shadow:
                    0.025em 0.05em 0 #00ff41,
                    0.05em 0 0 #ff003c,
                    0 -0.05em 0 #00b3ff;
            }
        }

        @keyframes glitch-1 {
            0% {
                transform: translate(0);
                clip-path: polygon(0 0, 100% 0, 100% 35%, 0 35%);
            }
            10% {
                transform: translate(-1px, 1px);
                clip-path: polygon(0 15%, 100% 15%, 100% 40%, 0 40%);
            }
            20% {
                transform: translate(1px, -1px);
                clip-path: polygon(0 30%, 100% 30%, 100% 55%, 0 55%);
            }
            30% {
                transform: translate(-1px, 1px);
                clip-path: polygon(0 45%, 100% 45%, 100% 70%, 0 70%);
            }
            40% {
                transform: translate(1px, -1px);
                clip-path: polygon(0 60%, 100% 60%, 100% 85%, 0 85%);
            }
            50% {
                transform: translate(0);
                clip-path: polygon(0 75%, 100% 75%, 100% 100%, 0 100%);
            }
            100% {
                transform: translate(0);
                clip-path: polygon(0 75%, 100% 75%, 100% 100%, 0 100%);
            }
        }

        @keyframes glitch-2 {
            0% {
                transform: translate(0);
                clip-path: polygon(0 65%, 100% 65%, 100% 100%, 0 100%);
            }
            10% {
                transform: translate(2px, -1px);
                clip-path: polygon(0 0, 100% 0, 100% 25%, 0 25%);
            }
            20% {
                transform: translate(-2px, 2px);
                clip-path: polygon(0 20%, 100% 20%, 100% 45%, 0 45%);
            }
            30% {
                transform: translate(2px, -1px);
                clip-path: polygon(0 40%, 100% 40%, 100% 65%, 0 65%);
            }
            40% {
                transform: translate(-2px, 2px);
                clip-path: polygon(0 60%, 100% 60%, 100% 85%, 0 85%);
            }
            50% {
                transform: translate(0);
                clip-path: polygon(0 80%, 100% 80%, 100% 100%, 0 100%);
            }
            100% {
                transform: translate(0);
                clip-path: polygon(0 80%, 100% 80%, 100% 100%, 0 100%);
            }
        }

        /* Subtitle Glow */
        .glow-subtitle {
            font-size: 1.5rem;
            color: #00b3ff;
            text-shadow: 0 0 10px #00b3ff;
            animation: subtitleGlow 3s ease-in-out infinite;
        }

        @keyframes subtitleGlow {
            0%, 100% { opacity: 0.8; text-shadow: 0 0 10px #00b3ff; }
            50% { opacity: 1; text-shadow: 0 0 20px #00b3ff, 0 0 30px #00b3ff; }
        }

        /* Main Content */
        .main-content {
            position: relative;
            z-index: 1;
        }

        .cyber-card {
            background: rgba(10, 10, 10, 0.85);
            border: 1px solid rgba(0, 255, 65, 0.3);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .cyber-card:hover {
            border-color: #00ff41;
            box-shadow: 0 0 30px rgba(0, 255, 65, 0.2);
        }

        .cyber-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, #00ff41, transparent);
            animation: scan 3s linear infinite;
        }

        .btn-cyber {
            border: 2px solid #00ff41;
            color: #00ff41;
            background: transparent;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }

        .btn-cyber::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 65, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-cyber:hover::before {
            left: 100%;
        }

        .btn-cyber:hover {
            background: rgba(0, 255, 65, 0.1);
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.4);
            transform: translateY(-1px);
        }

        .btn-danger {
            border-color: #ff003c;
            color: #ff003c;
        }

        .btn-danger:hover {
            background: rgba(255, 0, 60, 0.1);
            box-shadow: 0 0 20px rgba(255, 0, 60, 0.4);
        }

        .btn-blue {
            border-color: #00b3ff;
            color: #00b3ff;
        }

        .btn-blue:hover {
            background: rgba(0, 179, 255, 0.1);
            box-shadow: 0 0 20px rgba(0, 179, 255, 0.4);
        }

        .input-cyber {
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(0, 255, 65, 0.3);
            color: #fff;
            transition: all 0.3s;
        }

        .input-cyber:focus {
            border-color: #00ff41;
            box-shadow: 0 0 15px rgba(0, 255, 65, 0.2);
            outline: none;
            background: rgba(0, 0, 0, 0.8);
        }

        .winner-card {
            border: 2px solid #00ff41;
            box-shadow: 0 0 40px rgba(0, 255, 65, 0.4);
            animation: pulse 2s infinite;
        }

        .tied-card {
            border: 2px solid #ffcc00;
            box-shadow: 0 0 40px rgba(255, 204, 0, 0.4);
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 40px rgba(0, 255, 65, 0.4); }
            50% { box-shadow: 0 0 60px rgba(0, 255, 65, 0.6); }
        }

        .vote-active {
            color: #00ff41;
            text-shadow: 0 0 10px #00ff41;
        }

        .vote-ended {
            color: #ff003c;
            text-shadow: 0 0 10px #ff003c;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .status-active {
            background: rgba(0, 255, 65, 0.1);
            border: 1px solid #00ff41;
            color: #00ff41;
        }

        .status-ended {
            background: rgba(255, 0, 60, 0.1);
            border: 1px solid #ff003c;
            color: #ff003c;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.95);
            z-index: 1000;
            backdrop-filter: blur(10px);
            display: flex; /* This is important */
            align-items: center; /* This centers vertically */
            justify-content: center; /* This centers horizontally */
        }

        .modal-content {
            background: rgba(10, 10, 10, 0.95);
            border: 2px solid #00ff41;
            box-shadow: 0 0 50px rgba(0, 255, 65, 0.5);
            backdrop-filter: blur(20px);
            margin: auto; /* This helps with centering */
        }

        .hidden { display: none !important; }

        .vote-count {
            background: rgba(0, 255, 65, 0.1);
            border: 1px solid #00ff41;
            padding: 4px 16px;
            border-radius: 20px;
            font-weight: bold;
            min-width: 60px;
            text-align: center;
        }

        .idea-meta {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .glow-text {
            text-shadow: 0 0 10px currentColor;
        }

        /* Floating particles */
        .particles {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: #00ff41;
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(100vh) translateX(0); }
            100% { transform: translateY(-100px) translateX(100px); }
        }

        /* Notification System */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            width: 100%;
            pointer-events: none;
        }

        .notification {
            background: rgba(10, 10, 10, 0.95);
            border: 1px solid;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 10px;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            transform: translateX(120%);
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            pointer-events: auto;
            position: relative;
            overflow: hidden;
        }

        .notification::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            animation: notificationScan 3s linear infinite;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.hide {
            transform: translateX(120%);
        }

        .notification-success {
            border-color: #00ff41;
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.2);
        }

        .notification-success::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(0, 255, 65, 0.05), transparent, rgba(0, 255, 65, 0.05));
        }

        .notification-error {
            border-color: #ff003c;
            box-shadow: 0 0 20px rgba(255, 0, 60, 0.2);
        }

        .notification-error::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 0, 60, 0.05), transparent, rgba(255, 0, 60, 0.05));
        }

        .notification-warning {
            border-color: #ffcc00;
            box-shadow: 0 0 20px rgba(255, 204, 0, 0.2);
        }

        .notification-info {
            border-color: #00b3ff;
            box-shadow: 0 0 20px rgba(0, 179, 255, 0.2);
        }

        .notification-header {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .notification-icon {
            font-size: 20px;
            margin-right: 10px;
        }

        .notification-title {
            font-weight: bold;
            font-size: 16px;
            flex-grow: 1;
        }

        .notification-close {
            background: none;
            border: none;
            color: #666;
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
            transition: color 0.3s;
        }

        .notification-close:hover {
            color: #fff;
        }

        .notification-body {
            font-size: 14px;
            line-height: 1.4;
        }

        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .notification-progress-bar {
            height: 100%;
            transition: width linear;
        }

        .notification-success .notification-progress-bar {
            background: #00ff41;
        }

        .notification-error .notification-progress-bar {
            background: #ff003c;
        }

        .notification-warning .notification-progress-bar {
            background: #ffcc00;
        }

        .notification-info .notification-progress-bar {
            background: #00b3ff;
        }

        @keyframes notificationScan {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @keyframes slideIn {
            from { transform: translateX(120%); }
            to { transform: translateX(0); }
        }

        @keyframes slideOut {
            from { transform: translateX(0); }
            to { transform: translateX(120%); }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="cyber-bg"></div>
    <div class="grid-lines"></div>
    <div class="scan-line"></div>
    <div class="data-stream"></div>
    <div class="particles" id="particles"></div>

    <!-- Notification Container -->
    <div id="notification-container" class="notification-container"></div>

    <!-- Main Content -->
    <div class="main-content container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-16">
            <div class="mb-8">
                <h1 class="glitch-title mb-4" data-text="IDEA FORGE">
                    IDEA FORGE
                </h1>
                <p class="glow-subtitle mb-6">Submit, vote, and discuss ideas</p>
            </div>

            <div class="flex justify-center space-x-8 mb-8">
                <div class="cyber-card px-6 py-4 rounded-lg">
                    <span class="text-green-400 text-lg">STATUS:</span>
                    <span class="status-badge {{ $workspace->voting_active ? 'status-active' : 'status-ended' }} ml-4 text-base">
                        {{ $workspace->voting_active ? 'ACTIVE' : 'ENDED' }}
                    </span>
                </div>
                <div class="cyber-card px-6 py-4 rounded-lg">
                    <span class="text-blue-300 text-lg">IDEAS:</span>
                    <span class="text-yellow-300 ml-4 text-2xl font-bold">{{ $ideas->count() }}</span>
                </div>
            </div>
        </header>

        <!-- Winner/Tied Display -->
        @php
            $topVotes = $ideas->max('votes');
            $topIdeas = $ideas->where('votes', $topVotes);
        @endphp

        @if(!$workspace->voting_active && $topVotes > 0)
            <div class="mb-12 p-8 rounded-xl {{ $topIdeas->count() > 1 ? 'tied-card' : 'winner-card' }}">
                <div class="flex items-center mb-8">
                    <span class="text-4xl mr-4">{{ $topIdeas->count() > 1 ? '🤝' : '⚡' }}</span>
                    <div>
                        <h2 class="text-3xl font-bold {{ $topIdeas->count() > 1 ? 'text-yellow-300' : 'text-green-400' }} glow-text">
                            {{ $topIdeas->count() > 1 ? 'TIED IDEAS' : 'TOP IDEA' }}
                        </h2>
                        <p class="text-lg opacity-80">
                            {{ $topIdeas->count() > 1 ? 'Multiple ideas achieved equal resonance' : 'Highest engagement achieved' }}
                        </p>
                    </div>
                </div>

                @if($topIdeas->count() > 1)
                    <p class="text-yellow-300 text-lg mb-6">> Score: {{ $topVotes }} across {{ $topIdeas->count() }} ideas</p>
                    <div class="space-y-4">
                        @foreach($topIdeas as $idea)
                        <div class="cyber-card p-5 rounded-lg">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl mb-2">{{ $idea->title }}</h3>
                                    <p class="text-gray-300 mb-3">{{ $idea->description }}</p>
                                    <div class="idea-meta text-blue-300">
                                        <span>Member: {{ $idea->user_name }}</span>
                                        <span class="mx-3">•</span>
                                        <span>Submitted: {{ $idea->created_at->format('M d, H:i') }}</span>
                                    </div>
                                </div>
                                <div class="vote-count text-lg ml-4">{{ $idea->votes }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    @php $winner = $topIdeas->first(); @endphp
                    <div class="grid md:grid-cols-2 gap-8 items-center">
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="vote-count text-xl mr-4">{{ $winner->votes }}</div>
                                <span class="text-green-400">ENGAGEMENT SCORE</span>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">{{ $winner->title }}</h3>
                            <p class="text-gray-300 text-lg mb-6">{{ $winner->description }}</p>
                        </div>
                        <div class="cyber-card p-6 rounded-lg">
                            <h4 class="font-bold mb-4 text-blue-300 text-lg">IDEA DETAILS</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="opacity-75">Submitted by:</span>
                                    <span class="font-bold">{{ $winner->user_name }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="opacity-75">Submission time:</span>
                                    <span>{{ $winner->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="opacity-75">Engagement:</span>
                                    <span class="text-green-400 font-bold">{{ $winner->votes }} votes</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="opacity-75">Status:</span>
                                    <span class="status-badge status-active">TOP IDEA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Submission Panel -->
                <div class="cyber-card p-6 rounded-xl">
                    <div class="flex items-center mb-6">
                        <div class="w-3 h-3 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                        <h2 class="text-xl font-bold">SUBMIT IDEA</h2>
                    </div>

                    @if(session('success'))
                        <div class="mb-5 p-4 bg-green-900 bg-opacity-30 rounded-lg border border-green-500">
                            <div class="flex items-center">
                                <span class="text-green-400 mr-3">✓</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if($workspace->voting_active)
                        <form action="{{ route('idea-forge.submit') }}" method="POST" id="submit-form">
                            @csrf
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-sm mb-2 text-blue-300">MEMBER NAME</label>
                                    <input type="text" name="user_name"
                                           class="input-cyber w-full rounded-lg p-4"
                                           placeholder="Your name" required>
                                </div>
                                <div>
                                    <label class="block text-sm mb-2 text-blue-300">IDEA TITLE</label>
                                    <input type="text" name="title"
                                           class="input-cyber w-full rounded-lg p-4"
                                           placeholder="Idea title" required>
                                </div>
                                <div>
                                    <label class="block text-sm mb-2 text-blue-300">DESCRIPTION</label>
                                    <textarea name="description" rows="4"
                                              class="input-cyber w-full rounded-lg p-4"
                                              placeholder="Describe your idea..." required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn-cyber w-full p-4 rounded-lg mt-6 font-bold text-lg">
                                SUBMIT IDEA
                            </button>
                        </form>
                    @else
                        <div class="p-6 bg-red-900 bg-opacity-30 rounded-lg border border-red-500 text-center">
                            <div class="text-3xl mb-4">⏸️</div>
                            <p class="text-red-300 text-lg">Session ended</p>
                            <p class="text-sm opacity-75 mt-2">Wait for next session or reset</p>
                        </div>
                    @endif
                </div>

                <!-- Control Panel -->
                <div class="cyber-card p-6 rounded-xl">
                    <div class="flex items-center mb-6">
                        <div class="w-3 h-3 bg-blue-400 rounded-full mr-3"></div>
                        <h2 class="text-xl font-bold">SESSION CONTROLS</h2>
                    </div>

                    <div class="space-y-5">
                        @if($workspace->voting_active)
                            <form action="{{ route('idea-forge.end-voting') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-danger w-full p-4 rounded-lg font-bold flex items-center justify-center text-lg">
                                    <span class="mr-3">⚠️</span>
                                    END VOTING
                                </button>
                                <p class="text-sm text-center mt-3 opacity-75">Closes voting and shows results</p>
                            </form>
                        @else
                            <form action="{{ route('idea-forge.reset-voting') }}" method="POST" id="reset-form">
                                @csrf
                                <button type="button" onclick="confirmReset()"
                                        class="btn-cyber w-full p-4 rounded-lg font-bold flex items-center justify-center text-lg">
                                    <span class="mr-3">🔄</span>
                                    NEW SESSION
                                </button>
                                <p class="text-sm text-center mt-3 text-red-400">
                                    ⚠️ Clears all {{ $ideas->count() }} ideas
                                </p>
                            </form>
                        @endif
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-800">
                        <h3 class="text-sm font-bold mb-4 text-blue-300">SESSION INFO</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="opacity-75">Status:</span>
                                <span class="{{ $workspace->voting_active ? 'text-green-400' : 'text-red-400' }} font-bold">
                                    {{ $workspace->voting_active ? 'ACTIVE' : 'ENDED' }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="opacity-75">Total ideas:</span>
                                <span class="text-yellow-300 font-bold">{{ $ideas->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="opacity-75">Total votes:</span>
                                <span class="font-bold">{{ $ideas->sum('votes') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-2">
                <!-- Header -->
                <div class="cyber-card p-6 rounded-xl mb-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">CURRENT IDEAS</h2>
                            <p class="text-lg opacity-75">Share and vote on team ideas</p>
                        </div>
                        <div class="mt-4 sm:mt-0">
                            <div class="flex items-center justify-end mb-2">
                                <div class="w-2 h-2 rounded-full {{ $workspace->voting_active ? 'bg-green-400 animate-pulse' : 'bg-red-400' }} mr-3"></div>
                                <span class="{{ $workspace->voting_active ? 'vote-active' : 'vote-ended' }} font-bold text-lg">
                                    {{ $workspace->voting_active ? 'VOTING OPEN' : 'VOTING CLOSED' }}
                                </span>
                            </div>
                            <div class="text-center">
                                <span class="text-4xl font-bold text-yellow-300">{{ $ideas->count() }}</span>
                                <span class="text-lg opacity-75 ml-2">ideas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ideas List -->
                @if($ideas->isEmpty())
                    <div class="cyber-card p-12 text-center rounded-xl">
                        <div class="text-5xl mb-6 opacity-50">💡</div>
                        <h3 class="text-2xl mb-4">NO IDEAS YET</h3>
                        <p class="text-gray-400 text-lg">Be the first to share your idea!</p>
                    </div>
                @else
                    <div class="space-y-6" id="ideas-container">
                        @foreach($ideas as $idea)
                        <div class="cyber-card p-6 rounded-xl hover:border-green-400 transition-all duration-300" id="idea-{{ $idea->id }}">
                            <div class="flex flex-col md:flex-row md:items-start justify-between">
                                <!-- Left: Content -->
                                <div class="flex-1 mb-6 md:mb-0 md:mr-8">
                                    <div class="flex items-start justify-between mb-4">
                                        <h3 class="font-bold text-xl" id="title-{{ $idea->id }}">{{ $idea->title }}</h3>
                                        <div class="vote-count text-lg" id="votes-{{ $idea->id }}">{{ $idea->votes }}</div>
                                    </div>
                                    <p class="text-gray-300 mb-5 text-lg" id="description-{{ $idea->id }}">{{ $idea->description }}</p>

                                    <!-- Meta Info -->
                                    <div class="flex flex-wrap items-center gap-5 idea-meta">
                                        <div class="flex items-center">
                                            <span class="text-blue-300 mr-3">👤</span>
                                            <span id="user-{{ $idea->id }}">{{ $idea->user_name }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="text-green-300 mr-3">🕒</span>
                                            <span>{{ $idea->created_at->format('M d, H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: Actions -->
                                <div class="flex flex-col items-end space-y-4 min-w-[180px]">
                                    @if($workspace->voting_active)
                                        <!-- Action Buttons -->
                                        <div class="flex space-x-3">
                                            <button onclick="openEditModal({{ $idea->id }})"
                                                    class="btn-blue px-5 py-3 flex items-center">
                                                <span class="mr-3">✏️</span>
                                                EDIT
                                            </button>
                                            <button onclick="confirmDelete({{ $idea->id }})"
                                                    class="btn-danger px-5 py-3 flex items-center">
                                                <span class="mr-3">🗑️</span>
                                                DELETE
                                            </button>
                                        </div>

                                        <!-- Vote Button -->
                                        <button onclick="voteIdea({{ $idea->id }})"
                                                id="vote-btn-{{ $idea->id }}"
                                                class="btn-cyber px-8 py-3 font-bold text-lg flex items-center {{ session('voted_idea_' . $idea->id) ? 'btn-danger' : '' }}">
                                            <span class="mr-3">{{ session('voted_idea_' . $idea->id) ? '✓' : '↑' }}</span>
                                            {{ session('voted_idea_' . $idea->id) ? 'VOTED' : 'VOTE' }}
                                        </button>
                                    @else
                                        <div class="text-center opacity-75 py-4">
                                            <div class="text-3xl mb-3">🔒</div>
                                            <span class="text-lg">SESSION ENDED</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="edit-modal" class="modal-overlay hidden items-center justify-center p-4">
        <div class="modal-content rounded-xl p-8 w-full max-w-2xl mx-auto">
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-800">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-400 rounded-full mr-4"></div>
                    <h2 class="text-2xl font-bold">EDIT IDEA</h2>
                </div>
                <button onclick="closeEditModal()" class="text-3xl hover:text-green-400 transition-colors">&times;</button>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-lg mb-3 text-blue-300">MEMBER NAME</label>
                    <input type="text" id="edit-user-name"
                           class="input-cyber w-full rounded-xl p-5 text-lg"
                           placeholder="Enter member name">
                </div>
                <div>
                    <label class="block text-lg mb-3 text-blue-300">IDEA TITLE</label>
                    <input type="text" id="edit-title"
                           class="input-cyber w-full rounded-xl p-5 text-lg"
                           placeholder="Enter idea title">
                </div>
                <div>
                    <label class="block text-lg mb-3 text-blue-300">DESCRIPTION</label>
                    <textarea id="edit-description" rows="5"
                              class="input-cyber w-full rounded-xl p-5 text-lg"
                              placeholder="Describe your idea..."></textarea>
                </div>
            </div>

            <div class="flex space-x-6 mt-10">
                <button onclick="saveEdit()"
                        class="btn-cyber flex-1 p-5 rounded-xl font-bold text-lg flex items-center justify-center">
                    <span class="mr-4">💾</span>
                    SAVE CHANGES
                </button>
                <button onclick="closeEditModal()"
                        class="btn-blue flex-1 p-5 rounded-xl font-bold text-lg flex items-center justify-center">
                    <span class="mr-4">✕</span>
                    CANCEL
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-16 pt-8 border-t border-gray-900 text-center main-content">
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-3 sm:space-y-0 sm:space-x-8 text-lg opacity-75">
            <span>IDEA FORGE v3.0</span>
            <span class="hidden sm:inline text-green-400">•</span>
            <span>Team Collaboration System</span>
            <span class="hidden sm:inline text-green-400">•</span>
            <span>Real-time Voting</span>
        </div>
        <p class="mt-6 text-sm opacity-50">Share ideas freely • Vote anonymously • Build together</p>
    </footer>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const colors = ['#00ff41', '#00b3ff', '#ff003c', '#ffcc00'];

            for (let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';

                const size = Math.random() * 4 + 1;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.opacity = Math.random() * 0.3 + 0.1;
                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                particle.style.animationDuration = `${Math.random() * 20 + 10}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;

                particlesContainer.appendChild(particle);
            }
        }

        // Notification System
        class NotificationSystem {
            constructor() {
                this.container = document.getElementById('notification-container');
                this.notifications = [];
            }

            show(message, type = 'success', duration = 5000) {
                const notification = this.createNotification(message, type);
                this.container.appendChild(notification);
                this.notifications.push(notification);

                // Animate in
                setTimeout(() => {
                    notification.classList.add('show');
                }, 10);

                // Set up auto-remove
                if (duration > 0) {
                    const progressBar = notification.querySelector('.notification-progress-bar');
                    progressBar.style.transition = `width ${duration}ms linear`;
                    progressBar.style.width = '0%';

                    setTimeout(() => {
                        this.remove(notification);
                    }, duration);
                }

                return notification;
            }

            createNotification(message, type) {
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;

                const icons = {
                    success: '✓',
                    error: '✗',
                    warning: '⚠️',
                    info: 'ℹ️'
                };

                const titles = {
                    success: 'SUCCESS',
                    error: 'ERROR',
                    warning: 'WARNING',
                    info: 'INFO'
                };

                notification.innerHTML = `
                    <div class="notification-header">
                        <span class="notification-icon">${icons[type]}</span>
                        <span class="notification-title">${titles[type]}</span>
                        <button class="notification-close">&times;</button>
                    </div>
                    <div class="notification-body">${message}</div>
                    <div class="notification-progress">
                        <div class="notification-progress-bar" style="width: 100%"></div>
                    </div>
                `;

                const closeBtn = notification.querySelector('.notification-close');
                closeBtn.addEventListener('click', () => this.remove(notification));

                return notification;
            }

            remove(notification) {
                notification.classList.remove('show');
                notification.classList.add('hide');

                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                    this.notifications = this.notifications.filter(n => n !== notification);
                }, 500);
            }

            clearAll() {
                this.notifications.forEach(notification => {
                    this.remove(notification);
                });
            }
        }

        // Initialize notification system
        const notificationSystem = new NotificationSystem();

        // Show success notifications from PHP session
        @if(session('success'))
            notificationSystem.show('{{ session('success') }}', 'success', 3000);
        @endif

        async function voteIdea(ideaId) {
            try {
                const res = await fetch(`/idea-forge/vote/${ideaId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.error) {
                    notificationSystem.show(data.error, 'error', 3000);
                    return;
                }

                const votesElement = document.getElementById(`votes-${ideaId}`);
                votesElement.textContent = data.votes;
                votesElement.classList.add('animate-pulse');
                setTimeout(() => votesElement.classList.remove('animate-pulse'), 500);

                const btn = document.getElementById(`vote-btn-${ideaId}`);
                if (data.hasVoted) {
                    btn.innerHTML = '<span class="mr-3">✓</span>VOTED';
                    btn.className = 'btn-danger px-8 py-3 font-bold text-lg flex items-center';
                    notificationSystem.show('Vote registered successfully!', 'success', 2000);
                } else {
                    btn.innerHTML = '<span class="mr-3">↑</span>VOTE';
                    btn.className = 'btn-cyber px-8 py-3 font-bold text-lg flex items-center';
                    notificationSystem.show('Vote removed successfully!', 'info', 2000);
                }
            } catch (e) {
                notificationSystem.show('Failed to process vote. Please try again.', 'error', 3000);
            }
        }

        let currentEditId = null;
        async function openEditModal(ideaId) {
            currentEditId = ideaId;
            try {
                const res = await fetch(`/idea-forge/get/${ideaId}`, {
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById('edit-title').value = data.idea.title;
                    document.getElementById('edit-description').value = data.idea.description;
                    document.getElementById('edit-user-name').value = data.idea.user_name;
                    document.getElementById('edit-modal').classList.remove('hidden');
                }
            } catch (e) {
                notificationSystem.show('Failed to load idea data.', 'error', 3000);
            }
        }

        function closeEditModal() {
            document.getElementById('edit-modal').classList.add('hidden');
            currentEditId = null;
        }

        async function saveEdit() {
            if (!currentEditId) return;

            const title = document.getElementById('edit-title').value.trim();
            const desc = document.getElementById('edit-description').value.trim();
            const userName = document.getElementById('edit-user-name').value.trim();

            if (title.length < 3 || title.length > 100) {
                notificationSystem.show('Title must be 3-100 characters', 'warning', 3000);
                return;
            }
            if (desc.length < 10 || desc.length > 500) {
                notificationSystem.show('Description must be 10-500 characters', 'warning', 3000);
                return;
            }
            if (userName.length < 2 || userName.length > 50) {
                notificationSystem.show('Member name must be 2-50 characters', 'warning', 3000);
                return;
            }

            try {
                const res = await fetch(`/idea-forge/edit/${currentEditId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        title,
                        description: desc,
                        user_name: userName
                    })
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById(`title-${currentEditId}`).textContent = data.idea.title;
                    document.getElementById(`description-${currentEditId}`).textContent = data.idea.description;
                    document.getElementById(`user-${currentEditId}`).textContent = data.idea.user_name;
                    closeEditModal();
                    notificationSystem.show('Idea updated successfully!', 'success', 3000);
                } else {
                    notificationSystem.show(data.error || 'Failed to update idea', 'error', 3000);
                }
            } catch (e) {
                notificationSystem.show('Failed to update idea. Please try again.', 'error', 3000);
            }
        }

        function confirmDelete(ideaId) {
            const title = document.getElementById(`title-${ideaId}`).textContent;
            // Create custom confirmation notification
            const confirmNotification = notificationSystem.show(
                `Delete idea: "${title}"?<br><br>
                 <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button onclick="window.confirmDeleteYes(${ideaId}, this.parentElement.parentElement.parentElement)"
                            class="btn-danger" style="padding: 5px 15px; font-size: 12px;">DELETE</button>
                    <button onclick="this.parentElement.parentElement.parentElement.parentElement.querySelector('.notification-close').click()"
                            class="btn-blue" style="padding: 5px 15px; font-size: 12px;">CANCEL</button>
                 </div>`,
                'warning',
                0 // No auto-remove
            );

            // Store the ideaId in the notification element for reference
            confirmNotification.dataset.ideaId = ideaId;
        }

        // Global function for delete confirmation
        window.confirmDeleteYes = function(ideaId, notificationElement) {
            notificationElement.querySelector('.notification-close').click();
            deleteIdea(ideaId);
        }

        async function deleteIdea(ideaId) {
            try {
                const res = await fetch(`/idea-forge/delete/${ideaId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const element = document.getElementById(`idea-${ideaId}`);
                    element.style.opacity = '0';
                    element.style.transform = 'translateX(-30px)';
                    element.style.transition = 'all 0.3s ease';

                    setTimeout(() => {
                        element.remove();
                        updateIdeaCount();
                    }, 300);

                    notificationSystem.show('Idea deleted successfully!', 'success', 3000);
                } else {
                    notificationSystem.show(data.error || 'Failed to delete idea', 'error', 3000);
                }
            } catch (e) {
                notificationSystem.show('Failed to delete idea. Please try again.', 'error', 3000);
            }
        }

        function confirmReset() {
            const count = {{ $ideas->count() }};
            if (count === 0) {
                document.getElementById('reset-form').submit();
                return;
            }

            // Create custom confirmation notification
            notificationSystem.show(
                `Start new session?<br><br>
                 This will clear ALL ${count} ideas.<br><br>
                 <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button onclick="document.getElementById('reset-form').submit()"
                            class="btn-danger" style="padding: 5px 15px; font-size: 12px;">CONFIRM</button>
                    <button onclick="this.parentElement.parentElement.parentElement.querySelector('.notification-close').click()"
                            class="btn-blue" style="padding: 5px 15px; font-size: 12px;">CANCEL</button>
                 </div>`,
                'warning',
                0 // No auto-remove
            );
        }

        function updateIdeaCount() {
            const count = document.querySelectorAll('[id^="idea-"]').length;

            // Update all idea counters
            document.querySelectorAll('.text-yellow-300').forEach(el => {
                if (el.textContent.match(/^\d+$/)) {
                    el.textContent = count;
                }
            });

            // Update reset warning text
            const warningText = document.querySelector('.text-red-400');
            if (warningText) {
                warningText.textContent = `⚠️ Clears all ${count} ideas`;
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeEditModal();
        });

        // Initialize particles when page loads
        document.addEventListener('DOMContentLoaded', createParticles);
    </script>
</body>
</html>


 