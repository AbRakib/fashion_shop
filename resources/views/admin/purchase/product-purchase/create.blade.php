@extends('admin.layout')

@section('content')
    @php
        $isEditMode = isset($purchase);
    @endphp
    <div id="VueApp" class="invoice-create-page-wrapper" v-cloak>
        <div class="row">
            <div class="col-12">
                <form class="mb-5" action="{{ $isEditMode ? route('backend.purchase.update', $purchase->id) : route('backend.purchase.store') }}" method="post" @submit="checkValidation">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="user-info-wrapper">
                                        <div class="user-info-add-btn " v-if="selected_supplier == null" onclick="showSupplierModal()">
                                            <button type="button" class="choose-user-btn">
                                                <i class="fa-solid fa-user-plus"></i>
                                                Add a supplier
                                            </button>
                                        </div>
                                        <div class="customer-info-show " v-else>
                                            <input type="hidden" name="supplier_id" v-bind:value="selected_supplier.id" id="selected_supplier_id">
                                            <p class="bill-to mb-2"><b>Supplier Info:</b></p>
                                            <p class="customer-company-name mb-0 text13" v-if="selected_supplier.company_name != '' ">@{{ selected_supplier.company_name }}</p>
                                            <p class="customer-name mb-0" v-if="selected_supplier.name != ''">@{{ selected_supplier.name }}</p>
                                            <p class="customer-address-1 mb-0 text13" v-if="selected_supplier.phone != '' ">@{{ selected_supplier.phone }}</p>
                                            <a href="javascript:void(0)" onclick="showSupplierModal()" class="cis-btn">Choose a different supplier</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3 row justify-content-end align-items-center">
                                        <label for="purchase_date" class="col-sm-6 col-form-label text-end mobile-text-start">Purchase Date</label>
                                        <div class="col-sm-6">
                                            <input type="date" id="purchase_date" class="datepicker-default form-control" name="purchase_date" placeholder="Purchase Date" value="{{ $isEditMode ? \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d') : now()->format('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="row justify-content-end align-items-center">
                                        <label for="payment_date" class="col-sm-6 col-form-label text-end mobile-text-start">Payment Date</label>
                                        <div class="col-sm-6">
                                            <input type="date" id="payment_date" class="datepicker-default form-control" name="payment_date" placeholder="Payment Date" value="{{ $isEditMode && $purchase->payment_date ? \Carbon\Carbon::parse($purchase->payment_date)->format('Y-m-d') : now()->format('Y-m-d') }}" required>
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
                                    <div class="purchase-table-header">
                                        <div class="purchase-header-cell">#</div>
                                        <div class="purchase-header-cell">Product</div>
                                        <div class="purchase-header-cell">Qty</div>
                                        <div class="purchase-header-cell">Unit Price</div>
                                        <div class="purchase-header-cell">Sell Price</div>
                                        <div class="purchase-header-cell">Total</div>
                                        <div class="purchase-header-cell"></div>
                                    </div>
                                    <div class="purchase-table-header2">Item Details</div>

                                    <div v-for="(cartItem, cartItemIndex) in cartItems" :key="cartItem.id">
                                        <input type="hidden" name="product_id[]" :value="cartItem.product_id">
                                        <input type="hidden" :name="'variation_id[]'" :value="cartItem.id">

                                        <div class="purchase-item-row">

                                            <div class="purchase-item-index">@{{ cartItemIndex + 1 }}</div>
                                            <div class="purchase-product-info">
                                                @{{ cartItem.name }}
                                            </div>

                                            <div class="purchase-qty-cell">
                                                <input type="number" min="1" v-model.number="cartItem.qty" name="qty[]" v-on:input="updateQty(cartItemIndex)" class="form-control" placeholder="Qty" required>
                                            </div>

                                            <div class="purchase-price-cell justify-content-center">
                                                <input type="number" min="0" v-model="cartItem.cost_price" name="cost_price[]" v-on:input="updatePrice(cartItemIndex)" class="form-control" placeholder="Unit Price" required step="any">
                                            </div>

                                            <div class="purchase-price-cell justify-content-center">
                                                <input type="number" min="0" v-model="cartItem.sell_price" name="sell_price[]" class="form-control" placeholder="Sell Price" required step="any">
                                            </div>

                                            <div class="purchase-amount-cell">
                                                <div>
                                                    <label class="small-device-label">Total: </label>
                                                    <span class="purchase-amount-display">
                                                        {{ currencyInfo()['symbol'] }} @{{ cartItem.subtotal }}
                                                    </span>
                                                </div>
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
                                            <input type="text" class="form-control" placeholder="Search Products" v-model="item_search" v-on:input="searchProducts()" @keydown.enter.prevent>
                                        </div>
                                        <div class="search-product-item-wrapper custom-card-scroll">
                                            <div class="search-product-item d-flex align-items-center justify-content-between" v-for="singleItem in filteredItems" :key="singleItem.id" @click="addItemToCart(singleItem)">
                                                <div class="smi-left">
                                                    <h4 class="mb-0 product-name">@{{ singleItem.name }}
                                                        <span class="product-variation variable" v-if="singleItem.type == 1">Variable</span>
                                                    </h4>
                                                    <p class="product-sku m-0">@{{ singleItem.sku }}</p>
                                                </div>
                                                <div class="smi-right">
                                                    <p class="m-0"><span class="c-sign">{{ currencyInfo()['symbol'] }}</span> @{{ singleItem.cost_price }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="purchase-create-footer">
                                    <div class="pcf-single-row grand_total">
                                        <div class="pcfsr-left">
                                            <p class="mb-0">Grand Total</p>
                                        </div>
                                        <div class="pcfsr-amount">
                                            <p class="pcfsra-amount mb-0">
                                                <span class="c-sign">{{ currencyInfo()['symbol'] }}</span>
                                                <span class="subtotal-amount">@{{ cartGrandTotalAmount }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <hr class="mt-2">
                                <div class="pl-4 pr-4">
                                    <div class="box pur_note_box">
                                        <div class="form-group">
                                            <label for="purchase_note">Notes / Terms</label>
                                            <textarea name="purchase_note" id="purchase_note" oninput="auto_grow(this)" class="form-control purchase_note_textarea" placeholder="Enter purchase notes">{{ $purchase->note ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mobile-text-center mb-5">
                        <button type="submit" class="btn btn-primary">{{ $isEditMode ? 'Update Purchase' : 'Save Purchase' }}</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="addSuppliersModal">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Supplier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="purchase-customer-search-wrapper">
                            <div class="supplier-search-input">
                                <input type="text" name="search_supplier" v-model="supplier_search" v-on:input="getSuppliers()" class="" placeholder="Type a supplier name">
                            </div>
                        </div>
                        <div class="purchase-select-customer-wrapper">
                            <div :class="['purchase-select-customer', { active: selected_supplier?.id == supplier.id }]" v-for="(supplier, supplierIndex) in suppliers" :key="supplier.id" @click="changesupplier(supplierIndex)">
                                <div class="supplier-img">
                                    <img v-bind:src="supplier.image"
                                         v-bind:alt="supplier.name">
                                </div>
                                <div class="supplier-info">
                                    <h6 class="name">@{{ supplier.company_name }}</h6>
                                    <p class="s_text">@{{ supplier.name }}</p>
                                    <p class="s_text">@{{ supplier.phone }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page_modals')
    
@endsection

@section('css')
    <style>
        [v-cloak]{
            display: none;
        }
        .searchable-input-wrapper{
            top: 0px;
            background: #fff !important;
            width: 97%;
            left: 1.5%;
            z-index: 2;
            border: 1px solid #ddd;
            border-radius: 0px 0px 10px 10px;
            box-shadow: rgb(11 62 185 / 29%) 0px 1px 9px;
        }
        .custom-searcable-input-wrap {
            padding: 10px;
        }
        .search-product-item-wrapper {
            height: 252px;
            overflow: hidden;
            overflow-y: scroll;
            padding-top: 0px;
        }
        .search-product-item {
            padding: 10px 25px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
        }
        .search-product-item .smi-left {
            flex-basis: 60%;
        }
        .search-product-item .smi-left .product-name{
            display: inline-block;
            margin-right: 15px;
            font-size: 14px;
            letter-spacing: .4px;
        }
        .search-product-item .smi-left .product-sku{
            color: #555;
            font-size: 12px;
        }
        .product-variation.variable {
            background: #f2e6ff;
            color: #9933ff;
            font-size: 10px;
            font-weight: 400;
            padding: 1px 4px;
            border-radius: 8px;
        }
        .search-product-item .smi-right p {
            font-size: 14px;
            color: #222;
            font-weight: 600;
        }

        .pur_note_box {
            padding: 0px 20px;
        }
        .pcf-single-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 20px;
        }
        .pcf-single-row .pcfsr-left {
            flex-basis: 82%;
        }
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
        .pcf-single-row .pcfsr-amount .pcfsra-amount{
            margin-bottom: 0;
            font-size: 14px;
            color: #222;
            font-weight: 500;
            padding-right: 5px;
        }
        .payment-input-right {
            float: right;
        }
        .discount_area_wrapper {
            text-align: right;
            font-size: 14px;
            color: #333;
        }
        .discount-type-label{
            margin: 0;
            margin-right: 4px;
            height: 24px;
            background-color: #f5f5f5;
            color: #2b2f4c;
            cursor: pointer;
            padding: 0 10px;
            border-radius: 5px;
            font-weight: 700;
            line-height: 1.7;
        }
        .discount-type-label.checked {
            background-color: var(--primary);
            color: #fff;
        }
        .pcf-single-row .pnv-discount-amount {
            display: inline-block;
            position: relative;
        }
        .pcf-single-row .pnv-discount-amount .pnv_discount_amount_input {
            width: 90px;
            height: 32px;
            padding-left: 21px;
            border-radius: 8px;
        }
        .pci-cart-remove-btn {
            background-color: transparent;
            border: none;
            color: #ff5c5c;
        }
        .discount-type-label.checked {
            background-color: #0d47d5;
            color: #fff;
        }
    </style>
@endsection
@section('css_plugins')
@endsection

@section('js_plugins')
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
@endsection

@section('js')
    <script>
        const initialSelectedSupplier = @json($initialSelectedSupplier ?? null);
        const initialCartItems = @json($initialCartItems ?? []);
        const purchaseSubmitText = @json($isEditMode ? 'Purchase updated successfully' : 'Purchase created successfully');

        $(document).ready(function () {

            $('input[name="payment_method"]').change(function(){
                $('label.pm-btn').removeClass('active');
                $(this).closest('label.pm-btn').addClass('active');
            });
        });
        function showSupplierModal() {
            $("#addSuppliersModal").modal('show');
            setTimeout(function () {
                $("#addSuppliersModal input[name=search_supplier]")[0].focus();
            },300);
        }

        var { createApp } = Vue;
        var vueApp = createApp({
            data() {
                return {
                    supplier_search: '',
                    suppliers:[],
                    selected_supplier: initialSelectedSupplier,
                    allItems:[],
                    filteredItems: [],
                    cartItems: initialCartItems,
                    item_search: '',
                    paying_amount: 0,
                    open_select_item: false,
                }
            },
            computed: {
                cartSubTotalAmount() {
                    return this.cartItems.reduce((total, item) => {
                        return total + (parseFloat(item.subtotal) || 0);
                    }, 0);
                },
                cartGrandTotalAmount() {
                    let total_amount = this.cartSubTotalAmount;
                    return total_amount;
                }
            },
            methods: {
                getSuppliers() {
                    axios
                        .get('{{ route('backend.purchase.get-all-suppliers') }}?q='+this.supplier_search)
                        .then(response => (this.suppliers = response.data.suppliers));
                },
                changesupplier(index) {
                    this.selected_supplier = this.suppliers[index];
                    $("#addSuppliersModal").modal('hide');
                },
                searchProducts(){
                    const keyword = this.item_search.toLowerCase();
                    this.filteredItems = this.allItems.filter(item => {
                        return (
                            item.name?.toLowerCase().includes(keyword) ||
                            item.sku?.toLowerCase().includes(keyword)
                        );
                    });
                },
                getSearchedItems() {
                    axios.get('{{ route('backend.purchase.get-all-products') }}')
                        .then(response => {
                            this.allItems = response.data.variations;  
                            this.filteredItems = response.data.variations; 
                        });
                },
                openSelectItemModal() {
                    this.open_select_item = !this.open_select_item;
                    this.item_search = '';
                    this.getSearchedItems();
                },

                addItemToCart(item) {
                    const variationId = Number(item.id);
                    const productId = Number(item.product_id);
                    let exists = this.cartItems.find(cartItem => {
                        return Number(cartItem.id) === variationId ||
                            (variationId <= 0 && Number(cartItem.product_id) === productId);
                    });

                    if (exists) {
                        exists.qty = (parseFloat(exists.qty) || 0) + 1;
                        this.updateTotals(exists);
                    } else {
                        const newItem = {
                            ...item,
                            id: variationId,
                            product_id: productId,
                            qty: 1,
                            cost_price: parseFloat(item.cost_price) || 0,
                            sell_price: parseFloat(item.sell_price) || 0,
                            subtotal: 0,
                        };
                        this.updateTotals(newItem);
                        this.cartItems.push(newItem);
                    }
                    $("#addInvoiceItemModal").modal("hide");
                    this.open_select_item = false;
                },

                updateQty(index) {
                    let qty = this.cartItems[index].qty;
                    if(qty <= 0) {
                        this.cartItems[index].qty = 0;
                    } else {
                        this.cartItems[index].qty = parseInt(qty);
                    }
                    this.updateTotals(this.cartItems[index]);
                },

                updatePrice(index) {
                    this.updateTotals(this.cartItems[index]);
                },

                updateTotals(product) {
                    product.qty = parseFloat(product.qty) || 0;
                    product.cost_price = parseFloat(product.cost_price) || 0;
                    product.subtotal = product.qty * product.cost_price;
                },

                removeItem(index) {
                    this.cartItems.splice(index,1);
                },
                changeDiscountType(e){
                },
                checkValidation(e) {
                    e.preventDefault();
                    const form = e.target;
                    if (!$("#selected_supplier_id").val()) {
                        showErrorAlert('Oops!', 'Please select a supplier!');
                        return;
                    }
                    if (this.cartItems.length <= 0) {
                        showErrorAlert('Oops!', 'Please add at least 1 item!');
                        return;
                    }
                    for (let item of this.cartItems) {
                        if (!item.qty || item.qty <= 0) {
                            showErrorAlert('Oops!', `Quantity for "${item.name}" should be greater than 0!`);
                            return;
                        }
                    }
                    this.submitForm(form);
                },

                submitForm(form) {
                    var formData = new FormData(form);
                    var url = form.getAttribute('action');
                    formPost(url, formData, function (res) {
                        if(res.status == 200){
                            form.reset();
                            showSuccessAlert('Success', res.message || purchaseSubmitText).then(() => {
                                window.location.href = "{{route('backend.purchase.index')}}";
                            });
                        } else {
                            showErrorAlert('Error', res.message);
                        }
                    }, 'show_input_error');
                }
            },
            created() {
                document.addEventListener('click', function(event) {
                    var isClickInside = document.querySelector('#add_item_row_element_wrapper').contains(event.target);
                    if (!isClickInside) {
                        vueApp.open_select_item = false;
                    }
                });
            },
            mounted () {
                this.getSearchedItems();
                this.getSuppliers();
            }
        }).mount('#VueApp');
    </script>
@endsection
