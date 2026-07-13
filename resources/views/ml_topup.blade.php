@extends('layouts.app')

@section('title', 'Top Up')

@section('content')
<div class="container">

    <!-- Game Information and Top Up Form Row -->
    <div class="content-wrapper">
        <!-- Game Information -->
        <div class="info-card">
            <div class="game-header">
                <img src="{{ asset('images/emel.jpeg') }}" alt="Mobile Legends" class="game-logo">
                <div class="game-info">
                    <h3>Mobile Legends: Bang Bang</h3>
                    <p>Top up ML Diamond hanya dalam hitungan detik. Cukup masukan Username MLBB Anda. Dihitung dari jumlah Diamond yang Anda inginkan, langsung ditambahkan ke akun Mobile Legends Anda.</p>
                </div>
            </div>
        </div>

        <!-- Top Up Form with Separate Cards for Each Section -->
        <div class="form-card-wrapper">
            <!-- Player ID Section -->
            <div class="form-card">
                <form action="#" method="POST">
                    @csrf
                    <div class="form-section">
                        <label for="userID">1. Masukkan Player ID</label>
                        <div class="input-group">
                            <input type="number" id="userID" name="userID" placeholder="UserID" required>
                            <input type="number" id="serverID" name="serverID" placeholder="ServerID" required>
                        </div>
                        <small>*Silahkan masukkan User ID & Server ID Anda.</small>
                    </div>
            </div>

<!-- Item Selection Section -->
<div class="form-card">
    <div class="form-section">
        <label>2. Pilih Item</label>
        <div class="item-selection">
            <div class="item">
                <input type="radio" id="option1" name="diamond" value="50">
                <label for="option1">
                    50 Diamonds + 5 Bonus - Rp. 15.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option2" name="diamond" value="100">
                <label for="option2">
                    100 Diamonds + 10 Bonus - Rp. 30.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option3" name="diamond" value="150">
                <label for="option3">
                    150 Diamonds + 15 Bonus - Rp. 45.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option4" name="diamond" value="200">
                <label for="option4">
                    200 Diamonds + 20 Bonus - Rp. 60.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option5" name="diamond" value="250">
                <label for="option5">
                    250 Diamonds + 25 Bonus - Rp. 75.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option6" name="diamond" value="300">
                <label for="option6">
                    300 Diamonds + 30 Bonus - Rp. 90.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <!-- Repeating items from option 7 to option 30 -->
            <div class="item">
                <input type="radio" id="option7" name="diamond" value="350">
                <label for="option7">
                    350 Diamonds + 35 Bonus - Rp. 105.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option8" name="diamond" value="400">
                <label for="option8">
                    400 Diamonds + 40 Bonus - Rp. 120.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option9" name="diamond" value="450">
                <label for="option9">
                    450 Diamonds + 45 Bonus - Rp. 135.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option10" name="diamond" value="500">
                <label for="option10">
                    500 Diamonds + 50 Bonus - Rp. 150.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option11" name="diamond" value="550">
                <label for="option11">
                    550 Diamonds + 55 Bonus - Rp. 165.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option12" name="diamond" value="600">
                <label for="option12">
                    600 Diamonds + 60 Bonus - Rp. 180.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
        </div>                            
    </div>
</div>
<div class="form-card-payment">
    <div class="form-section">
        <label>3. Pilih Pembayaran</label>
        <div class="payment-options">
            <div class="item">
                <div class="payment-method">
                    <input type="radio" id="qris" name="payment" value="qris" required>
                    <label for="qris">
                        <img src="{{ asset('images/qris-logo.png') }}" alt="Diamond" class="payment-logo" style="filter: invert(1)">
                        <span class="price">Rp. 15.304,-</span>
                    </label>
                </div>
            </div>
            <label>E-WALLET</label>
            <div class="item">
                <div class="payment-method">
                    <input type="radio" id="gopay" name="payment" value="gopay">
                    <label for="gopay">
                        <img src="{{ asset('images/gopay-logo.png') }}" alt="Diamond" class="payment-logo">
                        <span class="price">Rp. 15.304,-</span>
                    </label>
                </div>
                <div class="payment-method">
                    <input type="radio" id="dana" name="payment" value="dana">
                    <label for="dana">
                        <img src="{{ asset('images/dana-logo.png') }}" alt="Diamond" class="payment-logo">
                        <span class="price">Rp. 15.304,-</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- WhatsApp Section -->
<div class="form-card" style="margin-bottom: 20px">
    <div class="form-section">
        <label for="whatsapp">4. No. WhatsApp</label>
            <div class="input-whatsapp">
                 <input type="text" id="whatsapp" name="whatsapp" placeholder="08xxxxxxxx" required oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="15">
        `           </div>                                        
                <div class ="text-button">
            <small>*Nomor WhatsApp diperlukan untuk menyimpan riwayat pesanan ini</small>
        <button type="submit" class="confirm-button">KONFIRMASI TOP UP</button>
    </div>
</form>
</div>
</div>
        </div>
    </div>
</div>
@endsection
