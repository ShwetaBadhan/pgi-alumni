@php
    $currentSortBy = request('sort_by', 'created_at');
    $currentSortDir = request('sort_dir', 'desc');
    
    // Next sort direction calculate karo
    if ($field === $currentSortBy) {
        $nextDir = $currentSortDir === 'asc' ? 'desc' : 'asc';
        $icon = $currentSortDir === 'asc' ? '↑' : '↓';
        $active = true;
    } else {
        $nextDir = 'asc';
        $icon = '↕';
        $active = false;
    }
    
    // URL build karo with all existing params
    $sortUrl = request()->fullUrlWithQuery([
        'sort_by' => $field,
        'sort_dir' => $nextDir
    ]);
@endphp

<a href="{{ $sortUrl }}" 
   class="text-decoration-none d-inline-flex align-items-center gap-1 {{ $active ? 'text-primary fw-semibold' : 'text-dark' }}">
    {{ $label }}
    <span class="text-xs {{ $active ? 'text-primary' : 'text-muted' }}">{{ $icon }}</span>
</a>