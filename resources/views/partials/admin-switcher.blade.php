@php
    // 1. Cek apakah user adalah Developer Murni
    $is_developer = Auth::user()->role === 'developer';
    
    // 2. Cek apakah punya tiket sesi (Hasil switch dari developer)
    $has_god_ticket = session('is_super_admin_mode') === true;

    // 3. Tentukan hak akses
    $should_show_menu = Auth::check() && ($is_developer || $has_god_ticket);
    
    if($should_show_menu) {
        // Ambil semua user untuk dropdown
        $all_users = \App\Models\User::orderBy('role', 'asc')->orderBy('name', 'asc')->get();
    }
@endphp

@if($should_show_menu)

<div id="dev_god_mode" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 999999; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: #111827; width: 450px; padding: 0; border-radius: 12px; border: 1px solid #374151; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5); font-family: sans-serif; overflow: hidden;">
        <div style="padding: 15px 20px; background: #1f2937; border-bottom: 1px solid #374151; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #60a5fa; font-weight: bold; font-size: 16px;">GOD MODE SWITCHER</h3>
            <span style="color: #9ca3af; font-size: 12px; background: #374151; padding: 2px 6px; border-radius: 4px;">Tekan ESC untuk tutup</span>
        </div>
        <div style="padding: 20px;">
            <form method="POST" action="{{ url('/dev/switch-process') }}">
                @csrf
                <div style="background: #374151; padding: 10px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #10b981;">
                    <p style="margin: 0; color: #d1d5db; font-size: 12px;">Logged in as:</p>
                    <p style="margin: 0; color: white; font-weight: bold;">{{ Auth::user()->name }}</p>
                    <p style="margin: 0; color: #10b981; font-size: 11px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
                    
                    @if($has_god_ticket)
                        <p style="margin-top:5px; color: #facc15; font-size: 10px; font-weight:bold;">★ SUPER ADMIN SESSION ACTIVE</p>
                    @endif
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #9ca3af; font-size: 13px; margin-bottom: 5px;">Switch To:</label>
                    <select name="user_id" style="width: 100%; padding: 10px; background: #1f2937; color: white; border: 1px solid #4b5563; border-radius: 6px; outline: none; cursor: pointer;">
                        @foreach($all_users as $u)
                            <option value="{{ $u->id }}" {{ Auth::id() == $u->id ? 'selected' : '' }}>
                                [{{ ucfirst($u->role) }}] &nbsp; {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" style="width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
                    SWITCH ACCOUNT
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('keydown', function(event) {
        if (event.key === '\\') {
            if (event.target.tagName === 'INPUT' || event.target.tagName === 'TEXTAREA') return;
            event.preventDefault();
            let modal = document.getElementById('dev_god_mode');
            if (modal) modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
        }
        if (event.key === 'Escape') {
            let modal = document.getElementById('dev_god_mode');
            if(modal) modal.style.display = 'none';
        }
    });
</script>

@endif