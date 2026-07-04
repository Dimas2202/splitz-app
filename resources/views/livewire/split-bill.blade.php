<div class="grid grid-cols-1 md:grid-cols-3 gap-6" @ledakan-confetti.window="confetti({ particleCount: 150, spread: 80, origin: { y: 0.6 } })">
    
    <div class="md:col-span-2 space-y-6">
        
        <div class="card bg-base-100 shadow-xl border border-base-200">
            <div class="card-body">
                <h2 class="card-title text-primary text-lg">📍 Info Tempat & Pajak</h2>
                <div class="md:col-span-3 mt-2">
                <label class="label text-xs text-gray-400">💳 Info Transfer (Bank / DANA / GoPay / ShopeePay)</label>
                <input type="text" wire:model.live="bankInfo" class="input input-bordered input-sm w-full font-semibold text-accent" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                    <div>
                        <label class="label text-xs text-gray-400">Nama Tempat</label>
                        <input type="text" wire:model.live="title" class="input input-bordered input-sm w-full font-bold" />
                    </div>
                    <div>
                        <label class="label text-xs text-gray-400">Pajak / Tax (%)</label>
                        <input type="number" wire:model.live="tax" class="input input-bordered input-sm w-full" />
                    </div>
                    <div>
                        <label class="label text-xs text-gray-400">Service Charge (%)</label>
                        <input type="number" wire:model.live="service" class="input input-bordered input-sm w-full" />
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-xl border border-base-200">
            <div class="card-body">
                <h2 class="card-title text-secondary text-lg">👥 Siapa Aja Yang Ikut?</h2>
                
                <form wire:submit.prevent="addFriend" class="flex gap-2 mt-2">
                    <input type="text" wire:model="newFriend" placeholder="Ketik nama teman (misal: Rara)..." class="input input-bordered input-sm flex-1" />
                    <button type="submit" class="btn btn-secondary btn-sm">+ Tambah Teman</button>
                </form>

                <div class="flex flex-wrap gap-2 mt-4">
                    @foreach($friends as $index => $friend)
                        <div class="badge badge-lg badge-outline gap-2 py-3 px-4 border-secondary text-secondary">
                            👤 {{ $friend }}
                            <button type="button" wire:click="removeFriend({{ $index }})" class="hover:text-error font-bold ml-1">✕</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-xl border border-base-200">
            <div class="card-body">
                <h2 class="card-title text-accent text-lg">🍕 Tambah Menu Pesanan</h2>
                
                <form wire:submit.prevent="addItem" class="space-y-4 mt-2 bg-base-200 p-4 rounded-lg border border-base-300">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" wire:model="newItemName" placeholder="Nama Menu (misal: Kopi Gula Aren)" class="input input-bordered input-sm w-full" />
                        <input type="number" wire:model="newItemPrice" placeholder="Harga (misal: 25000)" class="input input-bordered input-sm w-full" />
                    </div>

                    <div>
                        <label class="label text-xs text-gray-400">Siapa aja yang makan/minum ini? (Bisa pilih > 1)</label>
                        <div class="flex flex-wrap gap-3 mt-1">
                            @foreach($friends as $friend)
                                <label class="cursor-pointer label gap-2 bg-base-100 px-3 py-1 rounded border border-gray-700 hover:border-accent">
                                    <input type="checkbox" wire:model="newItemConsumers" value="{{ $friend }}" class="checkbox checkbox-xs checkbox-accent" />
                                    <span class="label-text text-sm font-semibold">{{ $friend }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-accent btn-sm w-full">+ Masukkan ke Daftar Pesanan</button>
                </form>

                @if(count($items) > 0)
                    <div class="overflow-x-auto mt-4">
                        <table class="table table-zebra table-xs md:table-sm w-full">
                            <thead>
                                <tr class="text-gray-400">
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Dimakan Oleh</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $index => $item)
                                    <tr>
                                        <td class="font-bold">{{ $item['name'] }}</td>
                                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td>
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($item['consumers'] as $consumer)
                                                    <span class="badge badge-xs badge-info">{{ $consumer }}</span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" wire:click="removeItem({{ $index }})" class="btn btn-ghost btn-xs text-error">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-xs text-gray-500 py-4">Belum ada menu yang ditambahkan.</p>
                @endif

            </div>
        </div>

    </div>

    <div class="md:col-span-1">
        <div class="card bg-gradient-to-b from-base-100 to-base-200 shadow-2xl border-2 border-primary sticky top-6">
            <div class="card-body">
                <div class="flex items-center justify-between border-b border-gray-700 pb-3">
                    <h2 class="card-title text-primary">⚡ Total Bayar</h2>
                    <span class="badge badge-primary badge-sm">Real-Time</span>
                </div>
                
                <p class="text-xs text-gray-400 mt-1">{{ $title }}</p>
                <p class="text-[11px] text-gray-500 mb-4">(Sudah termasuk Pajak {{ $tax }}% & Service {{ $service }}%)</p>

                <div class="space-y-3 my-2">
                    @foreach($this->calculatedBills as $friend => $total)
                        <div class="flex justify-between items-center bg-base-300 p-3 rounded-lg border border-gray-700">
                            <span class="font-bold text-sm text-gray-200">👤 {{ $friend }}</span>
                            <span class="font-extrabold text-accent text-base">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="divider my-2"></div>

                <!-- Banner jika Bill sudah dikunci -->
                @if($isLocked)
                    <div class="alert alert-success py-2 px-3 my-2 shadow-lg animate-bounce">
                        <span class="text-xs font-extrabold text-black">🎉 BILL SIAP PATUNGAN!</span>
                    </div>
                @endif

                <!-- Tombol Selesai & Kunci Bill (Trigger Confetti) -->
                <button type="button" wire:click="lockBill" class="btn {{ $isLocked ? 'btn-warning' : 'btn-primary' }} btn-sm w-full gap-2 font-bold shadow-lg transition-all">
                    {{ $isLocked ? '🔓 Buka Kunci Edit' : '🔒 Selesai Hitung & Kunci Bill' }}
                </button>

                <a href="{{ $this->whatsappLink }}" target="_blank" class="btn btn-success btn-sm w-full gap-2 font-bold text-black shadow-lg hover:scale-105 transition-all">
                💬 Kirim Rincian ke WhatsApp
                </a>
            </div>
        </div>
    </div>

</div>