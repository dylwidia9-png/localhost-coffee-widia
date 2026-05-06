<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Localhost Coffee | Premium Selection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f3f4f6; }
        [x-cloak] { display: none !important; }
        .full-img { transition: transform 0.5s ease-in-out; }
        .group:hover .full-img { transform: scale(1.05); }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen" 
    x-data="{ 
        qtyBuah: 0, 
        qtyMint: 0, 
        hargaBuah: 25000, 
        hargaMint: 28000,
        openModal: false,
        selectedMenu: '',
        selectedVariant: '',
        lastFruitVariant: '',
        selectedImg: '',
        customerName: '{{ Auth::check() ? Auth::user()->name : 'Widia Ningsih' }}',
        variants: [],
        get total() { return (this.qtyBuah * this.hargaBuah) + (this.qtyMint * this.hargaMint) }
    }">

    <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">☕</span>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">LOCALHOST<span class="text-orange-500">COFFEE</span></span>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold text-orange-600 uppercase tracking-widest">COSTEMER</p>
                <p class="text-sm font-bold text-slate-700" x-text="customerName"></p>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-12 px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-2 space-y-10">
                <div class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 h-48 shadow-2xl flex items-center p-12">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1000" class="absolute inset-0 w-full h-full object-cover opacity-40">
                    <h1 class="relative z-10 text-3xl font-black text-white">Varian Buah <span class="text-orange-400">& Segar.</span></h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-slate-100 group p-2 hover:shadow-xl transition duration-500">
                        <div class="h-56 w-full overflow-hidden rounded-3xl mb-5 shadow-lg bg-slate-50 flex items-center justify-center p-0">
                            <img src="{{ asset('img/kopi_buah.png') }}" class="w-full h-full object-cover full-img" alt="Kopi Varian Buah">
                        </div>
                        <div class="px-4 pb-4">
                            <h3 class="text-xl font-extrabold text-slate-900">Kopi Varian Buah 🍓</h3>
                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Rp 25.000 / Cup</p>
                            <div class="mt-6">
                                <button @click="openModal = true; selectedMenu = 'Buah'; selectedImg = '{{ asset('img/kopi_buah.png') }}'; variants = ['Lemon 🍋', 'Leci 🍒', 'Persik 🍑', 'Stroberi 🍓']" 
                                        class="w-full bg-orange-500 text-white py-4 rounded-2xl font-bold shadow-lg shadow-orange-100 hover:bg-orange-600 transition">
                                    + Pilih Varian Buah
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-slate-100 group p-2 hover:shadow-xl transition duration-500">
                        <div class="h-56 w-full overflow-hidden rounded-3xl mb-5 shadow-lg bg-slate-50 flex items-center justify-center p-0">
                            <img src="{{ asset('img/kopi_mint.png') }}" class="w-full h-full object-cover full-img" alt="Kopi Mint Segar">
                        </div>
                        <div class="px-4 pb-4">
                            <h3 class="text-xl font-extrabold text-slate-900">Kopi Mint Segar 🍃</h3>
                            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Rp 28.000 / Cup</p>
                            <div class="mt-6">
                                <button @click="openModal = true; selectedMenu = 'Mint'; selectedImg = '{{ asset('img/kopi_mint.png') }}'; variants = ['Original Mint 🍃', 'Peppermint 🔥', 'Choco Mint 🍫']" 
                                        class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg shadow-slate-100 hover:bg-slate-800 transition">
                                    + Pilih Varian Mint
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-[3rem] p-10 shadow-2xl sticky top-28 border border-slate-100">
                    <h2 class="text-2xl font-black mb-8">Checkout ✨</h2>
                    
                    <div x-show="total == 0" class="py-10 text-center border-2 border-dashed border-slate-100 rounded-[2rem] mb-6">
                        <p class="text-slate-400 text-xs font-medium italic">Belum ada pesanan nih...</p>
                    </div>

                    <div class="space-y-4 mb-8" x-show="total > 0" x-cloak>
                        <template x-if="qtyBuah > 0">
                            <div class="p-4 bg-orange-50 rounded-2xl border border-orange-100 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">Fruit Coffee (x<span x-text="qtyBuah"></span>)</p>
                                    <p class="text-[10px] text-orange-600 font-bold uppercase" x-text="'Varian Terakhir: ' + lastFruitVariant"></p>
                                </div>
                                <span class="font-black text-slate-900" x-text="'Rp ' + (qtyBuah * hargaBuah).toLocaleString()"></span>
                            </div>
                        </template>
                        
                        <template x-if="qtyMint > 0">
                            <div class="p-4 bg-cyan-50 rounded-2xl border border-cyan-100 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">Minty Brew (x<span x-text="qtyMint"></span>)</p>
                                </div>
                                <span class="font-black text-slate-900" x-text="'Rp ' + (qtyMint * hargaMint).toLocaleString()"></span>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Nama Pemesan</label>
                            <input type="text" x-model="customerName" 
                                   class="w-full mt-2 bg-slate-50 border-none rounded-2xl p-4 font-bold text-slate-700 focus:ring-2 focus:ring-orange-500 transition" 
                                   placeholder="Masukkan nama...">
                        </div>
                        
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Address</label>
                            <textarea class="w-full mt-2 bg-slate-50 border-none rounded-2xl p-4 text-sm focus:ring-2 focus:ring-orange-500" placeholder="Jl. Raya Pamulang No..." rows="2"></textarea>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4">Payment Method</label>
                            <select class="w-full mt-2 bg-slate-50 border-none rounded-full p-4 h-14 text-sm font-bold focus:ring-2 focus:ring-orange-500">
                                <option>Dana / OVO / GoPay</option>
                                <option>Cash on Delivery (COD)</option>
                            </select>
                        </div>

                        <div class="pt-6 border-t border-dashed border-slate-200 mt-6">
                            <div class="flex justify-between items-end">
                                <span class="text-slate-400 text-xs font-bold uppercase">Total Bayar</span>
                                <span class="text-orange-600 font-black text-3xl" x-text="'Rp ' + total.toLocaleString()"></span>
                            </div>
                        </div>

                        <button type="button" 
                                @click="if(total > 0) alert('Pesanan Selesai!\nPemesan: ' + customerName + '\nTotal: Rp ' + total.toLocaleString()); else alert('Pilih kopinya dulu ya!')" 
                                :class="total > 0 ? 'bg-slate-900 hover:bg-orange-600 cursor-pointer' : 'bg-slate-200 cursor-not-allowed text-slate-400'"
                                class="w-full text-white py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest transition-all shadow-xl mt-6">
                            Konfirmasi Pesanan Selesai
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 backdrop-blur-md bg-slate-900/60" x-cloak x-transition>
        <div class="bg-white rounded-[3rem] p-10 w-full max-w-sm shadow-2xl shadow-black/20" @click.away="openModal = false">
            <div class="h-44 w-full mb-6 rounded-2xl bg-slate-50 flex items-center justify-center overflow-hidden p-0">
                <img :src="selectedImg" class="w-full h-full object-cover">
            </div>
            
            <h3 class="text-2xl font-black mb-1 text-slate-900">Pilih Rasa ✨</h3>
            <p class="text-xs text-slate-400 mb-8 font-bold">Kustomisasi kopi pilihanmu.</p>
            
            <div class="space-y-3">
                <template x-for="variant in variants" :key="variant">
                    <label class="flex items-center p-4 bg-slate-50 rounded-2xl cursor-pointer hover:bg-orange-50 border-2 border-transparent hover:border-orange-100 transition duration-300">
                        <input type="radio" name="coffee_v" :value="variant" x-model="selectedVariant" class="text-orange-500 focus:ring-orange-500">
                        <span class="ml-4 font-bold text-slate-700" x-text="variant"></span>
                    </label>
                </template>
            </div>

            <div class="flex space-x-4 mt-10">
                <button @click="openModal = false; selectedVariant = ''" class="flex-1 py-4 text-slate-400 font-bold uppercase text-[10px] tracking-widest">Batal</button>
                <button @click="if(selectedVariant) { 
                            if(selectedMenu == 'Buah') { qtyBuah++; lastFruitVariant = selectedVariant; } 
                            else { qtyMint++; } 
                            openModal = false; selectedVariant = ''; 
                        } else { alert('Pilih rasa dulu ya!'); }" 
                        class="flex-1 bg-orange-500 text-white py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-lg shadow-orange-100 hover:bg-orange-600">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>

</body>
</html>