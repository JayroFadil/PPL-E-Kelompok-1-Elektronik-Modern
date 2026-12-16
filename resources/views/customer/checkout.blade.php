@extends('layouts.app')

@section('title', 'Checkout – Elektronik Modern')

@section('head')
@endsection

@section('header')
    @include('partials.header')
@endsection

@section('content')
    <section class="py-8 md:py-[72px] bg-g50 min-h-screen px-4 md:px-8">
        <div class="max-w-[1280px] mx-auto" id="checkoutPageContainer">
            <div class="flex items-center gap-1.5 mb-6 text-[13px]">
                <a href="{{ route('index') }}" class="text-g500 hover:text-primary transition-colors flex items-center gap-1.5"><i class="fi fi-rr-home"></i> Beranda</a>
                <i class="fi fi-rr-angle-small-right text-g400"></i>
                <a href="{{ route('cart.index') }}" class="text-g500 hover:text-primary transition-colors">Keranjang</a>
                <i class="fi fi-rr-angle-small-right text-g400"></i>
                <span class="text-g800 font-semibold">Checkout</span>
            </div>

            <div class="mb-8">
                <h1 class="font-heading text-[28px] md:text-[32px] font-extrabold text-g900 mb-2 flex items-center gap-3">
                    <i class="fi fi-rr-shopping-bag text-primary"></i> Checkout
                </h1>
                <p class="text-g500 text-[15px]">Periksa pesanan Anda sebelum melanjutkan pembayaran</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <!-- Main Form Section -->
                <div class="flex-1 w-full space-y-5">
                    <form id="checkoutForm" method="POST" action="{{ route('customer.placeOrder') }}">
                        @csrf
                        <!-- Items -->
                        <x-card class="p-6 mb-5">
                            <h3 class="font-heading text-lg font-extrabold text-g900 mb-5 flex items-center gap-2">
                                <i class="fi fi-rr-box text-primary"></i> Produk Dipesan
                            </h3>
                            <div class="flex flex-col divide-y divide-g100">
                            @foreach ($items as $item)
                                <div class="py-3.5 flex items-center gap-4 group">
                                    <div class="w-16 h-16 rounded-xl bg-g50 border border-g100 p-1 flex items-center justify-center shrink-0">
                                        @if($item->produk->gambar)
                                            <img src="{{ asset('storage/products/' . $item->produk->gambar) }}" alt="{{ $item->produk->nama_produk }}" loading="lazy" decoding="async" class="w-full h-full object-contain mix-blend-multiply">
                                        @else
                                            <i class="fi fi-rr-picture text-2xl text-g300"></i>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[13px] font-bold text-g800 mb-1 leading-snug">{{ $item->produk->nama_produk }}</div>
                                        <div class="text-xs text-g500">{{ $item->qty }} × Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="font-heading font-extrabold text-primary text-[15px] whitespace-nowrap pl-4">
                                        Rp {{ number_format($item->lineTotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        </x-card>

                        <!-- Alamat Pengiriman -->
                        <x-card class="p-6 mb-5">
                            <h3 class="font-heading text-lg font-extrabold text-g900 mb-5 flex items-center gap-2">
                                <i class="fi fi-rr-map-marker text-primary"></i> Alamat Pengiriman
                            </h3>
                            @if ($alamats->count())
                                <div class="space-y-3">
                                @foreach ($alamats as $alamat)
                                    <div class="relative">
                                        <button type="button"
                                            data-edit-address="{{ $alamat->id_alamat }}"
                                            data-action="{{ route('customer.alamat.update', $alamat) }}"
                                            data-label="{{ $alamat->label_alamat }}"
                                            data-penerima="{{ $alamat->nama_penerima }}"
                                            data-telepon="{{ $alamat->nomor_telepon }}"
                                            data-provinsi="{{ $alamat->desa->kecamatan->kota->id_provinsi }}"
                                            data-kota="{{ $alamat->desa->kecamatan->id_kota }}"
                                            data-kecamatan="{{ $alamat->desa->id_kecamatan }}"
                                            data-desa="{{ $alamat->id_desa }}"
                                            data-detail="{{ $alamat->detail_alamat }}"
                                            data-utama="{{ $alamat->is_utama ? '1' : '0' }}"
                                            class="absolute top-3 right-3 z-10 inline-flex items-center gap-1.5 py-1.5 px-2.5 text-[12px] font-bold text-primary rounded-lg hover:bg-primary-light transition-colors">
                                            <i class="fi fi-rr-edit"></i> Edit
                                        </button>
                                        <label class="flex items-start gap-3 p-4 pr-32 bg-white rounded-xl cursor-pointer border-[1.5px] border-g200 hover:border-primary transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-light/50 has-[:checked]:ring-4 has-[:checked]:ring-primary/10">
                                            <input type="radio" name="id_alamat" value="{{ $alamat->id_alamat }}"
                                                {{ $alamat->is_utama || (!$alamats->contains(fn ($item) => $item->is_utama) && $loop->first) ? 'checked' : '' }}
                                                class="w-4 h-4 mt-0.5 accent-primary shrink-0 rounded-full text-primary focus:ring-primary">
                                            <div>
                                                <div class="text-[13px] text-g700 font-semibold mb-0.5">{{ $alamat->nama_penerima }} <span class="text-[12px] text-g500">|{{ $alamat->nomor_telepon }}</span></div>
                                                <div class="text-[13px] text-g700 leading-relaxed mb-1">
                                                    {{ $alamat->detail_alamat }}<br>
                                                    <span class="text-g700">{{ $alamat->desa->kecamatan->nama_kecamatan }}, {{ $alamat->desa->kecamatan->kota->nama_kota }}, {{ $alamat->desa->kecamatan->kota->provinsi->nama_provinsi }}</span>
                                                </div>
                                                <div class="text-[12px] font-bold text-g700 mb-0.5">{{ $alamat->label_alamat }}</div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                                </div>
                                <div class="mt-4 flex flex-wrap items-center gap-3">
                                    <button type="button" data-open-add-address class="inline-flex items-center gap-2 py-2.5 px-4 border border-primary text-primary rounded-xl font-bold text-[12px] hover:bg-primary-light transition-colors">
                                        <i class="fi fi-rr-plus"></i> Tambah alamat baru
                                    </button>
                                </div>
                            @else
                                <x-alert type="warning" class="mb-4">
                                    Anda belum memiliki alamat pengiriman. Tambahkan alamat terlebih dahulu untuk menghitung ongkos kirim.
                                </x-alert>
                                <button type="button" id="showCheckoutAddressForm" data-open-add-address class="py-3 px-5 border border-primary text-primary rounded-xl font-bold hover:bg-primary-light transition-colors">
                                    <i class="fi fi-rr-plus"></i> Tambah Alamat
                                </button>
                            @endif
                        </x-card>

                        <!-- Ekspedisi -->
                       <!-- Penghitungan Ongkos Kirim RajaOngkir -->
                       @if ($alamats->count())
                        <x-card class="p-6 mb-5">
                            <h3 class="font-heading text-lg font-extrabold text-g900 mb-5">
                                Hitung Ongkos Kirim
                            </h3>

                            <label for="courierCode" class="block mb-2">
                                Pilih Ekspedisi
                            </label>

                            <select id="courierCode"
                                class="w-full py-3 px-3 border rounded-xl mb-4">
                                <option value="jne">JNE</option>
                                <option value="jnt">J&T (JNT)</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="tiki">TIKI</option>
                            </select>

                            <button type="button"
                                id="calculateShippingButton"
                                class="py-3 px-5 bg-primary text-white rounded-xl font-bold">
                                Hitung Ongkir
                            </button>

                            <p id="shippingMessage"
                                class="mt-3 text-sm text-g500"></p>

                            <div id="shippingRates"
                                class="mt-4 space-y-3"></div>

                            <input type="hidden"
                                name="shipping_quote_token"
                                id="shippingQuoteToken"
                                value="">
                        </x-card>
                        @endif

		<!-- Midtrans Payment -->
		<!-- Midtrans Payment -->
<x-card class="p-6">
    <h3 class="font-heading text-lg font-extrabold text-g900 mb-5 flex items-center gap-2">
        <i class="fi fi-rr-credit-card text-primary"></i>
        Pembayaran Aman dengan Midtrans
    </h3>

    <input type="hidden" name="metode_pembayaran" value="Midtrans">

    <p class="text-sm text-g500 leading-relaxed">
        Setelah pesanan dibuat, pilih metode pembayaran yang tersedia
        di jendela Midtrans. Pembayaran akan diverifikasi secara otomatis.
        Anda tidak perlu mengunggah bukti pembayaran.
    </p>
</x-card>
                    </form>
                </div>

                <!-- Summary Section (Outside checkout form to enable smooth voucher logic) -->
                <div class="w-full lg:w-[380px] shrink-0 lg:sticky lg:top-[84px]">
                    <div class="bg-white rounded-[2.5rem] shadow-card p-6 md:p-8 border border-g100">
                        <h3 class="font-heading text-xl font-extrabold text-g900 mb-6">Ringkasan Belanja</h3>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-g500 font-medium">Subtotal ({{ count($items) }} produk)</span>
                                <span class="font-bold text-g900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>

                            @if ($appliedPromo)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-green-600 font-bold flex items-center gap-2">
                                        <i class="fi fi-rr-ticket"></i> Voucher ({{ $appliedPromo->kode_voucher }})
                                    </span>
                                    <span class="font-bold text-green-600">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between items-center text-sm">
                                <span class="text-g500 font-medium">Ongkos Kirim</span>
                                <span class="font-bold text-g800" id="shippingCost">Rp 0</span>
                            </div>
                        </div>

                        <!-- Voucher Form -->
                        <x-voucher-panel
                            :appliedPromo="$appliedPromo"
                            :promos="$promos"
                            inputId="checkout_voucher_input"
                            formId="voucherFormCheckout"
                        />

                        <div id="checkoutSummary"
                            data-base-subtotal="{{ max(0, $subtotal - $discount) }}"
                            class="flex justify-between items-center mt-8 pt-6 border-t-2 border-dashed border-g100">
                            <span class="text-base font-bold text-g900">Total Pembayaran</span>
                            <span class="font-heading text-2xl font-extrabold text-primary" id="totalPayment">Rp {{ number_format(max(0, $subtotal - $discount), 0, ',', '.') }}</span>
                        </div>

                        <!-- Place Order Button linked to #checkoutForm -->
                        <button type="submit" form="checkoutForm" id="btnSubmitCheckout" class="w-full mt-8 py-4 px-6 bg-primary text-white rounded-2xl font-bold text-[15px] shadow-xl shadow-primary/20 opacity-60 cursor-not-allowed pointer-events-none transition-all flex items-center justify-center gap-2">
                            Buat Pesanan <i class="fi fi-rr-arrow-right"></i>
                        </button>

                        <div class="mt-6 flex items-center justify-center gap-2 text-[10px] font-bold text-g400 uppercase tracking-widest">
                            <i class="fi fi-rr-lock text-xs"></i> Transaksi aman & terenkripsi
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Alamat (di luar #checkoutForm) -->
            <div id="editAddressModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-g900/50 p-4 overflow-y-auto">
                <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 my-8">
                    <div class="flex items-center justify-between gap-3 mb-5 pb-3 border-b border-g100">
                        <h4 class="font-heading text-lg font-extrabold text-g900 flex items-center gap-2">
                            <i class="fi fi-rr-edit text-primary"></i> Edit Alamat Pengiriman
                        </h4>
                        <button type="button" data-close-edit-modal class="text-g500 hover:text-g800 text-sm font-bold transition-colors">
                            <i class="fi fi-rr-cross-small text-lg"></i>
                        </button>
                    </div>
                    <form id="checkoutEditAddressForm" method="POST" action="" class="grid gap-4 location-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="redirect_to" value="checkout">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Label Alamat</x-label>
                                <x-input type="text" name="label_alamat" id="edit_label_alamat" required placeholder="Rumah" />
                            </div>
                            <div>
                                <x-label>Nama Penerima</x-label>
                                <x-input type="text" name="nama_penerima" id="edit_nama_penerima" required placeholder="Nama penerima" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Nomor Telepon</x-label>
                                <x-input type="text" name="nomor_telepon" id="edit_nomor_telepon" required placeholder="08..." />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Provinsi</x-label>
                                <x-select name="id_provinsi" id="edit_id_provinsi" class="provinsi-select" required>
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinsis as $provinsi)
                                        <option value="{{ $provinsi->id_provinsi }}">{{ $provinsi->nama_provinsi }}</option>
                                    @endforeach
                                </x-select>
                            </div>
                            <div>
                                <x-label>Kota/Kabupaten</x-label>
                                <x-select name="id_kota" id="edit_id_kota" class="kota-select" required>
                                    <option value="">-- Pilih Kota --</option>
                                </x-select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Kecamatan</x-label>
                                <x-select name="id_kecamatan" id="edit_id_kecamatan" class="kecamatan-select" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                </x-select>
                            </div>
                            <div>
                                <x-label>Desa/Kelurahan</x-label>
                                <x-select name="id_desa" id="edit_id_desa" class="desa-select" required>
                                    <option value="">-- Pilih Desa --</option>
                                </x-select>
                            </div>
                        </div>
                        <div>
                            <x-label>Detail Alamat</x-label>
                            <x-textarea name="detail_alamat" id="edit_detail_alamat" rows="3" required placeholder="Jalan, RT/RW, patokan"></x-textarea>
                        </div>
                        <label class="flex items-center gap-2 text-[13px] font-bold text-g800 cursor-pointer w-fit">
                            <input type="checkbox" name="is_utama" id="edit_is_utama" value="1" class="w-4 h-4 accent-primary rounded text-primary focus:ring-primary">
                            Jadikan sebagai alamat utama
                        </label>
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-g100">
                            <button type="button" data-close-edit-modal class="py-2.5 px-4 text-[13px] font-bold text-g500 hover:text-g800 transition-colors">Batal</button>
                            <x-button type="submit" class="py-2.5 px-6 text-[13px]">
                                <i class="fi fi-rr-disk"></i> Simpan Perubahan
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Tambah Alamat (di luar #checkoutForm) -->
            <div id="addAddressModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-g900/50 p-4 overflow-y-auto">
                <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 my-8">
                    <div class="flex items-center justify-between gap-3 mb-5 pb-3 border-b border-g100">
                        <h4 class="font-heading text-lg font-extrabold text-g900 flex items-center gap-2">
                            <i class="fi fi-rr-layer-plus text-primary"></i> Tambah Alamat Baru
                        </h4>
                        <button type="button" data-close-add-modal class="text-g500 hover:text-g800 text-sm font-bold transition-colors">
                            <i class="fi fi-rr-cross-small text-lg"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('customer.alamat.store') }}" id="checkoutAddressForm" class="grid gap-4 checkout-location-form">
                        @csrf
                        <input type="hidden" name="redirect_to" value="checkout">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Label Alamat</x-label>
                                <x-input type="text" name="label_alamat" required placeholder="Rumah" />
                            </div>
                            <div>
                                <x-label>Nama Penerima</x-label>
                                <x-input type="text" name="nama_penerima" required placeholder="Nama penerima" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Nomor Telepon</x-label>
                                <x-input type="text" name="nomor_telepon" required placeholder="08..." />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Provinsi</x-label>
                                <x-select name="id_provinsi" class="provinsi-select" required>
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinsis as $provinsi)
                                        <option value="{{ $provinsi->id_provinsi }}">{{ $provinsi->nama_provinsi }}</option>
                                    @endforeach
                                </x-select>
                            </div>
                            <div>
                                <x-label>Kota/Kabupaten</x-label>
                                <x-select name="id_kota" class="kota-select" required disabled>
                                    <option value="">-- Pilih Kota --</option>
                                </x-select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label>Kecamatan</x-label>
                                <x-select name="id_kecamatan" class="kecamatan-select" required disabled>
                                    <option value="">-- Pilih Kecamatan --</option>
                                </x-select>
                            </div>
                            <div>
                                <x-label>Desa/Kelurahan</x-label>
                                <x-select name="id_desa" class="desa-select" required disabled>
                                    <option value="">-- Pilih Desa --</option>
                                </x-select>
                            </div>
                        </div>
                        <div>
                            <x-label>Detail Alamat</x-label>
                            <x-textarea name="detail_alamat" rows="3" required placeholder="Jalan, RT/RW, patokan"></x-textarea>
                        </div>
                        <label class="flex items-center gap-2 text-[13px] font-bold text-g800 cursor-pointer w-fit">
                            <input type="checkbox" name="is_utama" value="1" @checked(!$alamats->count()) class="w-4 h-4 accent-primary rounded text-primary focus:ring-primary">
                            Jadikan sebagai alamat utama
                        </label>
                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-g100">
                            <button type="button" data-close-add-modal class="py-2.5 px-4 text-[13px] font-bold text-g500 hover:text-g800 transition-colors">Batal</button>
                            <x-button type="submit" class="py-2.5 px-6 text-[13px]">
                                <i class="fi fi-rr-disk"></i> Simpan Alamat
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        const shippingCalculateUrl = @json(route('customer.shipping.calculate'));
        const csrfToken = @json(csrf_token());

        function initializeLocationForms() {
            document.querySelectorAll('.checkout-location-form, .location-form').forEach(form => {
                const provinsi = form.querySelector('.provinsi-select');
                const kota = form.querySelector('.kota-select');
                const kecamatan = form.querySelector('.kecamatan-select');
                const desa = form.querySelector('.desa-select');

                if (!provinsi || !kota || !kecamatan || !desa || form.dataset.locationReady) {
                    return;
                }

                form.dataset.locationReady = '1';

                const reset = (select, label) => {
                    select.innerHTML = `<option value="">-- Pilih ${label} --</option>`;
                    select.disabled = true;
                };

                const load = async (url, select, valueKey, nameKey, label) => {
                    reset(select, label);
                    const response = await fetch(url, {
                        headers: { 'Accept': 'application/json' }
                    });

                    if (!response.ok) {
                        throw new Error(`Gagal memuat data ${label.toLowerCase()}.`);
                    }

                    const data = await response.json();
                    data.forEach(item => {
                        select.add(new Option(item[nameKey], item[valueKey]));
                    });
                    select.disabled = false;
                };

                provinsi.addEventListener('change', async () => {
                    reset(kota, 'Kota');
                    reset(kecamatan, 'Kecamatan');
                    reset(desa, 'Desa');

                    if (provinsi.value) {
                        try {
                            await load(`/locations/kotas/${provinsi.value}`, kota, 'id_kota', 'nama_kota', 'Kota');
                        } catch (error) {
                            console.error(error);
                        }
                    }
                });

                kota.addEventListener('change', async () => {
                    reset(kecamatan, 'Kecamatan');
                    reset(desa, 'Desa');

                    if (kota.value) {
                        try {
                            await load(`/locations/kecamatans/${kota.value}`, kecamatan, 'id_kecamatan', 'nama_kecamatan', 'Kecamatan');
                        } catch (error) {
                            console.error(error);
                        }
                    }
                });

                kecamatan.addEventListener('change', async () => {
                    reset(desa, 'Desa');

                    if (kecamatan.value) {
                        try {
                            await load(`/locations/desas/${kecamatan.value}`, desa, 'id_desa', 'nama_desa', 'Desa');
                        } catch (error) {
                            console.error(error);
                        }
                    }
                });
            });
        }

        function formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function validateCheckoutReady() {
            const button = document.getElementById('btnSubmitCheckout');
            if (!button) return;

            const hasAddress = document.querySelector('input[name="id_alamat"]:checked') !== null;
            const hasRate = document.querySelector('input[name="shipping_rate_choice"]:checked') !== null;
            const ready = hasAddress && hasRate;

            button.disabled = !ready;
            button.classList.toggle('opacity-60', !ready);
            button.classList.toggle('cursor-not-allowed', !ready);
            button.classList.toggle('pointer-events-none', !ready);
        }

        async function populateLocationSelect(url, select, valueKey, nameKey, label, selectedValue = '') {
            select.innerHTML = `<option value="">-- Pilih ${label} --</option>`;
            select.disabled = true;

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error(`Gagal memuat data ${label.toLowerCase()}.`);
            }

            const data = await response.json();
            data.forEach(item => {
                const option = new Option(item[nameKey], item[valueKey]);
                if (String(item[valueKey]) === String(selectedValue)) {
                    option.selected = true;
                }
                select.add(option);
            });
            select.disabled = false;
        }

        function bindAddressModals() {
            const editModal = document.getElementById('editAddressModal');
            const editForm = document.getElementById('checkoutEditAddressForm');
            const addModal = document.getElementById('addAddressModal');

            document.querySelectorAll('[data-edit-address]').forEach(button => {
                if (button.dataset.bound === '1') return;
                button.dataset.bound = '1';

                button.addEventListener('click', async event => {
                    event.preventDefault();
                    event.stopPropagation();

                    if (!editModal || !editForm) return;

                    const d = button.dataset;
                    editForm.action = d.action || '';
                    document.getElementById('edit_label_alamat').value = d.label || '';
                    document.getElementById('edit_nama_penerima').value = d.penerima || '';
                    document.getElementById('edit_nomor_telepon').value = d.telepon || '';
                    document.getElementById('edit_detail_alamat').value = d.detail || '';
                    document.getElementById('edit_is_utama').checked = d.utama === '1';

                    const provSelect = document.getElementById('edit_id_provinsi');
                    const kotaSelect = document.getElementById('edit_id_kota');
                    const kecSelect = document.getElementById('edit_id_kecamatan');
                    const desaSelect = document.getElementById('edit_id_desa');

                    provSelect.value = d.provinsi || '';
                    editModal.classList.remove('hidden');

                    try {
                        if (d.provinsi) {
                            await populateLocationSelect(`/locations/kotas/${d.provinsi}`, kotaSelect, 'id_kota', 'nama_kota', 'Kota', d.kota);
                        }
                        if (d.kota) {
                            await populateLocationSelect(`/locations/kecamatans/${d.kota}`, kecSelect, 'id_kecamatan', 'nama_kecamatan', 'Kecamatan', d.kecamatan);
                        }
                        if (d.kecamatan) {
                            await populateLocationSelect(`/locations/desas/${d.kecamatan}`, desaSelect, 'id_desa', 'nama_desa', 'Desa', d.desa);
                        }
                    } catch (error) {
                        console.error(error);
                    }
                });
            });

            document.querySelectorAll('[data-close-edit-modal]').forEach(button => {
                if (button.dataset.bound === '1') return;
                button.dataset.bound = '1';
                button.addEventListener('click', () => editModal?.classList.add('hidden'));
            });

            if (editModal && editModal.dataset.backdropBound !== '1') {
                editModal.dataset.backdropBound = '1';
                editModal.addEventListener('click', event => {
                    if (event.target === editModal) {
                        editModal.classList.add('hidden');
                    }
                });
            }

            document.querySelectorAll('[data-open-add-address]').forEach(button => {
                if (button.dataset.bound === '1') return;
                button.dataset.bound = '1';
                button.addEventListener('click', event => {
                    event.preventDefault();
                    addModal?.classList.remove('hidden');
                });
            });

            document.querySelectorAll('[data-close-add-modal]').forEach(button => {
                if (button.dataset.bound === '1') return;
                button.dataset.bound = '1';
                button.addEventListener('click', () => addModal?.classList.add('hidden'));
            });

            if (addModal && addModal.dataset.backdropBound !== '1') {
                addModal.dataset.backdropBound = '1';
                addModal.addEventListener('click', event => {
                    if (event.target === addModal) {
                        addModal.classList.add('hidden');
                    }
                });
            }
        }
        function calculateTotal() {
            const selected = document.querySelector('input[name="shipping_rate_choice"]:checked');
            const cost = selected ? Number(selected.dataset.cost || 0) : 0;
            const tokenInput = document.getElementById('shippingQuoteToken');

            if (tokenInput) {
                tokenInput.value = selected ? (selected.dataset.token || '') : '';
            }

            const shippingCost = document.getElementById('shippingCost');
            if (shippingCost) shippingCost.textContent = formatRupiah(cost);

            const summary = document.getElementById('checkoutSummary');
            const subtotal = Number(summary?.dataset.baseSubtotal || 0);
            const totalPayment = document.getElementById('totalPayment');
            if (totalPayment) totalPayment.textContent = formatRupiah(subtotal + cost);

            validateCheckoutReady();
        }

        function clearShippingRates() {
            const results = document.getElementById('shippingRates');
            const tokenInput = document.getElementById('shippingQuoteToken');
            const message = document.getElementById('shippingMessage');

            if (results) results.replaceChildren();
            if (tokenInput) tokenInput.value = '';
            if (message) message.textContent = '';

            calculateTotal();
        }

        document.addEventListener('change', event => {
            if (
                event.target.matches('input[name="id_alamat"]') ||
                event.target.matches('#courierCode')
            ) {
                clearShippingRates();
            }

            if (event.target.matches('input[name="shipping_rate_choice"]')) {
                calculateTotal();
            }
        });
        document.addEventListener('click', async event => {
            const button = event.target.closest('#calculateShippingButton');
            if (!button) return;

            const address = document.querySelector('input[name="id_alamat"]:checked');
            const courierInput = document.getElementById('courierCode');
            const message = document.getElementById('shippingMessage');
            const results = document.getElementById('shippingRates');

            if (!address) {
                if (message) message.textContent = 'Pilih alamat pengiriman terlebih dahulu.';
                return;
            }

            clearShippingRates();
            if (message) message.textContent = 'Sedang menghitung ongkir...';
            button.disabled = true;

            try {
                const response = await fetch(shippingCalculateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        id_alamat: address.value,
                        courier: courierInput?.value || ''
                    })
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.message || 'Gagal menghitung ongkir.');
                }

                if (!Array.isArray(payload.data) || payload.data.length === 0) {
                    if (message) message.textContent = 'Tarif tidak tersedia untuk pilihan ekspedisi ini.';
                    return;
                }

                payload.data.forEach((rate, index) => {
                    const label = document.createElement('label');
                    label.className = 'flex items-start gap-3 border rounded-xl p-4 cursor-pointer';

                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'shipping_rate_choice';
                    radio.value = String(index);
                    radio.dataset.token = rate.token || '';
                    radio.dataset.cost = String(rate.cost || 0);
                    radio.checked = index === 0;

                    const detail = document.createElement('span');
                    detail.className = 'text-sm font-semibold';

                    const service = [rate.name, rate.service, rate.description]
                        .filter(Boolean)
                        .join(' - ');

                    detail.textContent = `${service} | ${formatRupiah(rate.cost)} | Estimasi: ${rate.etd || '-'}`;
                    label.append(radio, detail);
                    results.append(label);
                });

                if (message) message.textContent = 'Pilih layanan pengiriman yang tersedia.';
                calculateTotal();
            } catch (error) {
                if (message) message.textContent = error.message;
            } finally {
                button.disabled = false;
            }
        });

        document.addEventListener('submit', async event => {
            const form = event.target;
            if (!form.classList.contains('voucher-form-ajax')) return;

            event.preventDefault();

            const container = document.getElementById('checkoutPageContainer');
            if (!container) return;

            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const newContent = doc.getElementById('checkoutPageContainer');

                if (newContent) {
                    container.innerHTML = newContent.innerHTML;

                    const flash = doc.getElementById('flash-messages');
                    if (flash && window.showAlert) {
                        const status = flash.getAttribute('data-status');
                        const error = flash.getAttribute('data-error');
                        const errors = flash.getAttribute('data-errors');

                        if (status) window.showAlert('success', 'Berhasil!', status);
                        if (error) window.showAlert('error', 'Gagal!', error);
                        if (errors) window.showAlert('error', 'Ups!', errors.replace(/\\n/g, '<br>'));
                    }

                    initializeLocationForms();
                    bindAddressModals();
                    calculateTotal();
                    validateCheckoutReady();
                } else {
                    window.location.reload();
                }
            } catch (error) {
                console.error(error);
                window.location.reload();
            } finally {
                container.style.opacity = '1';
                container.style.pointerEvents = 'auto';
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            initializeLocationForms();
            bindAddressModals();
            calculateTotal();
            validateCheckoutReady();
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                document.getElementById('editAddressModal')?.classList.add('hidden');
                document.getElementById('addAddressModal')?.classList.add('hidden');
            }
        });
    </script>
    @endpush
@endsection
