@extends('admin.layout')

@section('content')
    <div id="VueApp" class="invoice-create-page-wrapper" v-cloak>
        <div class="row">
            <div class="col-12">
                <form class="mb-5" action="{{ route('backend.order.store') }}" method="post" @submit="checkValidation">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="user-info-wrapper">
                                        <div class="user-info-add-btn" v-if="selected_customer == null" onclick="showCustomerModal()">
                                            <button type="button" class="choose-user-btn">
                                                <i class="fa-solid fa-user-plus"></i>
                                                Add a customer
                                            </button>
                                        </div>
                                        <div class="customer-info-show" v-else>
                                            <input type="hidden" name="customer_id" v-bind:value="selected_customer.id" id="selected_customer_id">
                                            <p class="bill-to mb-2"><b>Customer Info:</b></p>
                                            <p class="customer-name mb-0">@{{ selected_customer.name }}</p>
                                            <p class="customer-address-1 mb-0 text13" v-if="selected_customer.phone">@{{ selected_customer.phone }}</p>
                                            <p class="customer-address-1 mb-0 text13" v-if="selected_customer.address">@{{ selected_customer.address }}</p>
                                            <a href="javascript:void(0)" onclick="showCustomerModal()" class="cis-btn">Choose a different customer</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3 row justify-content-end align-items-center">
                                        <label for="order_date" class="col-sm-5 col-form-label text-end mobile-text-start">Order Date</label>
                                        <div class="col-sm-7">
                                            <input type="date" id="order_date" class="form-control" name="order_date" value="{{ now()->format('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3 row justify-content-end align-items-center">
                                        <label for="payment_method_id" class="col-sm-5 col-form-label text-end mobile-text-start">Payment Method</label>
                                        <div class="col-sm-7">
                                            <select id="payment_method_id" class="form-select" name="payment_method_id" required>
                                                <option value="">Select method</option>
                                                @foreach ($paymentMethods as $paymentMethod)
                                                    <option value="{{ $paymentMethod->id }}">{{ $paymentMethod->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row justify-content-end align-items-center">
                                        <label for="delivery_charge_id" class="col-sm-5 col-form-label text-end mobile-text-start">
                                            Delivery Charge <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-sm-7">
                                            <select id="delivery_charge_id" class="form-select" name="delivery_charge_id" v-model="delivery_charge_id" @change="syncDeliveryCharge" required>
                                                <option value="">Select delivery charge</option>
                                                @foreach ($deliveryCharges as $deliveryCharge)
                                                    <option value="{{ $deliveryCharge->id }}" data-amount="{{ (float) $deliveryCharge->amount }}">
                                                        {{ $deliveryCharge->name }} ({{ number_format((float) $deliveryCharge->amount, 2) }} TK)
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="number" min="0" step="0.01" class="form-control mt-2" name="delivery_charge_amount" v-model.number="delivery_charge_amount" placeholder="Custom delivery amount">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card inv-create-table-card">
                                <div>
                                    <div class="purchase-table-header order-create-table-header">
                                        <div class="purchase-header-cell">#</div>
                                        <div class="purchase-header-cell">Product</div>
                                        <div class="purchase-header-cell">Available</div>
                                        <div class="purchase-header-cell">Qty</div>
                                        <div class="purchase-header-cell">Sell Price</div>
                                        <div class="purchase-header-cell">Total</div>
                                        <div class="purchase-header-cell"></div>
                                    </div>
                                    <div class="purchase-table-header2">Item Details</div>

                                    <div v-for="(cartItem, cartItemIndex) in cartItems" :key="cartItem.id">
                                        <input type="hidden" name="product_id[]" :value="cartItem.product_id">
                                        <input type="hidden" name="variation_id[]" :value="cartItem.id">

                                        <div class="purchase-item-row order-create-item-row">
                                            <div class="purchase-item-index">@{{ cartItemIndex + 1 }}</div>
                                            <div class="purchase-product-info">
                                                @{{ cartItem.name }}
                                                <small class="d-block text-muted" v-if="cartItem.sku">@{{ cartItem.sku }}</small>
                                            </div>
                                            <div class="purchase-amount-cell justify-content-center">
                                                <span class="purchase-amount-display">@{{ cartItem.available_qty }}</span>
                                            </div>
                                            <div class="purchase-qty-cell">
                                                <input type="number" min="1" :max="cartItem.available_qty" v-model.number="cartItem.qty" name="qty[]" v-on:input="updateQty(cartItemIndex)" class="form-control" placeholder="Qty" required>
                                            </div>
                                            <div class="purchase-price-cell justify-content-center">
                                                <input type="number" min="0" v-model.number="cartItem.sell_price" name="sell_price[]" v-on:input="updateTotals(cartItem)" class="form-control" placeholder="Sell Price" required step="0.01">
                                            </div>
                                            <div class="purchase-amount-cell">
                                                {{-- <label class="small-device-label">Total: </label> --}}
                                                <span class="purchase-amount-display">{{ currencyInfo()['symbol'] }} @{{ formatMoney(cartItem.subtotal) }}</span>
                                            </div>
                                            <div class="purchase-action-cell">
                                                <button class="pci-cart-remove-btn" type="button" @click.stop="removeItem(cartItemIndex)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="add-purchse-item-row position-relative" id="add_item_row_element_wrapper">
                                    <div class="add-item-btn" v-on:click="openSelectItemModal()">
                                        <button type="button" class="add-pur-item-btn">
                                            <i class="fa-solid fa-plus"></i>
                                            Add new item
                                        </button>
                                    </div>
                                    <div class="searchable-input-wrapper position-absolute medicine-search-popup-wrapper" v-if="open_select_item" id="item_search_wrapper_element">
                                        <div class="custom-searcable-input-wrap">
                                            <input type="text" class="form-control" placeholder="Search Products" v-model="item_search" v-on:input="getSearchedItems()" @keydown.enter.prevent>
                                        </div>
                                        <div class="search-product-item-wrapper custom-card-scroll">
                                            <div class="search-product-item d-flex align-items-center justify-content-between" v-for="singleItem in filteredItems" :key="singleItem.id" @click="addItemToCart(singleItem)">
                                                <div class="smi-left">
                                                    <h4 class="mb-0 product-name">@{{ singleItem.name }}</h4>
                                                    <p class="product-sku m-0">@{{ singleItem.sku }}</p>
                                                </div>
                                                <div class="smi-right text-end">
                                                    <p class="m-0"><span class="c-sign">{{ currencyInfo()['symbol'] }}</span> @{{ formatMoney(singleItem.sell_price) }}</p>
                                                    <small class="text-muted">Stock: @{{ singleItem.available_qty }}</small>
                                                </div>
                                            </div>
                                            <div class="text-center text-muted py-3" v-if="filteredItems.length === 0">No products found</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="purchase-create-footer">
                                    <div class="pcf-single-row">
                                        <div class="pcfsr-left"><p class="mb-0">Subtotal</p></div>
                                        <div class="pcfsr-amount"><p class="pcfsra-amount mb-0">{{ currencyInfo()['symbol'] }} @{{ formatMoney(cartSubTotalAmount) }}</p></div>
                                    </div>
                                    <div class="pcf-single-row align-items-center">
                                        <div class="pcfsr-left"><p class="mb-0">Discount</p></div>
                                        <div class="pcfsr-amount">
                                            <div class="order-discount-input">
                                                <span>{{ currencyInfo()['symbol'] }}</span>
                                                <input type="number" min="0" step="0.01" v-model.number="discount_amount" @input="syncDiscount" class="form-control" placeholder="0.00">
                                                <input type="hidden" name="discount" :value="formatMoney(cartDiscountAmount)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pcf-single-row">
                                        <div class="pcfsr-left"><p class="mb-0">Delivery Charge</p></div>
                                        <div class="pcfsr-amount"><p class="pcfsra-amount mb-0">{{ currencyInfo()['symbol'] }} @{{ formatMoney(delivery_charge_amount) }}</p></div>
                                    </div>
                                    <div class="pcf-single-row grand_total">
                                        <div class="pcfsr-left"><p class="mb-0">Grand Total</p></div>
                                        <div class="pcfsr-amount"><p class="pcfsra-amount mb-0">{{ currencyInfo()['symbol'] }} @{{ formatMoney(cartGrandTotalAmount) }}</p></div>
                                    </div>
                                </div>
                                <hr class="mt-2">
                                <div class="pl-4 pr-4">
                                    <div class="box pur_note_box">
                                        <div class="form-group">
                                            <label for="order_note">Notes / Terms</label>
                                            <textarea name="order_note" id="order_note" oninput="auto_grow(this)" class="form-control purchase_note_textarea" placeholder="Enter order notes"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mobile-text-center mb-5">
                        <button type="submit" class="btn btn-primary">Create Order</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="addCustomersModal">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="purchase-customer-search-wrapper">
                            <div class="supplier-search-input">
                                <input type="text" name="search_customer" v-model="customer_search" v-on:input="getCustomers()" placeholder="Type a customer name or phone">
                            </div>
                        </div>
                        <div class="purchase-select-customer-wrapper">
                            <div :class="['purchase-select-customer', { active: selected_customer?.id == customer.id }]" v-for="(customer, customerIndex) in customers" :key="customer.id" @click="changeCustomer(customerIndex)">
                                <div class="supplier-img">
                                    <img v-bind:src="customer.image" v-bind:alt="customer.name">
                                </div>
                                <div class="supplier-info">
                                    <h6 class="name">@{{ customer.name }}</h6>
                                    <p class="s_text">@{{ customer.phone }}</p>
                                    <p class="s_text">@{{ customer.address }}</p>
                                </div>
                            </div>
                            <div class="text-center text-muted py-3" v-if="customers.length === 0">No customers found</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        [v-cloak] { display: none; }
        .searchable-input-wrapper {
            top: 0;
            background: #fff !important;
            width: 97%;
            left: 1.5%;
            z-index: 2;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
            box-shadow: rgb(11 62 185 / 29%) 0 1px 9px;
        }
        .custom-searcable-input-wrap { padding: 10px; }
        .search-product-item-wrapper {
            height: 252px;
            overflow: hidden;
            overflow-y: auto;
            padding-top: 0;
        }
        .search-product-item {
            padding: 10px 25px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
        }
        .search-product-item .smi-left { flex-basis: 60%; }
        .search-product-item .smi-left .product-name {
            display: inline-block;
            margin-right: 15px;
            font-size: 14px;
            letter-spacing: .4px;
        }
        .search-product-item .smi-left .product-sku {
            color: #555;
            font-size: 12px;
        }
        .search-product-item .smi-right p {
            font-size: 14px;
            color: #222;
            font-weight: 600;
        }
        .pur_note_box { padding: 0 20px; }
        .pcf-single-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 20px;
        }
        .pcf-single-row .pcfsr-left { flex-basis: 82%; }
        .pcf-single-row .pcfsr-left p {
            text-align: right;
            font-size: 14px;
            color: #333;
            margin-bottom: 0;
        }
        .pcf-single-row .pcfsr-amount {
            flex-basis: 20%;
            text-align: right;
        }
        .pcf-single-row .pcfsr-amount .pcfsra-amount {
            margin-bottom: 0;
            font-size: 14px;
            color: #222;
            font-weight: 500;
            padding-right: 5px;
        }
        .pci-cart-remove-btn {
            background-color: transparent;
            border: none;
            color: #ff5c5c;
        }
        .inv-create-table-card {
            overflow: visible;
        }
        .order-create-table-header {
            grid-template-columns: 46px minmax(240px, 1.6fr) 96px 112px 140px 150px 48px;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 8px 8px 0 0;
        }
        .order-create-item-row {
            grid-template-columns: 46px minmax(240px, 1.6fr) 96px 112px 140px 150px 48px;
            gap: 10px;
            padding: 12px 14px;
        }
        .order-create-table-header .purchase-header-cell:nth-child(2),
        .order-create-item-row .purchase-product-info {
            justify-content: flex-start;
        }
        .order-create-item-row .purchase-product-info {
            align-items: flex-start;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
            line-height: 1.35;
        }
        .order-create-item-row .purchase-qty-cell .form-control,
        .order-create-item-row .purchase-price-cell .form-control {
            min-width: 0;
            width: 100%;
            text-align: center;
        }
        .order-create-item-row .purchase-amount-display {
            white-space: nowrap;
        }
        .order-discount-input {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 150px;
        }
        .order-discount-input span {
            color: #6b7280;
            font-weight: 600;
        }
        .order-discount-input .form-control {
            height: 34px;
            text-align: right;
        }
        @media (max-width: 991.98px) {
            .order-create-table-header { display: none; }
            .order-create-item-row {
                display: block;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                margin: 12px;
                padding: 0;
                background: #fff;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }
            .order-create-item-row:hover { background: #fff; }
            .order-create-item-row .purchase-item-index {
                position: absolute;
                top: 12px;
                left: 12px;
                z-index: 1;
            }
            .order-create-item-row .purchase-product-info {
                padding: 12px 48px 12px 42px;
                border-bottom: 1px solid #f3f4f6;
                margin: 0;
            }
            .order-create-item-row .purchase-action-cell {
                position: absolute;
                top: 12px;
                right: 8px;
            }
            .order-create-item-row .purchase-amount-cell,
            .order-create-item-row .purchase-price-cell,
            .order-create-item-row .purchase-qty-cell {
                display: flex !important;
                align-items: center;
                justify-content: space-between !important;
                padding: 8px 12px 0 12px;
                gap: 12px;
            }
            .order-create-item-row .purchase-amount-cell:last-of-type {
                padding-bottom: 12px;
            }
            .order-create-item-row .purchase-qty-cell .form-control,
            .order-create-item-row .purchase-price-cell .form-control {
                max-width: 170px;
            }
            .order-discount-input {
                width: 150px;
            }
        }
    </style>
@endsection

@section('js_plugins')
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
@endsection

@section('js')
    <script>
        function showCustomerModal() {
            $("#addCustomersModal").modal('show');
            setTimeout(function () {
                $("#addCustomersModal input[name=search_customer]")[0].focus();
            }, 300);
        }

        var { createApp } = Vue;
        var vueApp = createApp({
            data() {
                return {
                    customer_search: '',
                    customers: [],
                    selected_customer: null,
                    filteredItems: [],
                    cartItems: [],
                    item_search: '',
                    open_select_item: false,
                    delivery_charge_id: '',
                    delivery_charge_amount: 0,
                    discount_amount: 0,
                }
            },
            computed: {
                cartSubTotalAmount() {
                    return this.cartItems.reduce((total, item) => total + (parseFloat(item.subtotal) || 0), 0);
                },
                cartDiscountAmount() {
                    const discount = parseFloat(this.discount_amount) || 0;
                    return Math.min(Math.max(discount, 0), this.cartSubTotalAmount);
                },
                cartGrandTotalAmount() {
                    return Math.max(0, this.cartSubTotalAmount - this.cartDiscountAmount + (parseFloat(this.delivery_charge_amount) || 0));
                }
            },
            methods: {
                formatMoney(amount) {
                    return (parseFloat(amount) || 0).toFixed(2);
                },
                getCustomers() {
                    axios
                        .get('{{ route('backend.order.get-all-customers') }}?q=' + encodeURIComponent(this.customer_search))
                        .then(response => (this.customers = response.data.customers || []));
                },
                changeCustomer(index) {
                    this.selected_customer = this.customers[index];
                    $("#addCustomersModal").modal('hide');
                },
                getSearchedItems() {
                    axios
                        .get('{{ route('backend.order.get-all-products') }}?q=' + encodeURIComponent(this.item_search))
                        .then(response => (this.filteredItems = response.data.variations || []));
                },
                openSelectItemModal() {
                    this.open_select_item = !this.open_select_item;
                    this.item_search = '';
                    this.getSearchedItems();
                },
                addItemToCart(item) {
                    const variationId = Number(item.id);
                    let exists = this.cartItems.find(cartItem => Number(cartItem.id) === variationId);

                    if (exists) {
                        exists.qty = Math.min((parseInt(exists.qty) || 0) + 1, parseInt(exists.available_qty) || 0);
                        this.updateTotals(exists);
                    } else {
                        const newItem = {
                            ...item,
                            id: variationId,
                            product_id: Number(item.product_id),
                            qty: 1,
                            sell_price: parseFloat(item.sell_price) || 0,
                            available_qty: parseInt(item.available_qty) || 0,
                            subtotal: 0,
                        };
                        this.updateTotals(newItem);
                        this.cartItems.push(newItem);
                    }

                    this.open_select_item = false;
                },
                updateQty(index) {
                    let item = this.cartItems[index];
                    item.qty = parseInt(item.qty) || 0;
                    if (item.qty < 1) {
                        item.qty = 1;
                    }
                    if (item.available_qty && item.qty > item.available_qty) {
                        item.qty = item.available_qty;
                        showErrorAlert('Oops!', `Only ${item.available_qty} stock available for "${item.name}"`);
                    }
                    this.updateTotals(item);
                    this.syncDiscount();
                },
                updateTotals(product) {
                    product.qty = parseInt(product.qty) || 0;
                    product.sell_price = parseFloat(product.sell_price) || 0;
                    product.subtotal = product.qty * product.sell_price;
                },
                removeItem(index) {
                    this.cartItems.splice(index, 1);
                    this.syncDiscount();
                },
                syncDeliveryCharge() {
                    const selected = document.querySelector('#delivery_charge_id option:checked');
                    this.delivery_charge_amount = selected ? parseFloat(selected.dataset.amount || 0) : 0;
                },
                syncDiscount() {
                    this.discount_amount = parseFloat(this.discount_amount) || 0;
                    if (this.discount_amount < 0) {
                        this.discount_amount = 0;
                    }
                    if (this.discount_amount > this.cartSubTotalAmount) {
                        this.discount_amount = this.cartSubTotalAmount;
                    }
                },
                checkValidation(e) {
                    e.preventDefault();
                    const form = e.target;
                    this.syncDiscount();

                    if (!$("#selected_customer_id").val()) {
                        showErrorAlert('Oops!', 'Please select a customer!');
                        return;
                    }
                    if (!this.delivery_charge_id) {
                        showErrorAlert('Oops!', 'Please select a delivery charge!');
                        return;
                    }
                    if (this.cartItems.length <= 0) {
                        showErrorAlert('Oops!', 'Please add at least 1 item!');
                        return;
                    }
                    if (this.cartDiscountAmount > this.cartSubTotalAmount) {
                        showErrorAlert('Oops!', 'Discount cannot be greater than subtotal!');
                        return;
                    }
                    for (let item of this.cartItems) {
                        if (!item.qty || item.qty <= 0) {
                            showErrorAlert('Oops!', `Quantity for "${item.name}" should be greater than 0!`);
                            return;
                        }
                        if (item.qty > item.available_qty) {
                            showErrorAlert('Oops!', `Insufficient stock for "${item.name}"`);
                            return;
                        }
                    }

                    this.submitForm(form);
                },
                submitForm(form) {
                    var formData = new FormData(form);
                    var url = form.getAttribute('action');
                    formPost(url, formData, function (res) {
                        if (res.status == 200) {
                            showSuccessAlert('Success', res.message || 'Order created successfully').then(() => {
                                window.location.href = "{{ route('backend.order.index') }}";
                            });
                        } else {
                            showErrorAlert('Error', res.message);
                        }
                    }, 'show_input_error');
                }
            },
            created() {
                document.addEventListener('click', function(event) {
                    const wrapper = document.querySelector('#add_item_row_element_wrapper');
                    if (wrapper && !wrapper.contains(event.target)) {
                        vueApp.open_select_item = false;
                    }
                });
            },
            mounted() {
                this.getCustomers();
                this.getSearchedItems();
            }
        }).mount('#VueApp');
    </script>
@endsection
