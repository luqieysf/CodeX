{{-- resources/views/opsboard.blade.php --}}
@extends('layouts.app')


@section('content')

@php
// Ensure CSRF token is available
$csrfToken = csrf_token();
@endphp

<script>
// Make CSRF token globally available
window.csrfToken = '{{ $csrfToken }}';
</script>

<div class="ops-board-container">
    {{-- rest of your code --}}
<div class="ops-board-container">

    {{-- ========== HEADER SECTION ========== --}}
    <div class="header-container">
        <div class="matrix-grid"></div>
        <div class="header-content">
            <h1 class="header-title">
                <span class="title-text">OPS BOARD</span>
                <span class="glitch-layer" aria-hidden="true">OPS BOARD</span>
                <span class="glitch-layer" aria-hidden="true">OPS BOARD</span>
            </h1>
            <div class="pulse-line"></div>
            <button id="add-mission-btn" class="terminal-btn">
                <span class="btn-command">$</span>
                <span class="btn-text">ADD_MISSION</span>
                <span class="btn-glow"></span>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- ========== STATS DASHBOARD ========== --}}
    <div class="stats-dashboard">
        {{-- Corner Borders --}}
        <div class="hud-border top-left"></div>
        <div class="hud-border top-right"></div>
        <div class="hud-border bottom-left"></div>
        <div class="hud-border bottom-right"></div>

        {{-- Header --}}
        <div class="hud-header">
            <div class="hud-title-container">
                <h2 class="hud-title">
                    <span class="title-text">MISSION STATISTICS</span>
                    <span class="hud-glow"></span>
                </h2>
                <div class="live-indicator">
                    <span class="live-dot pulsing"></span>
                    <span class="live-text">LIVE FEED</span>
                    <span class="live-time">SYNC: {{ now()->format('H:i:s') }}</span>
                </div>
            </div>
            <div class="scan-bar">
                <div class="scan-progress"></div>
            </div>
        </div>

        {{-- Main Stats Grid --}}
        <div class="stats-grid">
            @php
                $statCards = [
                    ['id' => 'total', 'value' => $stats['total'], 'label' => 'TOTAL MISSIONS', 'icon' => '📋', 'class' => 'total-card'],
                    ['id' => 'todo', 'value' => $stats['todo'], 'label' => 'TO DO', 'icon' => '🕐', 'class' => 'todo-card'],
                    ['id' => 'in-progress', 'value' => $stats['in_progress'], 'label' => 'IN PROGRESS', 'icon' => '⚡', 'class' => 'progress-card'],
                    ['id' => 'done', 'value' => $stats['done'], 'label' => 'COMPLETED', 'icon' => '✅', 'class' => 'done-card'],
                    ['id' => 'completion', 'value' => $stats['completion_rate'] . '%', 'label' => 'COMPLETION RATE', 'icon' => '📈', 'class' => 'rate-card'],
                    ['id' => 'failed', 'value' => $stats['failed'], 'label' => 'FAILED', 'icon' => '❌', 'class' => 'failed-card']
                ];
            @endphp

            @foreach($statCards as $card)
            <div class="hud-stat-card {{ $card['class'] }}">
                <div class="hud-card-border"></div>
                <div class="card-content">
                    <div class="card-data">
                        <h3 id="stat-{{ $card['id'] }}" class="card-number" data-value="{{ $card['value'] }}">
                            {{ $card['value'] }}
                        </h3>
                        <p class="card-label">{{ $card['label'] }}</p>
                    </div>
                    <div class="card-icon">{{ $card['icon'] }}</div>
                </div>
                <div class="card-glow"></div>
            </div>
            @endforeach
        </div>

        {{-- Detailed Stats --}}
        <div class="detailed-stats">
            {{-- Threat Levels --}}
            <div class="hud-detail-card">
                <div class="detail-header">
                    <h4 class="detail-title">THREAT LEVELS</h4>
                    <span class="detail-icon">🛡️</span>
                </div>
                <div class="detail-list">
                    <div class="detail-item">
                        <div class="threat-indicator critical"></div>
                        <span class="detail-label">CRITICAL</span>
                        <span id="stat-critical" class="detail-value">{{ $stats['critical'] }}</span>
                    </div>
                    <div class="detail-item">
                        <div class="threat-indicator medium"></div>
                        <span class="detail-label">MEDIUM</span>
                        <span id="stat-medium" class="detail-value">{{ $stats['medium'] }}</span>
                    </div>
                    <div class="detail-item">
                        <div class="threat-indicator low"></div>
                        <span class="detail-label">LOW</span>
                        <span id="stat-low" class="detail-value">{{ $stats['low'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Deadlines --}}
            <div class="hud-detail-card">
                <div class="detail-header">
                    <h4 class="detail-title">DEADLINES</h4>
                    <span class="detail-icon">⏰</span>
                </div>
                <div class="detail-list">
                    <div class="detail-item">
                        <span class="deadline-icon overdue">🔥</span>
                        <span class="detail-label">OVERDUE</span>
                        <span id="stat-overdue" class="detail-value alarm">{{ $stats['overdue'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="deadline-icon today">📅</span>
                        <span class="detail-label">DUE TODAY</span>
                        <span id="stat-due-today" class="detail-value warning">{{ $stats['due_today'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="deadline-icon week">📆</span>
                        <span class="detail-label">THIS WEEK</span>
                        <span id="stat-due-week" class="detail-value">{{ $stats['due_this_week'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Status Distribution --}}
            <div class="hud-detail-card">
                <div class="detail-header">
                    <h4 class="detail-title">STATUS DISTRIBUTION</h4>
                    <span class="detail-icon">📊</span>
                </div>
                <div class="hud-chart-container">
                    @php
                        $total = $stats['total'] ?: 1;
                        $todoHeight = ($stats['todo'] / $total) * 100;
                        $progressHeight = ($stats['in_progress'] / $total) * 100;
                        $doneHeight = ($stats['done'] / $total) * 100;
                        $failedHeight = ($stats['failed'] / $total) * 100;
                    @endphp
                    <div class="hud-chart-bar">
                        <div id="chart-todo" class="chart-bar-fill" style="height:{{ $todoHeight }}px">
                            <span class="bar-value">{{ $stats['todo'] }}</span>
                        </div>
                        <small class="chart-label">TO DO</small>
                    </div>
                    <div class="hud-chart-bar">
                        <div id="chart-progress" class="chart-bar-fill" style="height:{{ $progressHeight }}px">
                            <span class="bar-value">{{ $stats['in_progress'] }}</span>
                        </div>
                        <small class="chart-label">IN PROG</small>
                    </div>
                    <div class="hud-chart-bar">
                        <div id="chart-done" class="chart-bar-fill" style="height:{{ $doneHeight }}px">
                            <span class="bar-value">{{ $stats['done'] }}</span>
                        </div>
                        <small class="chart-label">DONE</small>
                    </div>
                    <div class="hud-chart-bar">
                        <div id="chart-failed" class="chart-bar-fill" style="height:{{ $failedHeight }}px">
                            <span class="bar-value">{{ $stats['failed'] }}</span>
                        </div>
                        <small class="chart-label">FAILED</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ========== VIEW CONTROLS ========== --}}
    <div class="view-controls">
        <div class="view-toggle">
            <button id="kanban-btn" class="view-btn active">Kanban View</button>
            <button id="dashboard-btn" class="view-btn">Dashboard View</button>
        </div>
        <div class="status-filter">
            <label for="status-select">Filter by Status:</label>
            <select id="status-select">
                <option value="all">All Missions</option>
                <option value="To Do">To Do</option>
                <option value="In Progress">In Progress</option>
                <option value="Done">Done</option>
                <option value="Failed">Failed</option>
            </select>
        </div>
    </div>

    {{-- ========== KANBAN VIEW ========== --}}
    <div id="kanban-view" class="ops-board-view active">
        <div class="kanban-columns">
            @php $statuses = ['To Do', 'In Progress', 'Done', 'Failed']; @endphp
            @foreach($statuses as $status)
            <div class="kanban-column" data-status="{{ $status }}">
                <h3>
                    {{ $status }}
                    <span class="count-badge" id="count-{{ str_replace(' ', '-', strtolower($status)) }}">
                        {{ $operations->where('status', $status)->count() }}
                    </span>
                </h3>
                <div class="cards-container drop-zone" data-status="{{ $status }}">
                    @foreach($operations->where('status', $status) as $operation)
                    <div class="operation-card draggable"
                         data-id="{{ $operation->id }}"
                         data-status="{{ $operation->status }}"
                         draggable="true">
                        <div class="card-header">
                            <h4>{{ $operation->name }}</h4>
                            <span class="threat-badge threat-{{ strtolower($operation->threat) }}">
                                {{ $operation->threat }}
                            </span>
                            <button class="delete-mission-btn" data-id="{{ $operation->id }}" title="Delete Mission">
                                     🗑️
                             </button>
                        </div>
                        <p class="objective">{{ $operation->objective }}</p>

                        @if($operation->roles && count($operation->roles) > 0)
                        <div class="roles">
                            @foreach($operation->roles as $role)
                            <span class="role-label">{{ $role }}</span>
                            @endforeach
                        </div>
                        @endif

                        <div class="deadline-countdown" data-deadline="{{ $operation->deadline }}">
                            <span class="deadline-text">
                                @if($operation->deadline)
                                    {{ $operation->deadline->format('M d, Y H:i') }}
                                @else
                                    No deadline
                                @endif
                            </span>
                            <div class="countdown-timer"></div>
                        </div>

                        <div class="card-footer">
                            <span class="status-badge {{ str_replace(' ', '-', $operation->status) }}">
                                {{ $operation->status }}
                            </span>
                            @if($operation->notes)
                            <button class="expand-notes-btn">Notes</button>
                            @endif
                        </div>

                        @if($operation->notes)
                        <div class="notes" style="display:none;">
                            <strong>Notes:</strong>
                            <p>{{ $operation->notes }}</p>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ========== DASHBOARD VIEW ========== --}}
    <div id="dashboard-view" class="ops-board-view">
        <div class="dashboard-grid">
            @foreach($operations as $operation)
            <div class="operation-card" data-id="{{ $operation->id }}" data-status="{{ $operation->status }}">
                <div class="card-header">
                    <h4>{{ $operation->name }}</h4>
                    <span class="threat-badge threat-{{ strtolower($operation->threat) }}">
                        {{ $operation->threat }}
                    </span>
                    <button class="delete-mission-btn" data-id="{{ $operation->id }}" title="Delete Mission">
                    🗑️
                    </button>
                </div>
                <p class="objective">{{ $operation->objective }}</p>

                @if($operation->roles && count($operation->roles) > 0)
                <div class="roles">
                    @foreach($operation->roles as $role)
                    <span class="role-label">{{ $role }}</span>
                    @endforeach
                </div>
                @endif

                <div class="deadline-countdown" data-deadline="{{ $operation->deadline }}">
                    <span class="deadline-text">
                        @if($operation->deadline)
                            {{ $operation->deadline->format('M d, Y H:i') }}
                        @else
                            No deadline
                        @endif
                    </span>
                    <div class="countdown-timer"></div>
                </div>

                <span class="status-badge {{ str_replace(' ', '-', $operation->status) }}">
                    {{ $operation->status }}
                </span>

                @if($operation->notes)
                <div class="notes">
                    <strong>Notes:</strong>
                    <p>{{ $operation->notes }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ========== ADD MISSION MODAL ========== --}}
<div id="add-mission-modal" class="cyber-modal">
    <div class="modal-scanlines"></div>
    <div class="modal-corner tl"></div>
    <div class="modal-corner tr"></div>
    <div class="modal-corner bl"></div>
    <div class="modal-corner br"></div>

    <div class="modal-terminal">
        <div class="terminal-header">
            <div class="header-connection">
                <span class="connector-dot"></span>
                <span class="connector-line"></span>
            </div>
            <h2 class="terminal-title">
                <span class="title-text">NEW MISSION PROTOCOL</span>
                <span class="title-cursor">█</span>
            </h2>
            <div class="header-connection">
                <span class="connector-line"></span>
                <span class="connector-dot"></span>
            </div>
        </div>

        <div class="data-transmission">
            <span class="tx-label">DATA INPUT:</span>
            <span class="tx-status active">ACTIVE</span>
            <div class="tx-pulse"></div>
        </div>

        {{-- Scrollable form container --}}
        <div class="modal-form-container">
            <form id="add-mission-form" action="{{ route('ops-board.store') }}" method="POST" class="terminal-form">
                @csrf

                <div class="form-grid">
                    {{-- Mission Name --}}
                    <div class="input-group">
                        <div class="input-header">
                            <span class="input-icon">▸</span>
                            <label class="input-label">MISSION_NAME</label>
                            <span class="input-required">*</span>
                        </div>
                        <input type="text" name="name" required class="terminal-input" placeholder="ENTER MISSION DESIGNATION">
                        <div class="input-glow"></div>
                    </div>

                    {{-- Objective --}}
                    <div class="input-group">
                        <div class="input-header">
                            <span class="input-icon">▸</span>
                            <label class="input-label">OBJECTIVE</label>
                        </div>
                        <textarea name="objective" rows="2" class="terminal-textarea" placeholder="DEFINE PRIMARY OBJECTIVES..."></textarea>
                        <div class="input-glow"></div>
                    </div>

                    {{-- Roles --}}
                    <div class="input-group">
                        <div class="input-header">
                            <span class="input-icon">▸</span>
                            <label class="input-label">ASSIGNED_ROLES</label>
                        </div>
                        <input type="text" name="roles" class="terminal-input" placeholder="COMMANDER, ANALYST, FIELD_AGENT">
                        <div class="input-helper">Separate with commas</div>
                        <div class="input-glow"></div>
                    </div>

                    {{-- Deadline & Threat --}}
                    <div class="form-row">
                        <div class="input-group">
                            <div class="input-header">
                                <span class="input-icon">⏰</span>
                                <label class="input-label">DEADLINE</label>
                            </div>
                            <input type="datetime-local" name="deadline" class="terminal-input">
                            <div class="input-glow"></div>
                        </div>

                        <div class="input-group">
                            <div class="input-header">
                                <span class="input-icon">⚠</span>
                                <label class="input-label">THREAT_LEVEL</label>
                            </div>
                            <select name="threat" class="terminal-select">
                                <option value="">-- SELECT LEVEL --</option>
                                <option value="Low">LOW</option>
                                <option value="Medium">MEDIUM</option>
                                <option value="Critical">CRITICAL</option>
                            </select>
                            <div class="input-glow"></div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="input-group">
                        <div class="input-header">
                            <span class="input-icon">🔄</span>
                            <label class="input-label">STATUS</label>
                        </div>
                        <select name="status" class="terminal-select">
                            <option value="To Do">TO_DO</option>
                            <option value="In Progress">IN_PROGRESS</option>
                            <option value="Done">COMPLETED</option>
                            <option value="Failed">FAILED</option>
                        </select>
                        <div class="input-glow"></div>
                    </div>

                    {{-- Notes --}}
                    <div class="input-group">
                        <div class="input-header">
                            <span class="input-icon">📝</span>
                            <label class="input-label">NOTES</label>
                        </div>
                        <textarea name="notes" rows="3" class="terminal-textarea" placeholder="ADDITIONAL INSTRUCTIONS OR INTELLIGENCE..."></textarea>
                        <div class="input-glow"></div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Form Actions (outside scroll area) --}}
        <div class="form-actions">
            <div class="action-glow"></div>
            <button type="submit" form="add-mission-form" class="terminal-btn execute-btn">
                <span class="btn-icon">⚡</span>
                <span class="btn-text">EXECUTE PROTOCOL</span>
                <span class="btn-pulse"></span>
            </button>
            <button type="button" id="close-modal-btn" class="terminal-btn cancel-btn">
                <span class="btn-icon">✕</span>
                <span class="btn-text">ABORT</span>
            </button>
        </div>

        <div class="terminal-footer">
            <div class="footer-scan">
                <div class="scan-light"></div>
            </div>
            <div class="footer-status">
                <span class="status-text">SYSTEM: OPERATIONAL</span>
            </div>
        </div>
</div>
</div>

{{-- ========== DELETE CONFIRMATION MODAL ========== --}}
<div id="delete-confirm-modal" class="cyber-modal">
    <div class="modal-scanlines"></div>
    <div class="modal-corner tl"></div>
    <div class="modal-corner tr"></div>
    <div class="modal-corner bl"></div>
    <div class="modal-corner br"></div>

    <div class="modal-terminal">
        <div class="terminal-header">
            <div class="header-connection">
                <span class="connector-dot"></span>
                <span class="connector-line"></span>
            </div>
            <h2 class="terminal-title">
                <span class="title-text">DELETE PROTOCOL</span>
                <span class="title-cursor">█</span>
            </h2>
            <div class="header-connection">
                <span class="connector-line"></span>
                <span class="connector-dot"></span>
            </div>
        </div>

        <div class="data-transmission warning">
            <span class="tx-label">WARNING:</span>
            <span class="tx-status danger">CRITICAL ACTION</span>
            <div class="tx-pulse danger"></div>
        </div>

        <div class="modal-content">
            <div class="warning-icon">
                ⚠️
            </div>
            <h3 class="mission-to-delete" id="mission-to-delete-name">MISSION_NAME</h3>
            <p class="delete-message">
                This action will permanently delete the mission and all associated data.
                This operation cannot be undone.
            </p>
            <div class="mission-details">
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" id="mission-to-delete-status">--</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Threat Level:</span>
                    <span class="detail-value" id="mission-to-delete-threat">--</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="button" id="confirm-delete-btn" class="terminal-btn danger-btn">
                <span class="btn-icon">☠️</span>
                <span class="btn-text">CONFIRM DELETE</span>
                <span class="btn-pulse danger"></span>
            </button>
            <button type="button" id="cancel-delete-btn" class="terminal-btn cancel-btn">
                <span class="btn-icon">✕</span>
                <span class="btn-text">ABORT</span>
            </button>
        </div>

        <div class="terminal-footer warning">
            <div class="footer-scan">
                <div class="scan-light danger"></div>
            </div>
            <div class="footer-status">
                <span class="status-text">SYSTEM: DELETE PROTOCOL ACTIVE</span>
            </div>
        </div>
    </div>
</div>


{{-- ========== JAVASCRIPT ========== --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Ops Board loaded - FIXED VERSION');

    // === ELEMENTS ===
    const elements = {
        kanbanBtn: document.getElementById('kanban-btn'),
        dashboardBtn: document.getElementById('dashboard-btn'),
        kanbanView: document.getElementById('kanban-view'),
        dashboardView: document.getElementById('dashboard-view'),
        statusSelect: document.getElementById('status-select'),
        addMissionBtn: document.getElementById('add-mission-btn'),
        addMissionModal: document.getElementById('add-mission-modal'),
        closeModalBtn: document.getElementById('close-modal-btn'),
        deleteModal: document.getElementById('delete-confirm-modal'),
        confirmDeleteBtn: document.getElementById('confirm-delete-btn'),
        cancelDeleteBtn: document.getElementById('cancel-delete-btn')
    };

    // === STATE MANAGEMENT ===
    let isUpdating = false;
    let updateQueue = [];
    let draggedCard = null;
    let dropTimeout;
    let missionToDelete = null;

    // === VIEW TOGGLE ===
    elements.kanbanBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleView('kanban');
    });

    elements.dashboardBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleView('dashboard');
    });

    function toggleView(view) {
        elements.kanbanView.classList.toggle('active', view === 'kanban');
        elements.dashboardView.classList.toggle('active', view === 'dashboard');
        elements.kanbanBtn.classList.toggle('active', view === 'kanban');
        elements.dashboardBtn.classList.toggle('active', view === 'dashboard');
    }

    // === STATUS FILTER ===
    elements.statusSelect.addEventListener('change', function(e) {
        e.stopPropagation();
        const selected = this.value;
        document.querySelectorAll('.operation-card').forEach(card => {
            card.style.display = (selected === 'all' || card.dataset.status === selected) ? 'block' : 'none';
        });
        updateColumnCounts();
    });

    // === MODAL CONTROLS ===
    elements.addMissionBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        elements.addMissionModal.style.display = 'flex';
    });

    elements.closeModalBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        elements.addMissionModal.style.display = 'none';
    });

    elements.addMissionModal.addEventListener('click', (e) => {
        if (e.target === elements.addMissionModal) elements.addMissionModal.style.display = 'none';
    });

    // === DELETE FUNCTIONALITY ===
    // Handle delete button clicks
    document.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.delete-mission-btn');
        if (deleteBtn) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            const missionId = deleteBtn.dataset.id;
            const card = deleteBtn.closest('.operation-card');

            if (card) {
                const missionName = card.querySelector('h4').textContent;
                const missionStatus = card.querySelector('.status-badge').textContent;
                const missionThreat = card.querySelector('.threat-badge').textContent;

                // Populate delete modal
                document.getElementById('mission-to-delete-name').textContent = missionName;
                document.getElementById('mission-to-delete-status').textContent = missionStatus;
                document.getElementById('mission-to-delete-threat').textContent = missionThreat;

                // Store mission ID
                missionToDelete = missionId;

                // Show delete modal
                elements.deleteModal.style.display = 'flex';
            }
            return false;
        }
    }, true); // Use capture phase

    // Confirm delete
