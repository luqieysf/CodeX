{{-- resources/views/teamAssign.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CODEX // Crew Assignment</title>
    <link rel="stylesheet" href="{{ asset('css/teamAssign.css') }}">
</head>
<body>
    <div class="data-stream" id="dataStream"></div>
    
    <div class="container">
        <!-- User Panel -->
        <div class="panel user-panel">
            <div class="header">
                <h2 class="title">OPERATIVE PROFILE</h2>
                <div style="color: rgba(0, 240, 255, 0.7); font-size: 0.9rem;">
                    ID: CODEX-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            <div class="user-info">
                <div class="info-line">
                    <span class="info-label">REAL NAME:</span>
                    <span class="info-value">{{ $user->real_name }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">CYBER HANDLE:</span>
                    <span class="info-value">{{ $user->cyber_nickname }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">STATUS:</span>
                    <span class="info-value">
                        <span class="status-led status-inactive"></span>
                        UNASSIGNED
                    </span>
                </div>
                <div class="info-line">
                    <span class="info-label">REGISTRATION:</span>
                    <span class="info-value">{{ $user->created_at->format('Y-m-d') }}</span>
                </div>
            </div>

            <div class="teams-list">
                <h3 style="color: #9d00ff; margin-bottom: 1rem; text-transform: uppercase;">
                    ACTIVE CREWS
                </h3>
                @foreach($teams as $team)
                    <div class="team-card">
                        <div class="team-header">
                            <span class="team-name">{{ $team->name }}</span>
                            <span class="team-tag">{{ $team->tag }}</span>
                        </div>
                        <div style="color: rgba(0, 240, 255, 0.7); font-size: 0.9rem;">
                            Members: {{ $team->members->count() }} / Leader: {{ $team->leader->cyber_nickname ?? 'N/A' }}
                        </div>
                        <div class="team-members">
                            @foreach($team->members as $member)
                                <span style="color: @{{ $member->role == 'leader' ? '#00ff41' : '#ff6b00' }}">
                                    {{ $member->user->cyber_nickname }} ({{ $member->role }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('home') }}" class="back-link">
                ← Return to Main Terminal
            </a>
        </div>

        <!-- Assignment Panel -->
        <div class="panel assignment-panel">
            <div class="header">
                <h2 class="title">CREW ASSIGNMENT</h2>
                <div style="color: rgba(157, 0, 255, 0.7); font-size: 0.9rem;">
                    Select your role in the network
                </div>
            </div>

            <form action="{{ route('assign.role') }}" method="POST" id="assignmentForm">
                @csrf
                
                <div class="role-selection">
                    <h3 style="color: #00f0ff; margin-bottom: 1rem;">SELECT SPECIALIZATION</h3>
                    <div class="role-grid">
                        @foreach([
                            'leader' => ['👑', 'Leader', 'Command unit, creates teams'],
                            'strategist' => ['🧠', 'Strategist', 'Tactical planning & analysis'],
                            'scout' => ['🦅', 'Scout', 'Reconnaissance & intelligence'],
                            'hacker' => ['💻', 'Hacker', 'System intrusion & security'],
                            'enforcer' => ['⚡', 'Enforcer', 'Combat & protection'],
                            'fixer' => ['🔧', 'Fixer', 'Logistics & negotiations']
                        ] as $role => $details)
                            <label class="role-option">
                                <input type="radio" name="role" value="{{ $role }}" 
                                       onchange="toggleRoleOptions('{{ $role }}')">
                                <span class="role-icon">{{ $details[0] }}</span>
                                <span class="role-name">{{ $details[1] }}</span>
                                <span class="role-desc">{{ $details[2] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Leader Options (Hidden by default) -->
                <div id="leaderOptions" class="dynamic-section hidden">
                    <h3 style="color: #00ff41; margin-bottom: 1rem;">CREATE NEW CREW</h3>
                    <div class="team-form">
                        <div class="form-row">
                            <div>
                                <label style="color: #9d00ff; display: block; margin-bottom: 0.5rem;">
                                    CREW NAME
                                </label>
                                <input type="text" name="team_name" class="input-field" 
                                       placeholder="e.g., Neon Nomads">
                            </div>
                            <div>
                                <label style="color: #9d00ff; display: block; margin-bottom: 0.5rem;">
                                    CREW TAG
                                </label>
                                <input type="text" name="team_tag" class="input-field" 
                                       placeholder="e.g., NN-7">
                            </div>
                        </div>
                        <div>
                            <label style="color: #9d00ff; display: block; margin-bottom: 0.5rem;">
                                CREW MOTTO (Optional)
                            </label>
                            <input type="text" name="team_motto" class="input-field" 
                                   placeholder="e.g., Ghost in the Machine">
                        </div>
                    </div>
                </div>

                <!-- Member Options (Hidden by default) -->
                <div id="memberOptions" class="dynamic-section hidden">
                    <h3 style="color: #ff6b00; margin-bottom: 1rem;">JOIN EXISTING CREW</h3>
                    <div class="team-selection">
                        <label style="color: #9d00ff; display: block; margin-bottom: 0.5rem;">
                            SELECT CREW
                        </label>
                        <select name="team_id" class="select-field" required>
                            <option value="">-- Choose a crew --</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">
                                    {{ $team->tag }} - {{ $team->name }} 
                                    ({{ $team->members->count() }} members)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Dynamic Action Buttons -->
                <div class="action-buttons">
                    <button type="submit" id="manageTeamBtn" class="action-button manage-team hidden">
                        🚀 CREATE & MANAGE TEAM
                    </button>
                    <button type="submit" id="joinTeamBtn" class="action-button join-team hidden">
                        🔗 JOIN SELECTED TEAM
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Create data stream effect
        function createDataStream() {
            const stream = document.getElementById('dataStream');
            const chars = '01';
            
            for (let i = 0; i < 50; i++) {
                const bit = document.createElement('div');
                bit.className = 'data-bit';
                bit.textContent = chars[Math.floor(Math.random() * chars.length)];
                bit.style.left = Math.random() * 100 + 'vw';
                bit.style.animationDuration = (Math.random() * 5 + 3) + 's';
                bit.style.animationDelay = Math.random() * 2 + 's';
                bit.style.opacity = Math.random() * 0.5 + 0.1;
                stream.appendChild(bit);
            }
        }

        // Toggle role-specific options
        function toggleRoleOptions(role) {
            const leaderOptions = document.getElementById('leaderOptions');
            const memberOptions = document.getElementById('memberOptions');
            const manageBtn = document.getElementById('manageTeamBtn');
            const joinBtn = document.getElementById('joinTeamBtn');
            
            // Remove selected class from all options
            document.querySelectorAll('.role-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to current option
            event.target.closest('.role-option').classList.add('selected');
            
            // Show/hide sections based on role
            if (role === 'leader') {
                leaderOptions.classList.remove('hidden');
                memberOptions.classList.add('hidden');
                manageBtn.classList.remove('hidden');
                joinBtn.classList.add('hidden');
                
                // Make team fields required for leader
                document.querySelectorAll('#leaderOptions input').forEach(input => {
                    if (input.name === 'team_name' || input.name === 'team_tag') {
                        input.required = true;
                    }
                });
                document.querySelector('select[name="team_id"]').required = false;
            } else {
                leaderOptions.classList.add('hidden');
                memberOptions.classList.remove('hidden');
                manageBtn.classList.add('hidden');
                joinBtn.classList.remove('hidden');
                
                // Make select required for members
                document.querySelector('select[name="team_id"]').required = true;
                document.querySelectorAll('#leaderOptions input').forEach(input => {
                    input.required = false;
                });
            }
        }

        // Initialize data stream
        document.addEventListener('DOMContentLoaded', function() {
            createDataStream();
            
            // Add glitch effect to data bits
            setInterval(() => {
                document.querySelectorAll('.data-bit').forEach(bit => {
                    if (Math.random() > 0.95) {
                        bit.style.transform = `translate(${Math.random() * 10 - 5}px, ${Math.random() * 10 - 5}px)`;
                        setTimeout(() => {
                            bit.style.transform = '';
                        }, 100);
                    }
                });
            }, 100);
        });
    </script>
</body>
</html>