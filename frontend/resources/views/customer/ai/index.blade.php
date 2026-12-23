<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karo Asisten - Rekomendasi Menu AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Romanesco&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #eeeeec;
            font-family: 'Poppins', Arial, sans-serif;
            color: #401B01;
        }
        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            background: #FFFFFF;
            display: flex;
            flex-direction: column;
            padding-bottom: 66px;
        }
        .header {
            height: 56px;
            background: #9B8989;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            flex-shrink: 0;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .back {
            color: #FFFFFF;
            text-decoration: none;
            font-size: 22px;
            line-height: 1;
        }
        .header h2 {
            font-family: 'Romanesco', Georgia, serif;
            font-size: 26px;
            font-weight: normal;
        }
        .chat-body {
            flex: 1;
            padding: 16px 15px 14px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .user-bubble-wrap {
            display: flex;
            justify-content: flex-end;
        }
        .user-bubble {
            max-width: 82%;
            background: #FFFFFF;
            border: 1.5px solid #000000;
            border-radius: 18px 18px 4px 18px;
            padding: 9px 14px;
            font-size: 11px;
            color: #401B01;
            line-height: 1.45;
            font-weight: 500;
        }
        .ai-note-pill {
            font-size: 10px;
            color: #897070;
            background: #FAF6F4;
            border: 1px solid #EDE4E0;
            border-radius: 8px;
            padding: 7px 10px;
            line-height: 1.45;
        }
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .featured-card {
            border: 1px solid #EDE4E0;
            border-radius: 12px;
            padding: 8px;
            background: #FFFFFF;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .featured-photo {
            width: 100%;
            height: 92px;
            border-radius: 8px;
            background: #EDE4E0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 6px;
        }
        .featured-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .card-title {
            font-size: 11px;
            font-weight: 700;
            color: #401B01;
            margin-bottom: 2px;
            text-decoration: none;
            display: block;
        }
        .card-price {
            font-size: 11px;
            font-weight: 600;
            color: #897070;
            margin-bottom: 7px;
        }
        .add-pill-btn {
            margin-top: auto;
            width: 100%;
            border: none;
            background: #897070;
            color: #FFFFFF;
            border-radius: 16px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .add-pill-btn:hover {
            background: #705959;
        }
        .others-heading {
            font-size: 12px;
            font-weight: 700;
            color: #401B01;
        }
        .other-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .other-card {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #EDE4E0;
            border-radius: 10px;
            padding: 8px;
            background: #FFFFFF;
        }
        .other-thumb {
            width: 52px;
            height: 52px;
            border-radius: 8px;
            background: #EDE4E0;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .other-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .other-info {
            flex: 1;
            min-width: 0;
        }
        .other-add-btn {
            border: none;
            background: #897070;
            color: #FFFFFF;
            border-radius: 14px;
            padding: 6px 12px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
            font-family: inherit;
        }
        .prompt-chips {
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 2px;
        }
        .prompt-chips::-webkit-scrollbar { display: none; }
        .prompt-chip {
            border: 1px solid #E6DDDD;
            background: #EDE4E0;
            color: #401B01;
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 10px;
            font-weight: 500;
            white-space: nowrap;
            cursor: pointer;
            font-family: inherit;
        }
        .cart-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            background: #897070;
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .chat-input-bar {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 430px;
            background: #FFFFFF;
            border-top: 1px solid #E6DDDD;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 60;
        }
        .chat-input-bar input {
            flex: 1;
            height: 38px;
            border: 1px solid #E6DDDD;
            border-radius: 20px;
            padding: 0 14px;
            font-size: 12px;
            font-family: inherit;
            outline: none;
            color: #401B01;
            background: #FAF6F4;
        }
        .send-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: none;
            background: #897070;
            color: #FFFFFF;
            font-size: 16px;
            cursor: pointer;
            flex-shrink: 0;
        }
        .ai-feedback-toast {
            position: fixed;
            top: 64px;
            left: 50%;
            transform: translateX(-50%);
            background: #401B01;
            color: #FFFFFF;
            padding: 8px 14px;
            border-radius: 18px;
            font-size: 11px;
            z-index: 1500;
            display: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .ai-feedback-toast.show { display: block; }
    </style>
    @include('customer.partials.customer-theme')
</head>
<body>

<div class="app">
    <header class="header">
        <div class="header-left">
            <a href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}" class="back">&larr;</a>
            <h2>Karo Asisten</h2>
        </div>

        <button type="button" class="kk-cust-bell-btn" onclick="openCustomerPriceModal()" title="Info Update Harga Owner">
            🔔
            <span class="kk-cust-bell-badge {{ ($customerPriceUpdates ?? collect())->isNotEmpty() ? '' : 'is-hidden' }}">
                {{ ($customerPriceUpdates ?? collect())->count() }}
            </span>
        </button>
    </header>

    <main class="chat-body" id="aiChatBody">
        <div class="user-bubble-wrap">
            <div class="user-bubble">
                Hai Karo, berikan rekomendasi makanan disini
            </div>
        </div>

        <div class="ai-note-pill">
            ✧ {{ $recommendation['reply'] }}
            <br>
            <small style="color:#897070;">{{ $recommendation['disclaimer'] }}</small>
        </div>

        @if($recommendation['featured']->isNotEmpty())
            <div class="featured-grid">
                @foreach($recommendation['featured'] as $menu)
                    <div class="featured-card">
                        <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                           class="featured-photo">
                            @if($menu->image_path)
                                <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}">
                            @else
                                <span>🍽️</span>
                            @endif
                        </a>
                        <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                           class="card-title">{{ $menu->name }}</a>
                        <div class="card-price" data-menu-price-id="{{ $menu->id }}">
                            Rp. {{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                        <button type="button" class="add-pill-btn" onclick="quickAddAi({{ $menu->id }})">
                            + Tambah
                        </button>
                    </div>
                @endforeach
            </div>
        @endif

        @if($recommendation['others']->isNotEmpty())
            <div class="others-heading">Pilihan Lainnya</div>
            <div class="other-list">
                @foreach($recommendation['others'] as $menu)
                    <div class="other-card">
                        <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                           class="other-thumb">
                            @if($menu->image_path)
                                <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}">
                            @else
                                <span>🍽️</span>
                            @endif
                        </a>
                        <div class="other-info">
                            <a href="{{ route('customer.menu.detail', ['qr_code' => $table->qr_code, 'menu' => $menu->id]) }}"
                               class="card-title">{{ $menu->name }}</a>
                            <div class="card-price" style="margin-bottom:0;" data-menu-price-id="{{ $menu->id }}">
                                Rp. {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                        </div>
                        <button type="button" class="other-add-btn" onclick="quickAddAi({{ $menu->id }})">
                            + Tambah
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <div style="padding:0 15px 12px; display:flex; flex-direction:column; gap:10px;">
        <div class="prompt-chips">
            <button type="button" class="prompt-chip" onclick="sendQuickPrompt('Rekomendasi menu pedas')">🌶️ Menu Pedas</button>
            <button type="button" class="prompt-chip" onclick="sendQuickPrompt('Minuman dingin segar')">🥤 Minuman Dingin</button>
            <button type="button" class="prompt-chip" onclick="sendQuickPrompt('Menu hemat di bawah 20rb')">💰 Hemat &lt; 20rb</button>
            <button type="button" class="prompt-chip" onclick="sendQuickPrompt('Menu pendamping untuk keranjang saya')">🍽️ Pendamping Keranjang</button>
        </div>

        <a href="{{ route('customer.cart.index', ['qr_code' => $table->qr_code]) }}" class="cart-cta">
            Lanjut ke Keranjang (<span id="aiCartCount">{{ $cartCount ?? 0 }}</span> item)
        </a>
    </div>

    <form class="chat-input-bar" id="aiAskForm">
        <input type="text" id="aiPromptInput" placeholder="Tanya AI... (mis: makanan berkuah / hemat 20rb)" maxlength="300" required>
        <button type="submit" class="send-btn" title="Kirim">➤</button>
    </form>
</div>

<div class="ai-feedback-toast" id="aiFeedbackToast"></div>

@include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

<script>
    const aiCsrf = @json(csrf_token());
    const aiAskUrl = @json(route('customer.ai.ask', ['qr_code' => $table->qr_code]));
    const aiAddCartUrl = @json(route('customer.cart.store', ['qr_code' => $table->qr_code]));

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function showAiToast(msg) {
        const el = document.getElementById('aiFeedbackToast');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
        setTimeout(() => el.classList.remove('show'), 3200);
    }

    function quickAddAi(menuId) {
        fetch(aiAddCartUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': aiCsrf,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ menu_id: menuId, quantity: 1 })
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                const countEl = document.getElementById('aiCartCount');
                if (countEl && typeof data.cart_count === 'number') {
                    countEl.textContent = String(data.cart_count);
                }
                showAiToast('✓ ' + (data.message || 'Ditambahkan ke keranjang.'));
            } else {
                showAiToast('⚠️ ' + (data.message || 'Gagal menambahkan menu.'));
            }
        })
        .catch(() => showAiToast('⚠️ Terjadi kesalahan jaringan.'));
    }

    function sendQuickPrompt(text) {
        const input = document.getElementById('aiPromptInput');
        if (input) {
            input.value = text;
            submitAiPrompt(text);
        }
    }

    function submitAiPrompt(promptText) {
        const body = document.getElementById('aiChatBody');
        if (!body || !promptText) return;

        const userBubble = document.createElement('div');
        userBubble.className = 'user-bubble-wrap';
        userBubble.innerHTML = '<div class="user-bubble">' + esc(promptText) + '</div>';
        body.appendChild(userBubble);

        fetch(aiAskUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': aiCsrf,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ prompt: promptText })
        })
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                showAiToast(data.message || 'Gagal meminta rekomendasi.');
                return;
            }

            const note = document.createElement('div');
            note.className = 'ai-note-pill';
            note.innerHTML = '✧ ' + esc(data.reply) + '<br><small style="color:#897070;">' + esc(data.disclaimer) + '</small>';
            body.appendChild(note);

            if (Array.isArray(data.featured) && data.featured.length > 0) {
                const grid = document.createElement('div');
                grid.className = 'featured-grid';
                grid.innerHTML = data.featured.map(m =>
                    '<div class="featured-card">' +
                        '<a href="' + esc(m.detail_url) + '" class="featured-photo">' +
                            (m.image_url ? '<img src="' + esc(m.image_url) + '" alt="' + esc(m.name) + '">' : '<span>🍽️</span>') +
                        '</a>' +
                        '<a href="' + esc(m.detail_url) + '" class="card-title">' + esc(m.name) + '</a>' +
                        '<div class="card-price">' + esc(m.price_formatted) + '</div>' +
                        '<button type="button" class="add-pill-btn" onclick="quickAddAi(' + m.id + ')">+ Tambah</button>' +
                    '</div>'
                ).join('');
                body.appendChild(grid);
            }

            if (Array.isArray(data.others) && data.others.length > 0) {
                const list = document.createElement('div');
                list.className = 'other-list';
                list.innerHTML = data.others.map(m =>
                    '<div class="other-card">' +
                        '<a href="' + esc(m.detail_url) + '" class="other-thumb">' +
                            (m.image_url ? '<img src="' + esc(m.image_url) + '" alt="' + esc(m.name) + '">' : '<span>🍽️</span>') +
                        '</a>' +
                        '<div class="other-info">' +
                            '<a href="' + esc(m.detail_url) + '" class="card-title">' + esc(m.name) + '</a>' +
                            '<div class="card-price" style="margin-bottom:0;">' + esc(m.price_formatted) + '</div>' +
                        '</div>' +
                        '<button type="button" class="other-add-btn" onclick="quickAddAi(' + m.id + ')">+ Tambah</button>' +
                    '</div>'
                ).join('');
                body.appendChild(list);
            }

            window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
        })
        .catch(() => showAiToast('⚠️ Gagal menghubungi Karo Asisten.'));
    }

    document.getElementById('aiAskForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const input = document.getElementById('aiPromptInput');
        const val = (input?.value || '').trim();
        if (!val) return;
        input.value = '';
        submitAiPrompt(val);
    });
</script>

</body>
</html>