document.getElementById('confirm-delete-btn').addEventListener('click', async function() {
    if (!missionToDelete) return;

    const button = this;
    const originalText = button.querySelector('.btn-text').textContent;
    button.querySelector('.btn-text').textContent = 'DELETING...';
    button.disabled = true;

    try {
        // Use FormData approach (works well with Laravel)
        const formData = new FormData();
        formData.append('_method', 'DELETE');
        formData.append('_token', window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content);

        const response = await fetch(`/ops-board/${missionToDelete}`, {
            method: 'POST', // Note: POST method with _method=DELETE
            body: formData
            // No need for Content-Type header with FormData
        });

        console.log('Response status:', response.status);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        console.log('Result:', result);

        if (result.success) {
            // Close modal
            document.getElementById('delete-confirm-modal').style.display = 'none';

            // Remove card
            const card = document.querySelector(`.operation-card[data-id="${missionToDelete}"]`);
            if (card) {
                card.style.animation = 'cardDelete 0.3s ease forwards';
                setTimeout(() => {
                    if (card.parentNode) {
                        card.parentNode.removeChild(card);

                        // Update column count
                        const column = card.closest('.kanban-column');
                        if (column) {
                            const countBadge = column.querySelector('.count-badge');
                            if (countBadge) {
                                const currentCount = parseInt(countBadge.textContent) || 0;
                                countBadge.textContent = Math.max(0, currentCount - 1);
                                countBadge.classList.add('count-changing');
                                setTimeout(() => countBadge.classList.remove('count-changing'), 300);
                            }
                        }
                    }
                }, 300);
            }

            // Update stats
            if (typeof queueStatsUpdate === 'function') {
                setTimeout(queueStatsUpdate, 300);
            }

            Swal.fire({
                title: 'Deleted!',
                text: 'Mission deleted successfully.',
                icon: 'success',
                timer: 2000
            });
        } else {
            throw new Error(result.message || 'Delete failed');
        }
    } catch (error) {
        console.error('Delete error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'Could not delete mission: ' + error.message,
            icon: 'error'
        });
    } finally {
        button.querySelector('.btn-text').textContent = originalText;
        button.disabled = false;
        missionToDelete = null;
    }
});

    // Cancel delete
    elements.cancelDeleteBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        elements.deleteModal.style.display = 'none';
        missionToDelete = null;
    });

    elements.deleteModal.addEventListener('click', (e) => {
        if (e.target === elements.deleteModal) {
            elements.deleteModal.style.display = 'none';
            missionToDelete = null;
        }
    });

    // Function to remove card from UI
    function removeCardFromUI(missionId) {
        // Remove from kanban view
        const kanbanCard = document.querySelector(`.operation-card[data-id="${missionId}"]`);
        if (kanbanCard) {
            kanbanCard.style.animation = 'cardDelete 0.3s ease forwards';
            setTimeout(() => {
                if (kanbanCard.parentNode) {
                    kanbanCard.parentNode.removeChild(kanbanCard);

                    // Update column count
                    const column = kanbanCard.closest('.kanban-column');
                    if (column) {
                        const countBadge = column.querySelector('.count-badge');
                        if (countBadge) {
                            const currentCount = parseInt(countBadge.textContent) || 0;
                            countBadge.textContent = Math.max(0, currentCount - 1);
                            countBadge.classList.add('count-changing');
                            setTimeout(() => countBadge.classList.remove('count-changing'), 300);
                        }
                    }
                }
            }, 300);
        }

        // Also remove from dashboard view if visible
        const dashboardView = document.getElementById('dashboard-view');
        if (dashboardView.style.display !== 'none') {
            const dashboardCard = dashboardView.querySelector(`.operation-card[data-id="${missionId}"]`);
            if (dashboardCard && dashboardCard !== kanbanCard) {
                dashboardCard.style.animation = 'cardDelete 0.3s ease forwards';
                setTimeout(() => {
                    if (dashboardCard.parentNode) {
                        dashboardCard.parentNode.removeChild(dashboardCard);
                    }
                }, 300);
            }
        }
    }

    // === STATS UPDATES ===
    function queueStatsUpdate() {
        if (isUpdating) {
            updateQueue.push(true);
            return;
        }

        isUpdating = true;

        fetch('/ops-board/stats')
            .then(r => r.json())
            .then(stats => {
                updateStatsDisplay(stats);
                updateSimpleChart(stats);
                isUpdating = false;

                if (updateQueue.length > 0) {
                    updateQueue.shift();
                    setTimeout(queueStatsUpdate, 100);
                }
            })
            .catch(err => {
                console.error('Stats error:', err);
                isUpdating = false;
                updateQueue = [];
            });
    }

    function updateStatsDisplay(stats) {
        const statElements = {
            'stat-total': stats.total,
            'stat-todo': stats.todo,
            'stat-in-progress': stats.in_progress,
            'stat-done': stats.done,
            'stat-failed': stats.failed,
            'stat-completion': stats.completion_rate + '%',
            'stat-critical': stats.critical,
            'stat-medium': stats.medium,
            'stat-low': stats.low,
            'stat-overdue': stats.overdue,
            'stat-due-today': stats.due_today,
            'stat-due-week': stats.due_this_week,
            'btn-overdue': stats.overdue,
            'btn-critical': stats.critical
        };

        for (const [id, value] of Object.entries(statElements)) {
            const el = document.getElementById(id);
            if (el && el.textContent != value) {
                el.textContent = value;
                el.classList.add('value-change');
                setTimeout(() => el.classList.remove('value-change'), 500);
            }
        }
    }

    // === CHART UPDATES ===
    function updateSimpleChart(stats) {
        const total = stats.total || 1;
        const bars = [
            { id: 'chart-todo', height: Math.max((stats.todo / total * 100), 3) },
            { id: 'chart-progress', height: Math.max((stats.in_progress / total * 100), 3) },
            { id: 'chart-done', height: Math.max((stats.done / total * 100), 3) },
            { id: 'chart-failed', height: Math.max((stats.failed / total * 100), 3) }
        ];

        bars.forEach((bar, index) => {
            setTimeout(() => {
                const element = document.getElementById(bar.id);
                if (element) {
                    element.style.height = bar.height + 'px';
                    element.classList.add('chart-animating');
                    setTimeout(() => element.classList.remove('chart-animating'), 500);
                }
            }, index * 100);
        });
    }

    // === DRAG & DROP ===
    function setupDragAndDrop() {
        document.querySelectorAll('.operation-card[draggable="true"]').forEach(card => {
            card.addEventListener('dragstart', function(e) {
                // Don't start drag if clicking delete button
                if (e.target.closest('.delete-mission-btn')) {
                    e.preventDefault();
                    return false;
                }

                draggedCard = this;
                this.classList.add('dragging');
                e.dataTransfer.setData('text/plain', this.dataset.id);

                // Add visual feedback
                setTimeout(() => {
                    this.style.opacity = '0.4';
                }, 0);
            });

            card.addEventListener('dragend', function() {
                this.classList.remove('dragging');
                this.style.opacity = '';
                draggedCard = null;
            });

            // Notes toggle
            const expandBtn = card.querySelector('.expand-notes-btn');
            const notes = card.querySelector('.notes');
            if (expandBtn && notes) {
                expandBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    const isHidden = notes.style.display === 'none';
                    notes.style.display = isHidden ? 'block' : 'none';
                    this.textContent = isHidden ? 'Hide Notes' : 'Notes';
                });
            }
        });

        document.querySelectorAll('.cards-container').forEach(column => {
            column.addEventListener('dragover', function(e) {
                e.preventDefault();
                const dragging = document.querySelector('.dragging');
                if (dragging) {
                    const afterElement = getDragAfterElement(this, e.clientY);
                    if (afterElement == null) {
                        this.appendChild(dragging);
                    } else {
                        this.insertBefore(dragging, afterElement);
                    }
                }
            });

            column.addEventListener('drop', function(e) {
                e.preventDefault();
                if (!draggedCard) return;

                const newStatus = this.dataset.status;
                const oldStatus = draggedCard.dataset.status;

                // Update UI immediately
                updateCardStatus(draggedCard, newStatus);
                updateLocalCountsImmediately(oldStatus, newStatus);

                // Send to server
                if (dropTimeout) clearTimeout(dropTimeout);
                dropTimeout = setTimeout(() => {
                    fetch(`/ops-board/${draggedCard.dataset.id}/update-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ status: newStatus })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            updateColumnCounts();
                            setTimeout(queueStatsUpdate, 300);
                        }
                    })
                    .catch(err => console.error('Server update error:', err));
                }, 200);
            });
        });
    }

    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.operation-card:not(.dragging)')];
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    // === CARD STATUS UPDATE ===
    function updateCardStatus(card, newStatus) {
        card.dataset.status = newStatus;
        const badge = card.querySelector('.status-badge');
        if (badge) {
            badge.textContent = newStatus;
            badge.className = `status-badge ${newStatus.replace(' ', '-')}`;
        }
    }

    function updateLocalCountsImmediately(oldStatus, newStatus) {
        // Update column badges
        const oldBadge = document.querySelector(`#count-${oldStatus.toLowerCase().replace(' ', '-')}`);
        const newBadge = document.querySelector(`#count-${newStatus.toLowerCase().replace(' ', '-')}`);

        if (oldBadge) {
            const oldCount = parseInt(oldBadge.textContent) || 0;
            oldBadge.textContent = Math.max(0, oldCount - 1);
            oldBadge.classList.add('count-changing');
            setTimeout(() => oldBadge.classList.remove('count-changing'), 300);
        }

        if (newBadge) {
            const newCount = parseInt(newBadge.textContent) || 0;
            newBadge.textContent = newCount + 1;
            newBadge.classList.add('count-changing');
            setTimeout(() => newBadge.classList.remove('count-changing'), 300);
        }

        // Update stats
        updateStatsLocally(oldStatus, newStatus);
        updateChartImmediately();
        updateCompletionRateImmediately();
    }

    function updateStatsLocally(oldStatus, newStatus) {
        const statElements = {
            'To Do': document.getElementById('stat-todo'),
            'In Progress': document.getElementById('stat-in-progress'),
            'Done': document.getElementById('stat-done'),
            'Failed': document.getElementById('stat-failed')
        };

        if (statElements[oldStatus]) {
            const oldCount = parseInt(statElements[oldStatus].textContent) || 0;
            statElements[oldStatus].textContent = Math.max(0, oldCount - 1);
            statElements[oldStatus].classList.add('value-change');
        }

        if (statElements[newStatus]) {
            const newCount = parseInt(statElements[newStatus].textContent) || 0;
            statElements[newStatus].textContent = newCount + 1;
            statElements[newStatus].classList.add('value-change');
        }
    }

    function updateChartImmediately() {
        const todoCount = parseInt(document.getElementById('stat-todo').textContent) || 0;
        const progressCount = parseInt(document.getElementById('stat-in-progress').textContent) || 0;
        const doneCount = parseInt(document.getElementById('stat-done').textContent) || 0;
        const failedCount = parseInt(document.getElementById('stat-failed').textContent) || 0;
        const totalCount = Math.max(todoCount + progressCount + doneCount + failedCount, 1);

        const bars = [
            { id: 'chart-todo', height: Math.max((todoCount / totalCount * 100), 3) },
            { id: 'chart-progress', height: Math.max((progressCount / totalCount * 100), 3) },
            { id: 'chart-done', height: Math.max((doneCount / totalCount * 100), 3) },
            { id: 'chart-failed', height: Math.max((failedCount / totalCount * 100), 3) }
        ];

        bars.forEach(bar => {
            const element = document.getElementById(bar.id);
            if (element) {
                const originalTransition = element.style.transition;
                element.style.transition = 'none';
                element.style.height = bar.height + 'px';
                element.offsetHeight;
                setTimeout(() => {
                    element.style.transition = originalTransition || 'height 0.5s ease';
                }, 10);
            }
        });
    }

    function updateCompletionRateImmediately() {
        const doneCount = parseInt(document.getElementById('stat-done').textContent) || 0;
        const totalCount = parseInt(document.getElementById('stat-total').textContent) || 1;
        const completionRate = totalCount > 0 ? Math.round((doneCount / totalCount) * 1000) / 10 : 0;
        const completionEl = document.getElementById('stat-completion');

        if (completionEl) {
            completionEl.textContent = completionRate + '%';
            completionEl.classList.add('value-change');
            setTimeout(() => completionEl.classList.remove('value-change'), 500);
        }
    }

    // === HELPER FUNCTIONS ===
    function updateColumnCounts() {
        document.querySelectorAll('.kanban-column').forEach(column => {
            const visibleCards = [...column.querySelectorAll('.operation-card')]
                .filter(card => card.style.display !== 'none').length;
            const countBadge = column.querySelector('.count-badge');
            if (countBadge) countBadge.textContent = visibleCards;
        });
    }

    function updateCountdowns() {
        document.querySelectorAll('.deadline-countdown').forEach(container => {
            const deadlineStr = container.dataset.deadline;
            const timer = container.querySelector('.countdown-timer');

            if (!deadlineStr || deadlineStr === '') {
                timer.textContent = '';
                return;
            }

            const deadline = new Date(deadlineStr);
            const now = new Date();
            const diff = deadline - now;

            if (diff <= 0) {
                timer.textContent = '⚠️ Overdue';
                timer.style.color = '#ff0000';
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));

            if (days > 0) {
                timer.textContent = `${days}d ${hours}h left`;
            } else if (hours > 0) {
                timer.textContent = `${hours}h left`;
            } else {
                timer.textContent = '< 1h left';
            }

            timer.style.color = days < 1 ? '#ff5555' : days < 3 ? '#ffaa00' : '#55ff55';
        });
    }

    // === FILTER FUNCTIONS ===
    window.filterByStatus = function(filterType) {
        if (filterType === 'overdue') {
            elements.statusSelect.value = 'all';
            document.querySelectorAll('.operation-card').forEach(card => {
                const timer = card.querySelector('.countdown-timer');
                if (timer && timer.textContent.includes('Overdue')) {
                    card.style.border = '2px solid #ff0000';
                    card.style.animation = 'pulse-alert 1s infinite';
                } else {
                    card.style.border = '';
                    card.style.animation = '';
                }
            });
        } else if (filterType === 'critical') {
            document.querySelectorAll('.operation-card').forEach(card => {
                const threat = card.querySelector('.threat-badge');
                card.style.display = threat && threat.textContent === 'Critical' ? 'block' : 'none';
            });
            updateColumnCounts();
        }
    }



    // === INITIALIZATION ===
    setupDragAndDrop();
    updateColumnCounts();
    updateCountdowns();
    queueStatsUpdate();

    // Auto updates
    setInterval(updateCountdowns, 60000);
    setInterval(queueStatsUpdate, 30000);

    // SweetAlert
    @if(session('swal'))
    Swal.fire(@json(session('swal')));
    @endif

    console.log('Ops Board initialized with delete functionality');
});

// Add CSS animation for card deletion
const deleteAnimationStyle = document.createElement('style');
deleteAnimationStyle.textContent = `
    @keyframes cardDelete {
        0% {
            opacity: 1;
            transform: scale(1);
        }
        100% {
            opacity: 0;
            transform: scale(0.5) translateY(-20px);
        }
    }

    @keyframes simpleStarMove {
        0% {
            transform: translate(0, 0);
            opacity: 0;
        }
        10% {
            opacity: 0.5;
        }
        90% {
            opacity: 0.5;
        }
        100% {
            transform: translate(${Math.random() * 200 - 100}px, ${Math.random() * 200 - 100}px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(deleteAnimationStyle);
</script>

{{-- ========== CSS STYLES ========== --}}
<style>
/* ========== LAYOUT & CONTAINERS ========== */
.ops-board-container {
    padding: 20px;
    background: #000;
    min-height: 100vh;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.view-controls {
    margin: 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.ops-board-view {
    display: none;
}

.ops-board-view.active {
    display: block;
}

/* ========== HEADER STYLES ========== */
.header-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 40px;
    padding: 40px 20px;
    position: relative;
    overflow: hidden;
    background: rgba(0, 10, 20, 0.8);
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
}

.matrix-grid {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image:
        linear-gradient(rgba(0, 255, 255, 0.1) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0, 255, 255, 0.1) 1px, transparent 1px);
    background-size: 40px 40px;
    animation: gridScroll 20s linear infinite;
    opacity: 0.3;
    z-index: 0;
}

.header-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
    z-index: 1;
}

.header-title {
    color: #0ff;
    font-size: 3.5rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin: 0 0 15px 0;
    position: relative;
    text-shadow:
        0 0 10px rgba(0, 255, 255, 0.7),
        0 0 20px rgba(0, 255, 255, 0.5),
        0 0 30px rgba(0, 255, 255, 0.3);
}

.title-text {
    position: relative;
    z-index: 3;
}

.glitch-layer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    color: #0ff;
    z-index: 2;
}

.glitch-layer:nth-child(2) {
    animation: glitch-1 2.5s infinite;
    color: #f0f;
    clip-path: polygon(0 0, 100% 0, 100% 45%, 0 45%);
}

.glitch-layer:nth-child(3) {
    animation: glitch-2 3s infinite;
    color: #0f0;
    clip-path: polygon(0 55%, 100% 55%, 100% 100%, 0 100%);
}

.pulse-line {
    width: 300px;
    height: 2px;
    background: linear-gradient(90deg,
        transparent 0%,
        #0ff 25%,
        #0ff 75%,
        transparent 100%);
    margin: 20px 0 30px;
    position: relative;
    animation: pulseGlow 2s ease-in-out infinite;
}

.terminal-btn {
    background: rgba(0, 0, 0, 0.9);
    border: 2px solid #0ff;
    color: #0ff;
    padding: 15px 35px;
    font-family: 'Courier New', monospace;
    font-size: 1.1rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 10px;
}

.terminal-btn:hover {
    background: rgba(0, 255, 255, 0.1);
    transform: translateY(-3px);
    box-shadow:
        0 0 25px rgba(0, 255, 255, 0.6),
        0 5px 20px rgba(0, 0, 0, 0.8);
    letter-spacing: 3px;
}

.btn-command {
    color: #0f0;
    font-weight: bold;
    font-size: 1.3rem;
    animation: blink 1s infinite;
}

.btn-glow {
    position: absolute;
    top: -50%;
    left: -100%;
    width: 50%;
    height: 200%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(0, 255, 255, 0.5),
        transparent
    );
    transform: rotate(45deg);
    opacity: 0;
    transition: opacity 0.3s ease, transform 0.6s ease;
    z-index: 1;
}

.terminal-btn:hover .btn-glow {
    opacity: 1;
    transform: translateX(200%) rotate(45deg);
}

/* ========== STATS DASHBOARD ========== */
.stats-dashboard {
    animation: fadeIn 0.8s ease-out;
    position: relative;
    margin-bottom: 30px;
}

.hud-border {
    position: absolute;
    width: 30px;
    height: 30px;
    border: 2px solid rgba(0, 255, 255, 0.5);
}

.hud-border.top-left {
    top: 0;
    left: 0;
    border-right: none;
    border-bottom: none;
}

.hud-border.top-right {
    top: 0;
    right: 0;
    border-left: none;
    border-bottom: none;
}

.hud-border.bottom-left {
    bottom: 0;
    left: 0;
    border-right: none;
    border-top: none;
}

.hud-border.bottom-right {
    bottom: 0;
    right: 0;
    border-left: none;
    border-top: none;
}

.hud-header {
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
}

.hud-title-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.hud-title {
    color: #0ff;
    font-size: 1.8rem;
    margin: 0;
    position: relative;
}

.live-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    color: rgba(0, 255, 255, 0.8);
}

.live-dot {
    width: 8px;
    height: 8px;
    background: #0f0;
    border-radius: 50%;
}

.live-dot.pulsing {
    animation: pulse 2s infinite;
}

.scan-bar {
    width: 100%;
    height: 3px;
    background: rgba(0, 255, 255, 0.1);
    overflow: hidden;
    border-radius: 2px;
}

.scan-progress {
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, #0ff, transparent);
    animation: scan 3s linear infinite;
}

/* ========== FIXED DELETE BUTTON STYLES ========== */
.card-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    pointer-events: auto; /* Ensure buttons are clickable */
}

.delete-mission-btn {
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid rgba(255, 0, 0, 0.3);
    color: #ff5555;
    width: 28px;
    height: 28px;
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.2s ease;
    padding: 0;
    pointer-events: auto; /* Ensure button is clickable */
    position: relative;
    z-index: 10; /* Higher z-index to be above other elements */
}

/* Make sure other interactive elements have proper pointer-events */
.expand-notes-btn {
    pointer-events: auto;
    position: relative;
    z-index: 10;
}

.view-btn {
    pointer-events: auto;
}

.terminal-btn {
    pointer-events: auto;
}

/* Operation card should allow pointer events on children */
.operation-card {
    pointer-events: auto;
}

.operation-card > *:not(.delete-mission-btn):not(.expand-notes-btn) {
    pointer-events: auto;
}

/* Disable drag on delete button specifically */
.delete-mission-btn {
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}

.operation-card-container {
    position: relative;
    margin-bottom: 12px;
}

.operation-card-container .delete-mission-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.9);
    border: 1px solid #ff5555;
    color: #ff5555;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    z-index: 100;
    transition: all 0.2s ease;
}

.operation-card-container:hover .delete-mission-btn {
    display: flex;
}

.operation-card-container .delete-mission-btn:hover {
    background: rgba(255, 85, 85, 0.2);
    transform: scale(1.2);
    box-shadow: 0 0 10px rgba(255, 85, 85, 0.5);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.hud-stat-card {
    background: rgba(0, 0, 0, 0.7);
    border-radius: 8px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid;
    backdrop-filter: blur(10px);
}

.hud-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.8);
}

.card-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 2;
}

.card-number {
    margin: 0;
    font-size: 2.5rem;
    font-weight: 900;
    color: #fff;
    text-shadow: 0 0 10px currentColor;
}

.card-label {
    margin: 8px 0 0 0;
    color: rgba(255, 255, 255, 0.8);
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card-icon {
    font-size: 28px;
    opacity: 0.9;
    filter: drop-shadow(0 0 5px currentColor);
}

/* Card Colors */
.total-card { border-color: #0066ff; }
.todo-card { border-color: #ffa500; }
.progress-card { border-color: #00ff00; }
.done-card { border-color: #0000ff; }
.rate-card { border-color: #8a2be2; }
.failed-card { border-color: #ff0000; }

/* Detailed Stats */
.detailed-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.hud-detail-card {
    background: rgba(20, 20, 30, 0.9);
    border: 1px solid rgba(0, 255, 255, 0.3);
    border-radius: 8px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(5px);
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(0, 255, 255, 0.2);
}

.detail-title {
    margin: 0;
    color: #0ff;
    font-size: 14px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.detail-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.threat-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.threat-indicator.critical {
    background: #ff5555;
    box-shadow: 0 0 10px #ff5555;
    animation: pulseCritical 2s infinite;
}

.threat-indicator.medium {
    background: #ffaa00;
    box-shadow: 0 0 10px #ffaa00;
    animation: pulseMedium 2.5s infinite;
}

.threat-indicator.low {
    background: #55ff55;
    box-shadow: 0 0 10px #55ff55;
}

.detail-label {
    flex: 1;
    color: rgba(255, 255, 255, 0.9);
    font-size: 13px;
}

.detail-value {
    color: #fff;
    font-weight: bold;
    font-size: 16px;
    font-family: 'Courier New', monospace;
}

.detail-value.alarm {
    color: #ff5555;
    animation: alarmPulse 1s infinite;
}

.detail-value.warning {
    color: #ffaa00;
}

/* Chart */
.hud-chart-container {
    height: 120px;
    display: flex;
    align-items: flex-end;
    gap: 10px;
    margin-top: 15px;
    padding: 10px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 4px;
}

.hud-chart-bar {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
}

.chart-bar-fill {
    width: 80%;
    border-radius: 4px 4px 0 0;
    position: relative;
    transition: height 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
    min-height: 3px;
}

#chart-todo { background: linear-gradient(to top, #666, #999); }
#chart-progress { background: linear-gradient(to top, #00ff00, #66ff66); }
#chart-done { background: linear-gradient(to top, #0000ff, #6666ff); }
#chart-failed { background: linear-gradient(to top, #ff0000, #ff6666); }

.bar-value {
    position: absolute;
    top: -25px;
    left: 50%;
    transform: translateX(-50%);
    color: #fff;
    font-size: 12px;
    font-weight: bold;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.hud-chart-bar:hover .bar-value {
    opacity: 1;
}

.chart-label {
    color: rgba(255, 255, 255, 0.7);
    font-size: 11px;
    margin-top: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.hud-action-btn {
    background: rgba(0, 0, 0, 0.5);
    border: 1px solid;
    color: inherit;
    padding: 12px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-family: 'Courier New', monospace;
    font-size: 12px;
    text-align: left;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.hud-action-btn:hover {
    transform: translateX(5px);
    background: rgba(255, 255, 255, 0.1);
}

.action-icon {
    font-size: 14px;
}

.action-text {
    flex: 1;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.action-count, .action-hotkey {
    background: rgba(255, 255, 255, 0.1);
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: bold;
}

.overdue-action {
    border-color: #ff5555;
    color: #ff5555;
}

.critical-action {
    border-color: #ffaa00;
    color: #ffaa00;
}

.add-action {
    border-color: #0ff;
    color: #0ff;
}

/* ========== VIEW CONTROLS ========== */
.view-toggle {
    background: rgba(0, 255, 255, 0.1);
    padding: 5px;
    border-radius: 8px;
    display: inline-flex;
    gap: 5px;
}

.view-btn {
    background: transparent;
    color: #0ff;
    border: 1px solid #0ff;
    padding: 8px 20px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s;
}

.view-btn.active {
    background: #0ff;
    color: #000;
    font-weight: bold;
}

.view-btn:hover:not(.active) {
    background: rgba(0, 255, 255, 0.2);
}

.status-filter {
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-filter label {
    color: #0ff;
}

.status-filter select {
    background: #111;
    color: #0ff;
    border: 1px solid #0ff;
    padding: 8px 15px;
    border-radius: 6px;
    cursor: pointer;
}

/* ========== KANBAN VIEW ========== */
.kanban-columns {
    display: flex;
    gap: 20px;
}

.kanban-column {
    flex: 1;
    background: rgba(0, 255, 255, 0.05);
    padding: 15px;
    border-radius: 8px;
    border: 1px solid rgba(0, 255, 255, 0.2);
}

.kanban-column h3 {
    color: #0ff;
    margin-top: 0;
    text-align: center;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(0, 255, 255, 0.3);
}

.cards-container {
    min-height: 100px;
}

/* ========== DASHBOARD VIEW ========== */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

/* ========== DELETE BUTTON STYLES ========== */
.card-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.delete-mission-btn {
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid rgba(255, 0, 0, 0.3);
    color: #ff5555;
    width: 28px;
    height: 28px;
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.2s ease;
    padding: 0;
}

.delete-mission-btn:hover {
    background: rgba(255, 0, 0, 0.2);
    border-color: #ff5555;
    transform: scale(1.1);
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
}

.delete-mission-btn:active {
    transform: scale(0.95);
}

/* ========== DELETE CONFIRMATION MODAL ========== */
.data-transmission.warning {
    background: rgba(255, 85, 85, 0.1);
    border-color: rgba(255, 85, 85, 0.3);
}

.tx-status.danger {
    color: #ff5555;
}

.tx-pulse.danger {
    background: #ff5555;
    animation: pulseDanger 1s infinite;
}

@keyframes pulseDanger {
    0%, 100% { opacity: 0.7; }
    50% { opacity: 1; }
}

.warning-icon {
    font-size: 48px;
    text-align: center;
    margin: 20px 0;
    animation: warningPulse 2s infinite;
}

@keyframes warningPulse {
    0%, 100% { transform: scale(1); opacity: 0.8; }
    50% { transform: scale(1.1); opacity: 1; }
}

.modal-content {
    text-align: center;
    padding: 20px;
}

.mission-to-delete {
    color: #ff5555;
    margin: 15px 0;
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.delete-message {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
    line-height: 1.5;
    margin: 15px 0;
    padding: 15px;
    background: rgba(255, 85, 85, 0.05);
    border-radius: 6px;
    border-left: 3px solid #ff5555;
}

.mission-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin: 20px 0;
    padding: 15px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 6px;
}

.detail-row {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-label {
    color: rgba(255, 255, 255, 0.6);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.detail-value {
    color: #fff;
    font-weight: bold;
    font-size: 14px;
}

.danger-btn {
    background: rgba(255, 85, 85, 0.1);
    border: 1px solid #ff5555;
    color: #ff5555;
    flex: 1;
}

.danger-btn:hover {
    background: rgba(255, 85, 85, 0.2);
    box-shadow: 0 5px 20px rgba(255, 85, 85, 0.3);
}

.btn-pulse.danger {
    background: #ff5555;
    animation: pulseFast 0.5s infinite;
}

.terminal-footer.warning {
    border-top-color: rgba(255, 85, 85, 0.3);
}

.scan-light.danger {
    background: linear-gradient(90deg,
        transparent,
        rgba(255, 85, 85, 0.8),
        transparent
    );
}

/* ========== OPERATION CARD ========== */
.operation-card {
    background: rgba(20, 20, 30, 0.8);
    border: 1px solid #0ff;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 12px;
    cursor: grab;
    transition: all 0.3s ease;
    position: relative;
    backdrop-filter: blur(5px);
}

.operation-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.4);
    border-color: #0ff;
}

.operation-card.dragging {
    opacity: 0.7;
    transform: rotate(2deg);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 10px;
}

.operation-card h4 {
    margin: 0;
    color: #0ff;
    flex: 1;
}

.threat-badge {
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.threat-low { background: #00ff00; color: #000; }
.threat-medium { background: #ffaa00; color: #000; }
.threat-critical { background: #ff0000; color: #fff; }

.objective {
    color: rgba(255, 255, 255, 0.9);
    margin: 10px 0;
    font-size: 14px;
    line-height: 1.4;
}

.roles {
    margin: 8px 0;
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.role-label {
    background: rgba(0, 255, 255, 0.2);
    color: #0ff;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    border: 1px solid rgba(0, 255, 255, 0.3);
}

.deadline-countdown {
    margin: 10px 0;
    padding: 8px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 4px;
    font-size: 13px;
}

.deadline-text {
    color: #aaa;
    display: block;
    margin-bottom: 3px;
    font-size: 12px;
}

.countdown-timer {
    color: #0f0;
    font-weight: bold;
    font-size: 12px;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(0, 255, 255, 0.2);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    display: inline-block;
}

.To-Do { background: #666; color: #fff; }
.In-Progress { background: #0f0; color: #000; }
.Done { background: #00f; color: #fff; }
.Failed { background: #f00; color: #fff; }

.expand-notes-btn {
    background: none;
    border: none;
    color: #0ff;
    cursor: pointer;
    font-size: 12px;
    text-decoration: underline;
}

.notes {
    margin-top: 10px;
    padding: 10px;
    background: rgba(0, 255, 255, 0.05);
    border-left: 3px solid #0ff;
    border-radius: 4px;
    font-size: 13px;
}

.notes strong {
    color: #0ff;
}

.count-badge {
    background: #0ff;
    color: #000;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 12px;
    margin-left: 8px;
}



/* Make sure delete button doesn't interfere with drag */
.delete-mission-btn {
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}

/* Fix z-index layering */
.ops-board-container {
    position: relative;
    z-index: 1;
}

.cyber-modal {
    z-index: 1000;
}
/* Make sure delete button doesn't interfere with drag */
.delete-mission-btn {
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}



.ops-board-container {
    position: relative;
    z-index: 1;
}

.cyber-modal {
    z-index: 1000;
}

/* Add card header actions spacing */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    gap: 10px;
}

.card-header h4 {
    flex: 1;
    margin: 0;
}

.card-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}


/* All major sections should have proper positioning */
.header-container,
.stats-dashboard,
.view-controls,
.ops-board-view,
.cyber-modal {
    position: relative;
    z-index: 2; /* Higher than container */
}

/* For the modal overlay */
.cyber-modal {
    z-index: 1000; /* Modal should be on top of everything */
}

/* ========== MODAL STYLES ========== */
.cyber-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(3px);
}

.modal-terminal {
    background: rgba(5, 10, 20, 0.95);
    border: 2px solid rgba(0, 255, 255, 0.4);
    border-radius: 8px;
    padding: 30px;
    width: 90%;
    max-width: 600px;
    position: relative;
    overflow: hidden;
    box-shadow:
        0 0 50px rgba(0, 255, 255, 0.2),
        inset 0 0 30px rgba(0, 255, 255, 0.05);
}

.terminal-header {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    position: relative;
}

.terminal-title {
    color: #0ff;
    margin: 0 20px;
    font-size: 1.5rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
}

.title-cursor {
    animation: blink 1s infinite;
    margin-left: 2px;
}

.data-transmission {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
    padding: 8px 15px;
    background: rgba(0, 255, 255, 0.05);
    border-radius: 4px;
    border: 1px solid rgba(0, 255, 255, 0.2);
}

.tx-label {
    color: rgba(0, 255, 255, 0.7);
    font-size: 12px;
    font-family: 'Courier New', monospace;
    letter-spacing: 1px;
}

.tx-status.active {
    color: #0f0;
    font-size: 12px;
    font-weight: bold;
}

.tx-pulse {
    width: 8px;
    height: 8px;
    background: #0f0;
    border-radius: 50%;
    margin-left: auto;
    animation: pulse 2s infinite;
}

.form-grid {
    display: grid;
    gap: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.input-group {
    position: relative;
}

.input-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.input-label {
    color: rgba(0, 255, 255, 0.9);
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: 'Courier New', monospace;
}

.terminal-input,
.terminal-textarea,
.terminal-select {
    width: 100%;
    padding: 12px 15px;
    background: rgba(0, 0, 0, 0.6);
    border: 1px solid rgba(0, 255, 255, 0.3);
    border-radius: 4px;
    color: #fff;
    font-family: 'Courier New', monospace;
    font-size: 14px;
    transition: all 0.3s ease;
}

.terminal-input:focus,
.terminal-textarea:focus,
.terminal-select:focus {
    outline: none;
    border-color: #0ff;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
    background: rgba(0, 0, 0, 0.8);
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    position: relative;
}

.execute-btn {
    background: rgba(0, 255, 255, 0.1);
    border: 1px solid #0ff;
    color: #0ff;
}

.execute-btn:hover {
    background: rgba(0, 255, 255, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
}

.cancel-btn {
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid #ff5555;
    color: #ff5555;
}

.cancel-btn:hover {
    background: rgba(255, 0, 0, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(255, 0, 0, 0.3);
}

/* Add to your CSS section */

/* Modal form container with scroll */
.modal-form-container {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 10px;
    margin: 20px 0;
}

/* Custom scrollbar for modal */
.modal-form-container::-webkit-scrollbar {
    width: 8px;
}

.modal-form-container::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.2);
    border-radius: 4px;
    margin: 5px 0;
}

.modal-form-container::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #0ff, #0088ff);
    border-radius: 4px;
    border: 1px solid rgba(0, 255, 255, 0.3);
}

.modal-form-container::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #0ff, #0066cc);
}

/* For Firefox */
.modal-form-container {
    scrollbar-width: thin;
    scrollbar-color: #0ff rgba(0, 0, 0, 0.2);
}

/* Adjust form grid spacing */
.form-grid {
    display: grid;
    gap: 20px;
    padding-bottom: 10px;
}

/* Make form actions stick to bottom on scroll */
.form-actions {
    position: sticky;
    bottom: 0;
    background: linear-gradient(to bottom,
        transparent 0%,
        rgba(5, 10, 20, 0.95) 30%,
        rgba(5, 10, 20, 0.95) 100%);
    padding-top: 20px;
    border-top: 1px solid rgba(0, 255, 255, 0.2);
    margin-top: 10px;
    z-index: 10;
}

/* Adjust button form attribute */
.terminal-btn[form] {
    margin-top: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modal-form-container {
        max-height: 50vh;
    }

    .modal-terminal {
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .terminal-form {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .modal-form-container {
        flex: 1;
        min-height: 0; /* Important for flex scrolling */
    }
}

/* ========== ANIMATIONS ========== */
@keyframes gridScroll {
    0% { background-position: 0 0; }
    100% { background-position: 40px 40px; }
}

@keyframes glitch-1 {
    0%, 100% { transform: translate(0); }
    20% { transform: translate(-2px, 2px); }
    40% { transform: translate(-2px, -2px); }
    60% { transform: translate(2px, 2px); }
    80% { transform: translate(2px, -2px); }
}

@keyframes glitch-2 {
    0%, 100% { transform: translate(0); }
    10% { transform: translate(2px, -2px); }
    30% { transform: translate(-2px, 2px); }
    50% { transform: translate(-2px, -2px); }
    70% { transform: translate(2px, 2px); }
    90% { transform: translate(2px, -2px); }
}

@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 0 5px rgba(0, 255, 255, 0.3);
        opacity: 0.8;
    }
    50% {
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.8);
        opacity: 1;
    }
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

@keyframes scan {
    0% { transform: translateX(-100px); }
    100% { transform: translateX(calc(100vw + 100px)); }
}

@keyframes pulse {
    0%, 100% {
        opacity: 0.7;
        box-shadow: 0 0 5px #0f0;
    }
    50% {
        opacity: 1;
        box-shadow: 0 0 15px #0f0;
    }
}

@keyframes pulseCritical {
    0%, 100% { opacity: 0.7; }
    50% { opacity: 1; }
}

@keyframes pulseMedium {
    0%, 100% { opacity: 0.7; }
    50% { opacity: 1; }
}

@keyframes alarmPulse {
    0%, 100% { text-shadow: 0 0 5px rgba(255, 85, 85, 0.5); }
    50% { text-shadow: 0 0 15px rgba(255, 85, 85, 0.8); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes valuePulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

@keyframes countBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes chartGrow {
    from { transform: scaleY(0.8); opacity: 0.7; }
    to { transform: scaleY(1); opacity: 1; }
}

@keyframes pulse-alert {
    0% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(255, 0, 0, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0); }
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .detailed-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .header-title {
        font-size: 2.5rem;
    }

    .pulse-line {
        width: 200px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .detailed-stats {
        grid-template-columns: 1fr;
    }

    .kanban-columns {
        flex-direction: column;
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }

    .view-controls {
        flex-direction: column;
        align-items: stretch;
    }

    .view-toggle {
        width: 100%;
        justify-content: center;
    }

    .status-filter {
        width: 100%;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .modal-terminal {
        padding: 20px;
        margin: 20px;
    }
}

@media (max-width: 480px) {
    .header-title {
        font-size: 2rem;
    }

    .terminal-btn {
        padding: 12px 25px;
        font-size: 1rem;
    }

    .hud-title {
        font-size: 1.5rem;
    }

    .card-number {
        font-size: 2rem;
    }

    .operation-card {
        padding: 10px;
    }

    .card-header {
        flex-direction: column;
        align-items: start;
    }

    .threat-badge {
        margin-top: 5px;
    }

}
</style>
@endsection
