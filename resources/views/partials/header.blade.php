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
            <a href="{{ route('frontend.wishlist') }}">
                <i class="fa-regular fa-heart"></i><span><small>Favorites</small>Wishlist</span></a><a
                href="{{ route('frontend.cart.index') }}"><i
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
            href="{{ route('frontend.collections') }}">Collections</a><a
            href="{{ route('frontend.contact') }}">Contact</a>
    </div>
</nav>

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
