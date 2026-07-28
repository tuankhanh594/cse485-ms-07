@if(session('success'))
    <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 6px; margin-bottom: 1rem;">
        {{ session('success') }}
    </div>
@endif