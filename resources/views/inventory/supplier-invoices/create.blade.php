@extends('layouts.app')

@section('title', 'Create Supplier Invoice - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="supplierInvoiceForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('inventory.supplier-invoices.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Create Supplier Invoice</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create a new purchase invoice from supplier</p>
        </div>
    </div>

    <form action="{{ route('inventory.supplier-invoices.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Invoice Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Supplier <span class="text-danger-500">*</span></label>
                    <select name="supplier_id" class="input @error('supplier_id') input-error @enderror" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers ?? [] as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Invoice Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" class="input @error('invoice_date') input-error @enderror" required>
                    @error('invoice_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="input @error('due_date') input-error @enderror">
                    @error('due_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Payment Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="unpaid" {{ old('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partial" {{ old('status') === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ old('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 lg:col-span-4">
                    <label class="label">Notes</label>
                    <textarea name="notes" rows="2" class="input @error('notes') input-error @enderror" placeholder="Invoice notes...">{{ old('notes') }}</textarea>
                    @error('notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Line Items</h3>
                <button type="button" @click="addItem()" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Add Item
                </button>
            </div>
            <div class="card-body space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                        <div class="md:col-span-4">
                            <label class="label text-xs">Product</label>
                            <select :name="'items['+index+'][product_id]'" x-model="item.product_id" @change="setProductPrice(index)" class="input text-sm">
                                <option value="">Select Product</option>
                                @foreach($products ?? [] as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">{{ $product->name }} ({{ $product->sku }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="label text-xs">Description</label>
                            <input type="text" :name="'items['+index+'][description]'" x-model="item.description" class="input text-sm">
                        </div>
                        <div class="md:col-span-1">
                            <label class="label text-xs">Qty</label>
                            <input type="number" :name="'items['+index+'][quantity]'" x-model="item.quantity" @input="calcTotal(index)" class="input text-sm" min="1" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="label text-xs">Unit Price</label>
                            <input type="number" :name="'items['+index+'][unit_price]'" x-model="item.unit_price" @input="calcTotal(index)" class="input text-sm" step="0.01" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="label text-xs">Total</label>
                            <input type="number" :name="'items['+index+'][total]'" x-model="item.total" class="input text-sm font-bold" readonly>
                        </div>
                        <div class="md:col-span-1 flex items-center">
                            <button type="button" @click="removeItem(index)" class="btn-danger btn-sm w-full">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
                <p x-show="items.length === 0" class="text-sm text-slate-500 text-center py-6">No items added yet. Click "Add Item" to add products.</p>
            </div>
            <div class="card-footer flex flex-col items-end gap-2">
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-slate-600 dark:text-slate-400">Subtotal:</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="'{{ number_format(0, 2) }}'"></span>
                </div>
                <div class="flex items-center gap-4 text-lg font-bold">
                    <span class="text-slate-700 dark:text-slate-300">Total:</span>
                    <span class="text-primary-600 dark:text-primary-400" id="grand-total">0.00</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Invoice</button>
            <a href="{{ route('inventory.supplier-invoices.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('supplierInvoiceForm', () => ({
            items: [],

            addItem() {
                this.items.push({
                    product_id: '',
                    description: '',
                    quantity: 1,
                    unit_price: 0,
                    total: 0
                });
            },

            removeItem(index) {
                this.items.splice(index, 1);
            },

            calcTotal(index) {
                const item = this.items[index];
                item.total = (parseFloat(item.quantity) || 0) * (parseFloat(item.unit_price) || 0);
                this.updateGrandTotal();
            },

            setProductPrice(index) {
                const item = this.items[index];
                const select = document.querySelector(`select[name="items[${index}][product_id]"]`);
                if (select && select.selectedOptions[0]) {
                    const price = select.selectedOptions[0].dataset.price;
                    if (price) item.unit_price = parseFloat(price);
                }
                this.calcTotal(index);
            },

            updateGrandTotal() {
                const total = this.items.reduce((sum, item) => sum + (parseFloat(item.total) || 0), 0);
                document.getElementById('grand-total').textContent = total.toFixed(2);
            },

            init() {
                if (this.items.length === 0) {
                    this.addItem();
                }
            }
        }));
    });
</script>
@endpush
