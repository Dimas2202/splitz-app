<?php

namespace App\Livewire;

use Livewire\Component;

class SplitBill extends Component
{
    public $isLocked = false;

    public $bankInfo = 'BRI 343201050153532 a.n. Muhammad Dimas Dwi Maulana / GoPay 085346569330';

    // Variabel untuk menyimpan data kafe & pajak
    public $title = 'Nongkrong di Cafe Senja';
    public $tax = 10; // Pajak 10%
    public $service = 5; // Service Charge 5%

    // Variabel untuk menyimpan daftar teman
    public $friends = ['Budi', 'Sisi', 'Alex'];
    public $newFriend = '';

    // Variabel untuk menyimpan daftar pesanan menu
    public $items = [];
    public $newItemName = '';
    public $newItemPrice = '';
    public $newItemConsumers = [];

    // Fungsi untuk menambah teman baru
    public function addFriend()
    {
        if (!empty($this->newFriend) && !in_array($this->newFriend, $this->friends)) {
            $this->friends[] = $this->newFriend;
            $this->newFriend = ''; // Kosongkan kolom input lagi
        }
    }

    // Fungsi untuk menghapus teman
    public function removeFriend($index)
    {
        unset($this->friends[$index]);
        $this->friends = array_values($this->friends); // Rapikan urutan
    }

    // Fungsi untuk menambah menu makanan
    public function addItem()
    {
        if (!empty($this->newItemName) && !empty($this->newItemPrice) && !empty($this->newItemConsumers)) {
            $this->items[] = [
                'name' => $this->newItemName,
                'price' => (int) $this->newItemPrice,
                'consumers' => $this->newItemConsumers,
            ];

            // Kosongkan kolom input menu setelah berhasil ditambah
            $this->newItemName = '';
            $this->newItemPrice = '';
            $this->newItemConsumers = [];
        }
    }

    // Fungsi untuk menghapus menu makanan
    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    // Fungsi ajaib untuk menghitung total tagihan PER ORANG secara Real-Time!
    public function getCalculatedBillsProperty()
    {
        $totals = [];
        foreach ($this->friends as $friend) {
            $totals[$friend] = 0;
        }

        // Hitung harga makanan dibagi rata ke orang yang memakannya
        foreach ($this->items as $item) {
            $count = count($item['consumers']);
            if ($count > 0) {
                $splitPrice = $item['price'] / $count;
                foreach ($item['consumers'] as $consumer) {
                    if (isset($totals[$consumer])) {
                        $totals[$consumer] += $splitPrice;
                    }
                }
            }
        }

        // Tambahkan Pajak & Service ke tagihan masing-masing orang
        $finalBills = [];
        foreach ($totals as $friend => $total) {
            $taxAmount = $total * ($this->tax / 100);
            $serviceAmount = $total * ($this->service / 100);
            $finalBills[$friend] = round($total + $taxAmount + $serviceAmount);
        }

        return $finalBills;
    }

    // Fungsi untuk mengunci bill dan memicu animasi Confetti!
    public function lockBill()
    {
        $this->isLocked = !$this->isLocked; // Ubah status dari false ke true (atau sebaliknya)
        
        if ($this->isLocked) {
            // INI DIA SIHIRNYA: PHP mengirim sinyal 'ledakan-confetti' ke browser!
            $this->dispatch('ledakan-confetti');
        }
    }

    // Fungsi untuk generate link WhatsApp otomatis
    public function getWhatsappLinkProperty()
    {
    $text = "💸 *RINCIAN PATUNGAN NONGKRONG*\n";
    $text .= "📍 *" . $this->title . "*\n\n";

    foreach ($this->calculatedBills as $friend => $total) {
        $text .= "👤 *" . $friend . "* : Rp " . number_format($total, 0, ',', '.') . "\n";
    }

    $text .= "\n_(Sudah termasuk Pajak " . $this->tax . "% & Service " . $this->service . "%)_\n\n";
    $text .= "💳 *Yuk transfer ke:* \n" . $this->bankInfo . "\n\n";
    $text .= "🙏 _Dihitung otomatis pakai SplitZ!_";

    return "https://api.whatsapp.com/send?text=" . urlencode($text);
    }

    public function render()
    {
        return view('livewire.split-bill');
    }
}