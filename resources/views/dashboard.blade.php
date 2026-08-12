<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEON // CODEX TERMINAL</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600;700&family=Share+Tech+Mono&display=swap');
    </style>
</head>
<body>
    <!-- Matrix Background Effect -->
    <div class="matrix-bg"></div>

    <!-- Cyber Grid Overlay -->
    <div class="cyber-grid"></div>

    <!-- Neon Scan Lines -->
    <div class="scanlines"></div>

    <!-- Floating Particles -->
    <div class="particles-container"></div>

    <!-- Main Container -->
    <div class="cyber-container">
        <!-- Top Navigation -->
        <nav class="cyber-nav">
            <div class="nav-left">
                <div class="logo-container">
                    <div class="neon-logo">
                        <span class="logo-text">NEON // CODEX</span>
                        <span class="logo-glow"></span>
                        <span class="logo-line"></span>
                    </div>
                    <div class="version-tag">v2.5.0</div>
                </div>

                <div class="nav-links">
                    <a href="{{ route('dashboard') }}" class="nav-link active">
                        <i class="fas fa-home"></i>
                        <span>DASHBOARD</span>
                        <div class="nav-indicator"></div>
                    </a>
                    <a href="{{ route('ops-board') }}" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>OPS BOARD</span>
                        <div class="nav-indicator"></div>
                    </a>
                    <a href="{{ url('/datavault') }}" class="nav-link">
                        <i class="fas fa-database"></i>
                        <span>DATA VAULT</span>
                        <div class="nav-indicator"></div>
                    </a>
                    <a href="{{ route('idea-forge.index') }}" class="nav-link">
                        <i class="fas fa-lightbulb"></i>
                        <span>IDEA FORGE</span>
                        <div class="nav-indicator"></div>
                    </a>
                    <a href="{{ route('game.center') }}" class="nav-link">
                        <i class="fas fa-gamepad"></i>
                        <span>MINI GAMES</span>
                        <div class="nav-indicator"></div>
                    </a>
                </div>
            </div>

            <div class="nav-right">
                <div class="system-info">
                    <div class="info-item">
                        <span class="info-label">STATUS</span>
                        <span class="info-value online">OPERATIONAL</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NODE</span>
                        <span class="info-value">NC-{{ rand(1,12) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">TIME</span>
                        <span class="info-value" id="live-clock">{{ date('H:i:s') }}</span>
                    </div>
                </div>

                <div class="user-profile" id="profileTrigger">
                    <div class="profile-avatar">
                        <div class="avatar-glow"></div>
                        <i class="fas fa-user-secret"></i>
                    </div>
                    <div class="profile-details">
                        <span class="profile-name">{{ $user->cyber_nickname }}</span>
                        <span class="profile-role">
                            @if($user->crewMember)
                                <span class="role-tag">{{ strtoupper($user->crewMember->role) }}</span>
                            @else
                                <span class="role-tag unassigned">UNASSIGNED</span>
                            @endif
                        </span>
                    </div>
                    <div class="profile-dropdown">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>

                <button class="logout-btn" onclick="window.location.href='{{ route('logout') }}'">
                    <i class="fas fa-power-off"></i>
                    <span class="logout-text">LOG OUT</span>
                </button>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="cyber-hero">
            <div class="hero-left">
                <div class="hero-content">
                    <div class="welcome-greeting">
                        <span class="greeting-text">> CONNECTION ESTABLISHED</span>
                        <h1 class="hero-title">
                            <span class="title-line">WELCOME TO THE</span>
                            <span class="title-highlight">CODEX</span>
                            <span class="title-line">TERMINAL</span>
                        </h1>
                        <div class="typewriter-text">
                            <p>> Access Level: <span class="access-level">{{ strtoupper($accessLevel) }}</span></p>
                            <p>> User Identity: <span class="user-identity">{{ strtoupper($user->cyber_nickname) }}</span></p>
                            <p>> Neural Interface: <span class="status-active">SYNCHRONIZED</span></p>
                        </div>
                    </div>

                    <div class="hero-stats">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-value">24/7</span>
                                <span class="stat-label">UPTIME</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-value">AES-256</span>
                                <span class="stat-label">ENCRYPTION</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <div class="stat-content">
                                <span class="stat-value">{{ rand(99, 100) }}%</span>
                                <span class="stat-label">SYSTEM INTEGRITY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <div class="cyber-avatar">
                    <div class="avatar-frame">
                        <div class="avatar-glow-ring"></div>
                        <div class="avatar-image">
                            <div class="avatar-content">
                                <i class="fas fa-user-astronaut"></i>
                                <div class="avatar-pulse"></div>
                            </div>
                        </div>
                        <div class="avatar-info">
                            <h3>{{ $user->cyber_nickname }}</h3>
                            <p>OPERATOR {{ rand(1000, 9999) }}</p>
                        </div>
                    </div>
                    <div class="avatar-stats">
                        <div class="stat-line">
                            <span class="line-label">MISSION READY</span>
                            <span class="line-value"><span class="line-fill ready"></span> 100%</span>
                        </div>
                        <div class="stat-line">
                            <span class="line-label">SYNC RATE</span>
                            <span class="line-value"><span class="line-fill sync"></span> {{ rand(85, 99) }}%</span>
                        </div>
                        <div class="stat-line">
                            <span class="line-label">NEURAL LINK</span>
                            <span class="line-value"><span class="line-fill neural"></span> {{ rand(90, 100) }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="cyber-features">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="title-glow">CORE MODULES</span>
                </h2>
                <p class="section-subtitle">> Select your operational module for mission execution</p>
            </div>

            <div class="features-grid">
                <a href="{{ route('ops-board') }}" class="feature-card ops-module">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-badge">LIVE</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">OPS BOARD</h3>
                        <p class="card-desc">Real-time mission coordination and team management with live updates</p>
                        <div class="card-stats">
                            <span><i class="fas fa-broadcast-tower"></i> Active: {{ rand(3, 12) }}</span>
                            <span><i class="fas fa-clock"></i> Updated: Just now</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">TEAM ACCESS</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>

                <a href="{{ url('/datavault') }}" class="feature-card vault-module">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="card-badge">SECURE</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">DATA VAULT</h3>
                        <p class="card-desc">Encrypted storage with neural key access. Upload, secure, and share critical intel</p>
                        <div class="card-stats">
                            <span><i class="fas fa-shield-alt"></i> AES-256</span>
                            <span><i class="fas fa-lock"></i> Quantum Locked</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">RESTRICTED</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>

                <a href="{{ route('idea-forge.index') }}" class="feature-card forge-module">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="card-badge">CREATIVE</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">IDEA FORGE</h3>
                        <p class="card-desc">Collective intelligence hub for brainstorming, voting, and innovation</p>
                        <div class="card-stats">
                            <span><i class="fas fa-fire"></i> Hot Ideas: {{ rand(5, 20) }}</span>
                            <span><i class="fas fa-vote-yea"></i> Votes Today: {{ rand(10, 50) }}</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">COMMUNITY</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>

                <a href="{{ route('game.center') }}" class="feature-card game-module">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <div class="card-badge">FUN</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">MINI GAMES</h3>
                        <p class="card-desc">Brain-break games to boost creativity and team bonding. Memory challenges, drawing games, and word puzzles.</p>
                        <div class="card-stats">
                            <span><i class="fas fa-brain"></i> Memory Game</span>
                            <span><i class="fas fa-paint-brush"></i> Skribbl</span>
                            <span><i class="fas fa-code"></i> Codenames</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">ENTERTAINMENT</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>
        </section>

        <!-- About Section -->
        <section class="cyber-about">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="title-glow">ABOUT CODEX</span>
                </h2>
                <p class="section-subtitle">> Your ultimate collaborative workspace for academic excellence</p>
            </div>

            <div class="about-grid">
                <!-- Mission Card -->
                <div class="about-card mission-card">
                    <div class="about-glow"></div>
                    <h3 class="about-title">> OUR VISION</h3>
                    <p class="about-text">
                        CODEX is a cutting-edge digital workspace designed specifically for students to collaborate, innovate, and excel together. We bridge the gap between individual learning and team success by providing powerful tools for seamless academic collaboration.
                    </p>

                    <div class="about-features">
                        <span><i class="fas fa-users"></i> Real-time Team Collaboration</span>
                        <span><i class="fas fa-brain"></i> Collective Knowledge Building</span>
                        <span><i class="fas fa-project-diagram"></i> Project-Based Learning</span>
                        <span><i class="fas fa-graduation-cap"></i> Academic Excellence Focus</span>
                    </div>

                    <div class="student-stats" style="margin-top: 25px; display: flex; gap: 20px; flex-wrap: wrap;">
                        <div class="stat-badge" style="background: rgba(0, 255, 255, 0.1); padding: 8px 16px; border-radius: 10px; border: 1px solid var(--neon-cyan);">
                            <span style="color: var(--neon-cyan); font-family: 'Share Tech Mono', monospace;">Study Groups: {{ rand(50, 200) }}+</span>
                        </div>
                        <div class="stat-badge" style="background: rgba(255, 0, 255, 0.1); padding: 8px 16px; border-radius: 10px; border: 1px solid var(--neon-pink);">
                            <span style="color: var(--neon-pink); font-family: 'Share Tech Mono', monospace;">Active Projects: {{ rand(100, 500) }}+</span>
                        </div>
                    </div>
                </div>

                <!-- Technology Card -->
                <div class="about-card tech-card">
                    <div class="about-glow"></div>
                    <h3 class="about-title">> STUDENT TOOLS</h3>
                    <p class="about-text" style="margin-bottom: 25px;">
                        Designed with student needs in mind - from group projects to study sessions and team building, our platform provides everything you need for successful collaboration and productive breaks.
                    </p>

                    <div class="tech-grid">
                        <div class="tech-item">
                            <i class="fas fa-comments"></i>
                            <span>Group Discussion</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-file-alt"></i>
                            <span>Project Docs</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-tasks"></i>
                            <span>Task Management</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Study Scheduling</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-share-alt"></i>
                            <span>File Sharing</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-video"></i>
                            <span>Virtual Meetings</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-chart-line"></i>
                            <span>Progress Tracking</span>
                        </div>
                        <div class="tech-item">
                            <i class="fas fa-gamepad"></i>
                            <span>Team Games</span>
                        </div>
                    </div>

                    <div class="tech-stats">
                        <div class="tech-stat">
                            <span class="stat-number">{{ rand(500, 2000) }}+</span>
                            <span class="stat-label">Students</span>
                        </div>
                        <div class="tech-stat">
                            <span class="stat-number">99.9%</span>
                            <span class="stat-label">Uptime</span>
                        </div>
                        <div class="tech-stat">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Support</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Game Center Section -->
            <div class="about-card game-center-section" style="margin-top: 40px; background: rgba(20, 20, 30, 0.8); border-radius: 20px; padding: 30px; border: 1px solid rgba(255, 165, 0, 0.3); position: relative;">
                <div class="about-glow" style="background: linear-gradient(90deg, #ff8c00, #ffd700);"></div>
                <h3 class="about-title" style="color: #ff8c00;">> GAME CENTER</h3>
                <p class="about-text" style="margin-bottom: 25px;">
                    Boost team morale and creativity with our integrated mini-games. Perfect for study breaks, team building, and sparking innovative thinking. Research shows that strategic breaks improve focus and productivity by up to 40%.
                </p>
                
                <div class="game-features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 30px;">
                    <div class="game-feature" style="background: rgba(255, 140, 0, 0.1); padding: 20px; border-radius: 12px; border: 1px solid rgba(255, 140, 0, 0.3);">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #ff8c00, #ffd700); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h4 style="color: #ffd700; font-family: 'Orbitron', monospace;">MEMORY GAME</h4>
                        </div>
                        <p style="color: var(--text-secondary); line-height: 1.5;">
                            Test and improve your memory with matching card challenges. Perfect for cognitive training and quick mental breaks between study sessions. Enhances concentration and pattern recognition.
                        </p>
                    </div>
                    
                    <div class="game-feature" style="background: rgba(0, 255, 255, 0.1); padding: 20px; border-radius: 12px; border: 1px solid rgba(0, 255, 255, 0.3);">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-green)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-paint-brush"></i>
                            </div>
                            <h4 style="color: var(--neon-cyan); font-family: 'Orbitron', monospace;">SKRIBBL</h4>
                        </div>
                        <p style="color: var(--text-secondary); line-height: 1.5;">
                            Collaborative drawing and guessing game. Enhance creativity, communication skills, and visual thinking with fun drawing challenges. Perfect for ice-breaking sessions.
                        </p>
                    </div>
                    
                    <div class="game-feature" style="background: rgba(255, 0, 255, 0.1); padding: 20px; border-radius: 12px; border: 1px solid rgba(255, 0, 255, 0.3);">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--neon-pink), #ff8c00); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-code"></i>
                            </div>
                            <h4 style="color: var(--neon-pink); font-family: 'Orbitron', monospace;">CODENAMES</h4>
                        </div>
                        <p style="color: var(--text-secondary); line-height: 1.5;">
                            Word association game that challenges vocabulary and teamwork. Perfect for developing communication, strategic thinking, and problem-solving skills in a competitive format.
                        </p>
                    </div>
                </div>
                
                <div class="game-stats" style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
                    <div class="game-stat" style="text-align: center;">
                        <span style="display: block; font-size: 2rem; font-weight: bold; color: #ff8c00;">{{ rand(100, 500) }}+</span>
                        <span style="color: var(--text-secondary);">Games Played</span>
                    </div>
                    <div class="game-stat" style="text-align: center;">
                        <span style="display: block; font-size: 2rem; font-weight: bold; color: var(--neon-cyan);">{{ rand(85, 95) }}%</span>
                        <span style="color: var(--text-secondary);">Enjoyment Rate</span>
                    </div>
                    <div class="game-stat" style="text-align: center;">
                        <span style="display: block; font-size: 2rem; font-weight: bold; color: var(--neon-green);">{{ rand(15, 40) }}min</span>
                        <span style="color: var(--text-secondary);">Avg Play Time</span>
                    </div>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="features-grid" style="margin-top: 40px;">
                <div class="feature-card student-feature">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="card-badge" style="background: var(--neon-green);">STUDENT</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">GROUP PROJECTS</h3>
                        <p class="card-desc">Collaborate effortlessly on assignments and research papers with real-time editing, version control, and team communication tools.</p>
                        <div class="card-stats">
                            <span><i class="fas fa-clock"></i> Live Updates</span>
                            <span><i class="fas fa-sync-alt"></i> Auto-Sync</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">ACADEMIC</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <div class="feature-card study-feature">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="card-badge" style="background: var(--neon-cyan);">STUDY</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">STUDY GROUPS</h3>
                        <p class="card-desc">Create virtual study groups, share notes, schedule sessions, and track progress together for better learning outcomes.</p>
                        <div class="card-stats">
                            <span><i class="fas fa-users"></i> Team Learning</span>
                            <span><i class="fas fa-brain"></i> Knowledge Share</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">COLLAB</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <div class="feature-card idea-feature">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="card-badge" style="background: var(--neon-yellow); color: black;">IDEAS</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">IDEA BRAINSTORMING</h3>
                        <p class="card-desc">Submit, discuss, and vote on project ideas. Perfect for capstone projects, research topics, and innovation challenges.</p>
                        <div class="card-stats">
                            <span><i class="fas fa-vote-yea"></i> Voting System</span>
                            <span><i class="fas fa-comments"></i> Discussion</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">CREATIVE</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

                <div class="feature-card game-feature">
                    <div class="card-glow"></div>
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <div class="card-badge" style="background: #ff8c00;">GAMES</div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">GAME CENTER</h3>
                        <p class="card-desc">Brain break games for team bonding and creative thinking. Memory, drawing, and word games to refresh your mind between study sessions.</p>
                        <div class="card-stats">
                            <span><i class="fas fa-brain"></i> Cognitive Boost</span>
                            <span><i class="fas fa-users"></i> Team Building</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <span class="access-tag">FUN</span>
                        <div class="enter-btn">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Testimonials -->
            <div class="testimonials" style="margin-top: 50px;">
                <div class="section-header">
                    <h3 class="section-title" style="font-size: 2rem;">
                        <span class="title-glow">WHAT STUDENTS SAY</span>
                    </h3>
                    <p class="section-subtitle">> Hear from students who transformed their academic journey</p>
                </div>

                <div class="testimonial-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 30px;">
                    <div class="testimonial-card" style="background: rgba(20, 20, 30, 0.7); padding: 25px; border-radius: 15px; border: 1px solid rgba(0, 255, 255, 0.2); position: relative;">
                        <div class="quote-icon" style="color: var(--neon-pink); font-size: 1.5rem; margin-bottom: 15px;">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text" style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 20px;">
                            "CODEX revolutionized how my study group collaborates. We went from messy email chains to organized project boards overnight."
                        </p>
                        <div class="student-info" style="display: flex; align-items: center; gap: 15px;">
                            <div class="student-avatar" style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--neon-pink), var(--neon-cyan)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4 style="color: var(--neon-cyan); margin-bottom: 2px;">Alex Chen</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary);">Computer Science Major</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card" style="background: rgba(20, 20, 30, 0.7); padding: 25px; border-radius: 15px; border: 1px solid rgba(0, 255, 255, 0.2); position: relative;">
                        <div class="quote-icon" style="color: var(--neon-pink); font-size: 1.5rem; margin-bottom: 15px;">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text" style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 20px;">
                            "The Idea Forge helped our team select the perfect capstone project. The voting system made decision-making democratic and efficient."
                        </p>
                        <div class="student-info" style="display: flex; align-items: center; gap: 15px;">
                            <div class="student-avatar" style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--neon-pink), var(--neon-cyan)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4 style="color: var(--neon-cyan); margin-bottom: 2px;">Maria Rodriguez</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary);">Engineering Student</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card" style="background: rgba(20, 20, 30, 0.7); padding: 25px; border-radius: 15px; border: 1px solid rgba(255, 140, 0, 0.2); position: relative;">
                        <div class="quote-icon" style="color: #ff8c00; font-size: 1.5rem; margin-bottom: 15px;">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text" style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 20px;">
                            "The game breaks are perfect for study sessions! We use the Memory Game to refresh our minds between chapters. It's amazing how a 10-minute game can boost focus."
                        </p>
                        <div class="student-info" style="display: flex; align-items: center; gap: 15px;">
                            <div class="student-avatar" style="width: 40px; height: 40px; background: linear-gradient(45deg, #ff8c00, var(--neon-cyan)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4 style="color: #ff8c00; margin-bottom: 2px;">Jordan Lee</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary);">Psychology Major</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card" style="background: rgba(20, 20, 30, 0.7); padding: 25px; border-radius: 15px; border: 1px solid rgba(0, 255, 255, 0.2); position: relative;">
                        <div class="quote-icon" style="color: var(--neon-pink); font-size: 1.5rem; margin-bottom: 15px;">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text" style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 20px;">
                            "As an international student, this platform made remote collaboration with my team seamless. The real-time features are game-changing."
                        </p>
                        <div class="student-info" style="display: flex; align-items: center; gap: 15px;">
                            <div class="student-avatar" style="width: 40px; height: 40px; background: linear-gradient(45deg, var(--neon-pink), var(--neon-cyan)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4 style="color: var(--neon-cyan); margin-bottom: 2px;">David Kim</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary);">Business Analytics</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="cta-section" style="margin-top: 60px; text-align: center; padding: 40px; background: linear-gradient(135deg, rgba(255, 140, 0, 0.1), rgba(255, 0, 255, 0.1)); border-radius: 20px; border: 1px solid #ff8c00;">
                <h3 style="font-family: 'Orbitron', monospace; font-size: 2rem; color: #ff8c00; margin-bottom: 15px;">
                    READY TO LEVEL UP YOUR COLLABORATION?
                </h3>
                <p style="color: var(--text-secondary); font-size: 1.2rem; margin-bottom: 30px; max-width: 800px; margin-left: auto; margin-right: auto;">
                    Join thousands of students who are already achieving more together. From serious projects to fun game breaks, we've got you covered.
                </p>
                <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                    <button onclick="window.location.href='{{ route('game.center') }}'" style="background: linear-gradient(45deg, #ff8c00, var(--neon-cyan)); border: none; padding: 15px 30px; border-radius: 10px; color: white; font-family: 'Exo 2', sans-serif; font-weight: bold; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-gamepad"></i>
                        EXPLORE GAMES
                    </button>
                    <button style="background: linear-gradient(45deg, var(--neon-pink), var(--neon-cyan)); border: none; padding: 15px 30px; border-radius: 10px; color: white; font-family: 'Exo 2', sans-serif; font-weight: bold; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-rocket"></i>
                        GET STARTED FREE
                    </button>
                    <button style="background: transparent; border: 2px solid var(--neon-green); padding: 15px 30px; border-radius: 10px; color: var(--neon-green); font-family: 'Exo 2', sans-serif; font-weight: bold; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-play-circle"></i>
                        WATCH DEMO
                    </button>
                </div>
            </div>
        </section>

        <!-- System Footer -->
        <footer class="cyber-footer">
            <div class="footer-left">
                <div class="footer-logo">
                    <span class="logo-mini">N//C</span>
                    <span class="logo-text">CODEX NETWORK</span>
                </div>
                <div class="footer-info">
                    <span>Night City Server {{ rand(1, 12) }} // Latency: {{ rand(5, 45) }}ms</span>
                    <span>© 2024 Neural Operations Division. All connections logged.</span>
                </div>
            </div>
            <div class="footer-right">
                <div class="system-monitor">
                    <div class="monitor-item">
                        <span class="monitor-label">CPU</span>
                        <div class="monitor-bar">
                            <div class="bar-fill cpu-fill"></div>
                        </div>
                        <span class="monitor-value">{{ rand(20, 80) }}%</span>
                    </div>
                    <div class="monitor-item">
                        <span class="monitor-label">RAM</span>
                        <div class="monitor-bar">
                            <div class="bar-fill ram-fill"></div>
                        </div>
                        <span class="monitor-value">{{ rand(40, 90) }}%</span>
                    </div>
                    <div class="monitor-item">
                        <span class="monitor-label">NET</span>
                        <div class="monitor-bar">
                            <div class="bar-fill net-fill"></div>
                        </div>
                        <span class="monitor-value">{{ rand(2, 8) }}Gb/s</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Audio Player (Minimal) -->
    <div class="cyber-audio-player">
        <button class="audio-toggle" id="audioToggle">
            <i class="fas fa-music"></i>
        </button>
        <audio id="bgAudio" loop>
            <source src="{{ asset('audio/EjenAli.mp3') }}" type="audio/mpeg">
        </audio>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Live Clock
            function updateClock() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', {
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                document.getElementById('live-clock').textContent = timeString;
            }
            setInterval(updateClock, 1000);
            updateClock();

            // Audio Player
            const audio = document.getElementById('bgAudio');
            const audioToggle = document.getElementById('audioToggle');

            audioToggle.addEventListener('click', function() {
                if (audio.paused) {
                    audio.play();
                    audioToggle.innerHTML = '<i class="fas fa-volume-up"></i>';
                    audioToggle.classList.add('playing');
                } else {
                    audio.pause();
                    audioToggle.innerHTML = '<i class="fas fa-music"></i>';
                    audioToggle.classList.remove('playing');
                }
            });

            // Auto-unmute on first interaction
            document.addEventListener('click', function initAudio() {
                audio.muted = false;
                document.removeEventListener('click', initAudio);
            }, { once: true });

            // Profile Popup
            const profileTrigger = document.getElementById('profileTrigger');

            profileTrigger.addEventListener('click', async function() {
                try {
                    const response = await fetch("{{ route('profile.get') }}", {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        credentials: 'include'
                    });

                    if (response.ok) {
                        const profile = await response.json();

                        Swal.fire({
                            title: 'NEURAL PROFILE SCAN',
                            html: `
                                <div class="cyber-profile-modal">
                                    <div class="profile-header">
                                        <div class="profile-avatar-large">
                                            <i class="fas fa-user-secret"></i>
                                            <div class="profile-glow"></div>
                                        </div>
                                        <div class="profile-info">
                                            <h3>${profile.real_name}</h3>
                                            <p class="cyber-handle">@${profile.cyber_nickname}</p>
                                        </div>
                                    </div>
                                    <div class="profile-stats">
                                        <div class="stat">
                                            <span class="stat-label">ROLE</span>
                                            <span class="stat-value">${profile.role}</span>
                                        </div>
                                        <div class="stat">
                                            <span class="stat-label">TEAM</span>
                                            <span class="stat-value">${profile.team}</span>
                                        </div>
                                        <div class="stat">
                                            <span class="stat-label">ACCESS</span>
                                            <span class="stat-value access-${profile.access_level.toLowerCase()}">${profile.access_level}</span>
                                        </div>
                                        <div class="stat">
                                            <span class="stat-label">JOINED</span>
                                            <span class="stat-value">${profile.joined_at}</span>
                                        </div>
                                    </div>
                                    <div class="profile-skills">
                                        <h4>CORE COMPETENCIES</h4>
                                        <div class="skills">
                                            ${profile.skills.map(skill =>
                                                `<span class="skill-tag">${skill}</span>`
                                            ).join('')}
                                        </div>
                                    </div>
                                </div>
                            `,
                            width: 600,
                            background: 'linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%)',
                            color: '#fff',
                            showConfirmButton: false,
                            showCloseButton: true,
                            customClass: {
                                popup: 'cyber-swal',
                                closeButton: 'cyber-close-btn'
                            }
                        });
                    }
                } catch (error) {
                    console.error('Profile error:', error);
                    Swal.fire('Error', 'Failed to load profile', 'error');
                }
            });

            // Animated particles
            function createParticles() {
                const container = document.querySelector('.particles-container');
                const colors = ['#ff00ff', '#00ffff', '#ffff00', '#ff0000', '#00ff00'];

                for (let i = 0; i < 20; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    particle.style.left = `${Math.random() * 100}%`;
                    particle.style.top = `${Math.random() * 100}%`;
                    particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    particle.style.animationDuration = `${Math.random() * 10 + 10}s`;
                    particle.style.animationDelay = `${Math.random() * 5}s`;
                    container.appendChild(particle);
                }
            }

            createParticles();

            // Animated system monitors
            function animateMonitors() {
                const fills = document.querySelectorAll('.bar-fill');
                fills.forEach(fill => {
                    const random = Math.random() * 80 + 20;
                    fill.style.width = `${random}%`;
                });
            }

            setInterval(animateMonitors, 3000);
            animateMonitors();

            // Hover effects for cards
            const cards = document.querySelectorAll('.feature-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    const glow = card.querySelector('.card-glow');
                    glow.style.opacity = '1';
                });

                card.addEventListener('mouseleave', () => {
                    const glow = card.querySelector('.card-glow');
                    glow.style.opacity = '0';
                });
            });
        });
    </script>
</body>
</html>