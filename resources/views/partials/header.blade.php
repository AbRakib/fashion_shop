@php $cartCount = count(session('cart', [])); @endphp
<div class="market-top">
    <div><span><b>SALE</b> Discover great deals for every day</span><span>✦ Find something you love on your next
            order</span><a href="{{ route('frontend.contact') }}">Help &nbsp; | &nbsp; Contact us</a></div>
</div>
<header class="market-header">
    <div class="market-header-inner">
        <a class="market-logo" href="{{ route('frontend.home') }}"><img
                src="{{ $global_company?->show_image ?: asset('images/logo/logo.png') }}"
                alt="{{ $global_company?->name ?? 'Store' }}"></a>
        <form class="market-search" data-suggestions-url="{{ route('frontend.search.suggestions') }}"
            action="{{ route('frontend.shop') }}" method="get">
            <div class="market-search-category"><select name="category_id" aria-label="Category">
                    <option value="">All Categories</option>
                    @foreach ($global_categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="market-search-picker" hidden><button type="button" class="market-search-picker-toggle"
                        aria-expanded="false" aria-controls="search-category-options"><span>All Categories</span><i
                            class="fa-solid fa-angle-down" aria-hidden="true"></i></button>
                    <div class="market-search-options" id="search-category-options" hidden><button type="button"
                            class="is-selected" data-value="">All Categories</button>
                        @foreach ($global_categories as $category)
                            <button type="button" data-value="{{ $category->id }}"><span
                                    class="market-option-name">{{ $category->name }}</span><span
                                    class="market-option-count"
                                    aria-label="{{ $category->products_count }} products">{{ $category->products_count }}</span></button>
                        @endforeach
                    </div>
                </div>
            </div><input type="search" name="search" placeholder="Search for products, brands and more..."
                aria-label="Search products" autocomplete="off" aria-controls="search-suggestions"
                aria-expanded="false">
            <div class="market-search-suggestions" id="search-suggestions" aria-live="polite" hidden></div><button
                aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="market-actions">
            @if (Auth::guard('customer')->check())
                <a href="{{ route('frontend.customer.account') }}"><i
                    class="fa-regular fa-user"></i><span><small>Hello</small>Account</span></a>@else<a
                    href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i
                        class="fa-regular fa-user"></i><span><small>Hello, Sign in</small>Account</span></a>
            @endif
            <a href="{{ route('frontend.wishlist') }}" @guest('customer') data-bs-toggle="modal" data-bs-target="#loginModal" @endguest>
                <i class="fa-regular fa-heart"></i><span><small>Favorites</small>Wishlist</span></a><a
                href="{{ route('frontend.checkout') }}" class="cart-drawer-trigger" aria-haspopup="dialog" aria-controls="cart-drawer"><i
                    class="fa-solid fa-bag-shopping"></i><span><small>Cart</small><span
                        class="cart-count">{{ $cartCount }}</span></span></a>
        </div>
    </div>
</header>
<nav class="market-nav">
    <div>
        <div class="market-menu-wrap">
            <button type="button" class="market-menu-toggle" aria-expanded="false" aria-controls="market-mega-menu"><i
                    class="fa-solid fa-bars"></i> <span>All Categories</span> <i
                    class="fa-solid fa-angle-down market-menu-chevron"></i></button>
            <div class="market-mega-menu" id="market-mega-menu" hidden>
                <div class="market-mega-list" aria-label="Categories">
                    @foreach ($global_categories as $category)
                        <button type="button" class="market-mega-category {{ $loop->first ? 'is-active' : '' }}"
                            data-panel="market-category-{{ $category->id }}"
                            aria-controls="market-category-{{ $category->id }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"><img
                                src="{{ $category->show_image }}" alt=""><span>{{ $category->name }}</span><i
                                class="fa-solid fa-angle-right" aria-hidden="true"></i></button>
                    @endforeach
                </div>
                <div class="market-mega-content">
                    @forelse($global_categories as $category)
                        <section class="market-mega-panel" id="market-category-{{ $category->id }}"
                            {{ $loop->first ? '' : 'hidden' }}>
                            <div class="market-mega-heading">
                                <div>
                                    <h2>{{ $category->name }}</h2><span>{{ $category->subcategories->count() }}
                                        subcategories</span>
                                </div><a href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">View All
                                    {{ $category->name }} <i class="fa-solid fa-angle-right"></i></a>
                            </div>
                            <div class="market-mega-links">
                                @forelse($category->subcategories as $subcategory)
                                    <a href="{{ route('frontend.shop', ['sub_category_id' => $subcategory->id]) }}"><img
                                            src="{{ $subcategory->show_image }}"
                                            alt=""><span>{{ $subcategory->name }}</span><i
                                        class="fa-solid fa-angle-right" aria-hidden="true"></i></a>@empty<p>No
                                        subcategories available yet.</p>
                                @endforelse
                            </div>
                        </section>
                    @empty <p class="market-mega-empty">Categories are coming soon.</p>
                    @endforelse
                </div>
            </div>
        </div><a href="{{ route('frontend.home') }}">Home</a><a href="{{ route('frontend.shop') }}">Shop</a><a
            href="{{ route('frontend.contact') }}">Contact</a><a class="market-outlet-link" href="{{ route('frontend.outlets') }}"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Outlets</a>
    </div>
</nav>


<div class="cart-drawer-backdrop" hidden></div>
<aside id="cart-drawer" class="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" aria-hidden="true" inert>
    <div class="cart-drawer-header"><h2 id="cart-drawer-title"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Shopping Cart <span class="cart-drawer-count">{{ $cartCount }}</span></h2><button type="button" class="cart-drawer-close" aria-label="Close cart">&times;</button></div>
    <div class="cart-drawer-items" aria-live="polite">@include('partials.loading-skeleton', ['label' => 'Loading cart'])</div>
    <template id="cart-skeleton">@include('partials.loading-skeleton', ['label' => 'Loading cart'])</template>
    <div class="cart-drawer-footer">
        <div class="cart-drawer-summary"><span>Subtotal</span><strong class="cart-drawer-subtotal">৳0</strong></div>
        <div class="cart-drawer-summary cart-drawer-total"><span>Total</span><strong class="cart-drawer-total-value">৳0</strong></div>
        <div class="cart-drawer-actions"><a href="{{ route('frontend.checkout') }}" class="cart-drawer-view"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> View Cart</a><a href="{{ route('frontend.checkout') }}" class="cart-drawer-checkout">Checkout <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        <div class="cart-drawer-secure"><i class="fa-solid fa-lock" aria-hidden="true"></i> Secure Checkout</div>
    </div>
</aside>
<style>
.cart-drawer-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1090}.cart-drawer-backdrop[hidden]{display:none}.cart-drawer{position:fixed;z-index:1091;right:0;top:0;height:100dvh;width:min(448px,100%);background:#fff;display:flex;flex-direction:column;transform:translateX(100%);transition:transform .25s ease;box-shadow:0 0 24px #0002;color:#111827}.cart-drawer.is-open{transform:translateX(0)}.cart-drawer-header{background:#ff6000;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:20px;height:70px;flex-shrink:0}.cart-drawer-header h2{font-size:20px;font-weight:700;margin:0;color:inherit}.cart-drawer-header h2 i{font-size:17px;margin-right:8px}.cart-drawer-count{font-size:13px;background:#ffffff45;border-radius:20px;padding:3px 9px;margin-left:5px}.cart-drawer-close{border:0;background:none;color:white;font-size:27px;line-height:1;cursor:pointer}.cart-drawer-items{flex:1;overflow:auto;padding:16px 20px}.cart-drawer-item{display:flex;gap:12px;margin-bottom:20px;position:relative}.cart-drawer-item img{width:64px;height:64px;object-fit:cover;border-radius:8px}.cart-drawer-item-main{flex:1;min-width:0}.cart-drawer-item-name{font-size:15px;font-weight:600;margin:0;padding-right:30px}.cart-drawer-item-meta{font-size:13px;color:#94a3b8}.cart-drawer-item-bottom{display:flex;justify-content:space-between;align-items:center;margin-top:8px}.cart-drawer-quantity{display:flex;border:1px solid #e1e5eb;border-radius:6px;overflow:hidden}.cart-drawer-quantity button,.cart-drawer-quantity span{height:32px;min-width:32px;border:0;background:#fff;text-align:center;line-height:32px}.cart-drawer-quantity button{cursor:pointer;color:#64748b;font-size:18px}.cart-drawer-quantity button:disabled{opacity:.4}.cart-drawer-quantity span{border-left:1px solid #e1e5eb;border-right:1px solid #e1e5eb}.cart-drawer-remove{position:absolute;top:0;right:0;border:0;background:none;color:#64748b;cursor:pointer;font-size:15px;padding:4px}.cart-drawer-footer{background:#f8f9fa;border-top:1px solid #e5e7eb;padding:20px;flex-shrink:0}.cart-drawer-summary{display:flex;justify-content:space-between;padding:10px 0;color:#64748b;border-bottom:1px solid #eee}.cart-drawer-summary strong,.cart-drawer-total{color:#111827}.cart-drawer-total{font-weight:700;border:0}.cart-drawer-total strong{font-size:20px}.cart-drawer-actions{display:flex;gap:12px;margin-top:10px}.cart-drawer-actions a{flex:1;text-align:center;padding:12px 5px;border-radius:10px;font-weight:700;text-decoration:none}.cart-drawer-view{border:2px solid #ff6000;color:#ff6000}.cart-drawer-checkout{background:#ff6000;color:white}.cart-drawer-secure{text-align:center;color:#94a3b8;font-size:12px;margin-top:18px}.cart-drawer-secure i{margin-right:6px}.cart-drawer-error{color:#b91c1c;font-size:14px}@media(prefers-reduced-motion:reduce){.cart-drawer{transition:none}}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const trigger = document.querySelector('.cart-drawer-trigger'), drawer = document.getElementById('cart-drawer'), backdrop = document.querySelector('.cart-drawer-backdrop');
    const items = drawer.querySelector('.cart-drawer-items'), close = drawer.querySelector('.cart-drawer-close');
    const money = value => '৳' + Number(value || 0).toLocaleString(undefined, {maximumFractionDigits: 2});
    let previousOverflow = '', previousFocus = null;
    function setOpen(open) {
        if (open && !drawer.classList.contains('is-open')) {
            previousOverflow = document.body.style.overflow;
            previousFocus = document.activeElement;
        }
        drawer.classList.toggle('is-open', open); drawer.setAttribute('aria-hidden', String(!open)); drawer.inert = !open; backdrop.hidden = !open;
        document.body.style.overflow = open ? 'hidden' : previousOverflow;
        if (open) { loadCart(); close.focus({preventScroll: true}); }
        else if (previousFocus && previousFocus.isConnected) previousFocus.focus({preventScroll: true});
    }
    async function loadCart() {
        items.setAttribute('aria-busy', 'true');
        items.innerHTML = document.getElementById('cart-skeleton').innerHTML;
        try {
            const response = await fetch(@json(route('frontend.cart.index')), {headers: {'Accept': 'application/json'}});
            if (!response.ok) throw new Error();
            const data = await response.json(); items.replaceChildren(); let total = 0;
            document.querySelectorAll('.cart-count, .cart-drawer-count').forEach(el => el.textContent = data.cart_count);
            if (!data.items.length) { const empty = document.createElement('p'); empty.textContent = 'Your cart is empty.'; items.append(empty); }
            data.items.forEach(product => {
                const price = Number(product.price), quantity = Number(product.quantity); total += price * quantity;
                const row = document.createElement('div'); row.className = 'cart-drawer-item';
                const image = document.createElement('img'); image.src = product.image; image.alt = '';
                const main = document.createElement('div'); main.className = 'cart-drawer-item-main';
                const name = document.createElement('p'); name.className = 'cart-drawer-item-name'; name.textContent = product.name;
                const meta = document.createElement('div'); meta.className = 'cart-drawer-item-meta'; meta.textContent = money(price) + ' × ' + quantity + (product.variation_item ? ' · ' + product.variation_item : '');
                const bottom = document.createElement('div'); bottom.className = 'cart-drawer-item-bottom';
                const controls = document.createElement('div'); controls.className = 'cart-drawer-quantity';
                const minus = document.createElement('button'); minus.type = 'button'; minus.textContent = '−'; minus.setAttribute('aria-label', 'Decrease quantity of ' + product.name); minus.disabled = quantity <= 1;
                const count = document.createElement('span'); count.textContent = quantity;
                const plus = document.createElement('button'); plus.type = 'button'; plus.textContent = '+'; plus.setAttribute('aria-label', 'Increase quantity of ' + product.name);
                minus.onclick = () => update(product.id, quantity - 1); plus.onclick = () => update(product.id, quantity + 1);
                controls.append(minus, count, plus); const line = document.createElement('strong'); line.textContent = money(price * quantity); bottom.append(controls, line);
                const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'cart-drawer-remove'; remove.setAttribute('aria-label', 'Remove ' + product.name); const removeIcon = document.createElement('i'); removeIcon.className = 'fa-regular fa-trash-can'; removeIcon.setAttribute('aria-hidden', 'true'); remove.append(removeIcon); remove.onclick = () => update(product.id, 0);
                main.append(name, meta, bottom, remove); row.append(image, main); items.append(row);
            });
            drawer.querySelector('.cart-drawer-subtotal').textContent = money(total); drawer.querySelector('.cart-drawer-total-value').textContent = money(total);
        } catch (_) { items.textContent = 'Unable to load your cart. Please try again.'; }
        finally { items.setAttribute('aria-busy', 'false'); }
    }
    async function update(id, quantity) {
        items.style.pointerEvents = 'none';
        try {
            const url = quantity ? @json(route('frontend.cart.update')) : @json(route('frontend.cart.remove')) + '?' + new URLSearchParams({id});
            const options = quantity ? {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())}, body: JSON.stringify({id, quantity})} : {headers: {'Accept': 'application/json'}};
            const response = await fetch(url, options); if (!response.ok) throw new Error();
            await loadCart(); if (typeof getData === 'function') getData();
        } catch (_) { const error = document.createElement('p'); error.className = 'cart-drawer-error'; error.textContent = 'Unable to update your cart. Please try again.'; items.prepend(error); }
        finally { items.style.pointerEvents = ''; }
    }
    document.addEventListener('cart:open', () => setOpen(true));
    trigger.addEventListener('click', event => { event.preventDefault(); setOpen(true); }); close.addEventListener('click', () => setOpen(false)); backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => { if (!drawer.classList.contains('is-open')) return; if (event.key === 'Escape') setOpen(false); if (event.key === 'Tab') { const focusable = [...drawer.querySelectorAll('button:not(:disabled), a[href]')]; const first = focusable[0], last = focusable[focusable.length - 1]; if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); } else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); } } });
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.querySelector('.market-search');
        const searchInput = searchForm.querySelector('input[name="search"]');
        const suggestions = document.getElementById('search-suggestions');
        let timer, controller, sequence = 0;

        function hideSuggestions() {
            suggestions.hidden = true;
            searchInput.setAttribute('aria-expanded', 'false');
        }

        function updateSuggestions() {
            clearTimeout(timer);
            if (controller) controller.abort();
            const requestSequence = ++sequence;
            const query = searchInput.value.trim();
            if (!query) {
                hideSuggestions();
                return;
            }
            timer = setTimeout(async () => {
                controller = new AbortController();
                const params = new URLSearchParams({
                    search: query,
                    category_id: searchForm.elements.category_id.value
                });
                try {
                    const response = await fetch(searchForm.dataset.suggestionsUrl + '?' + params, {
                        signal: controller.signal,
                        headers: {
                            Accept: 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('Search failed');
                    const products = await response.json();
                    if (requestSequence !== sequence) return;
                    suggestions.replaceChildren();
                    const heading = document.createElement('div');
                    heading.className = 'market-suggestions-heading';
                    heading.textContent = 'Suggestions';
                    suggestions.appendChild(heading);
                    if (!products.length) {
                        const empty = document.createElement('p');
                        empty.className = 'market-suggestions-empty';
                        empty.textContent = 'No products found.';
                        suggestions.appendChild(empty);
                    }
                    products.forEach(product => {
                        const link = document.createElement('a');
                        link.className = 'market-suggestion';
                        link.href = product.url;
                        const image = document.createElement('img');
                        image.src = product.image;
                        image.alt = '';
                        const content = document.createElement('span');
                        content.className = 'market-suggestion-content';
                        const name = document.createElement('strong');
                        name.textContent = product.name;
                        const prices = document.createElement('span');
                        prices.className = 'market-suggestion-prices';
                        if (product.base_price > product.sell_price) {
                            const old = document.createElement('del');
                            old.textContent = '৳' + Number(product.base_price)
                                .toLocaleString();
                            prices.appendChild(old);
                        }
                        const price = document.createElement('span');
                        price.textContent = '৳' + Number(product.sell_price)
                        .toLocaleString();
                        prices.appendChild(price);
                        const arrow = document.createElement('span');
                        arrow.className = 'market-suggestion-arrow';
                        arrow.setAttribute('aria-hidden', 'true');
                        arrow.textContent = '›';
                        content.append(name, prices);
                        link.append(image, content, arrow);
                        suggestions.appendChild(link);
                    });
                    suggestions.hidden = false;
                    searchInput.setAttribute('aria-expanded', 'true');
                } catch (error) {
                    if (error.name !== 'AbortError' && requestSequence === sequence)
                        hideSuggestions();
                }
            }, 250);
        }
        searchInput.addEventListener('input', updateSuggestions);
        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim()) updateSuggestions();
        });
        searchForm.elements.category_id.addEventListener('change', updateSuggestions);
        document.addEventListener('click', event => {
            if (!searchForm.contains(event.target)) {
                ++sequence;
                if (controller) controller.abort();
                clearTimeout(timer);
                hideSuggestions();
            }
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                ++sequence;
                clearTimeout(timer);
                if (controller) controller.abort();
                hideSuggestions();
            }
        });
        const category = document.querySelector('.market-search-category');
        const select = category.querySelector('select');
        const picker = category.querySelector('.market-search-picker');
        const pickerToggle = picker.querySelector('.market-search-picker-toggle');
        const options = picker.querySelector('.market-search-options');
        select.hidden = true;
        picker.hidden = false;

        function closePicker() {
            options.hidden = true;
            pickerToggle.setAttribute('aria-expanded', 'false');
        }
        pickerToggle.addEventListener('click', () => {
            options.hidden = !options.hidden;
            pickerToggle.setAttribute('aria-expanded', String(!options.hidden));
        });
        options.querySelectorAll('button').forEach(button => button.addEventListener('click', () => {
            select.value = button.dataset.value;
            select.dispatchEvent(new Event('change', {
                bubbles: true
            }));
            pickerToggle.querySelector('span').textContent = button.querySelector(
                '.market-option-name')?.textContent || button.textContent;
            options.querySelectorAll('button').forEach(item => item.classList.toggle('is-selected',
                item === button));
            closePicker();
            pickerToggle.focus();
        }));
        document.addEventListener('click', event => {
            if (!category.contains(event.target)) closePicker();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !options.hidden) {
                closePicker();
                pickerToggle.focus();
            }
        });
        const wrap = document.querySelector('.market-menu-wrap');
        const toggle = wrap.querySelector('.market-menu-toggle');
        const menu = wrap.querySelector('.market-mega-menu');

        function setOpen(open) {
            menu.hidden = !open;
            toggle.setAttribute('aria-expanded', String(open));
        }

        function activate(button) {
            wrap.querySelectorAll('.market-mega-category').forEach(item => {
                const active = item === button;
                item.classList.toggle('is-active', active);
                item.setAttribute('aria-expanded', String(active));
                document.getElementById(item.dataset.panel).hidden = !active;
            });
        }
        toggle.addEventListener('click', () => setOpen(menu.hidden));
        wrap.addEventListener('mouseenter', () => {
            if (window.matchMedia('(hover: hover)').matches) setOpen(true);
        });
        wrap.addEventListener('mouseleave', () => {
            if (window.matchMedia('(hover: hover)').matches) setOpen(false);
        });
        wrap.querySelectorAll('.market-mega-category').forEach(button => {
            button.addEventListener('mouseenter', () => activate(button));
            button.addEventListener('focus', () => activate(button));
            button.addEventListener('click', () => activate(button));
        });
        document.addEventListener('click', event => {
            if (!wrap.contains(event.target)) setOpen(false);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !menu.hidden) {
                setOpen(false);
                toggle.focus();
            }
        });
    });
</script>
