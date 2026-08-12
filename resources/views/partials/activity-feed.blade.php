@php
    // $activities is passed by the includer.
    $icons = [
        'idea.created'  => '✦',
        'idea.voted'    => '▲',
        'ops.created'   => '⬡',
        'ops.moved'     => '⇄',
        'file.uploaded' => '▤',
        'member.joined' => '⬢',
        'team.created'  => '★',
    ];
@endphp
@forelse ($activities as $a)
    <div style="display:flex;gap:.65rem;padding:.55rem 0;border-bottom:1px solid var(--cx-border-soft)">
        <span style="color:var(--cx-cyan);font-size:.95rem">{{ $icons[$a->type] ?? '›' }}</span>
        <div style="flex:1;min-width:0">
            <div style="font-size:.88rem">
                <span style="color:var(--cx-cyan);font-family:'Share Tech Mono',monospace">{{ optional($a->user)->cyber_nickname ?? 'system' }}</span>
                <span style="color:var(--cx-text-muted)">{{ $a->message }}</span>
            </div>
            <div style="font-family:'Share Tech Mono',monospace;font-size:.6rem;color:var(--cx-text-muted)">{{ $a->created_at->diffForHumans() }}</div>
        </div>
    </div>
@empty
    <div class="cx-empty">
        &gt; No recent operations logged.<br>
        <span style="opacity:.6">Actions across the modules show up here.</span>
    </div>
@endforelse
