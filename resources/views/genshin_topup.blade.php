@extends('layouts.app')

@section('title', 'Top Up')

@section('content')
<div class="container">

    <!-- Game Information and Top Up Form Row -->
    <div class="content-wrapper">
        <!-- Game Information -->
        <div class="info-card">
            <div class="game-header">
                <img src="{{ asset('images/genshin.jpeg') }}" alt="Mobile Legends" class="game-logo">
                <div class="game-info">
                    <h3>Genshin Impact</h3>
                    <p>Top up Primogems Genshin hanya dalam hitungan detik. Cukup masukan Username MLBB Anda. Dihitung dari jumlah Diamond yang Anda inginkan, langsung ditambahkan ke akun Mobile Legends Anda.</p>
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
                            <input type="text" id="userID" name="userID" placeholder="UserID" required>
                            <input type="text" id="serverID" name="serverID" placeholder="ServerID" required>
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
            <div class="item">
                <input type="radio" id="option13" name="diamond" value="650">
                <label for="option13">
                    650 Diamonds + 65 Bonus - Rp. 195.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option14" name="diamond" value="700">
                <label for="option14">
                    700 Diamonds + 70 Bonus - Rp. 210.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option15" name="diamond" value="750">
                <label for="option15">
                    750 Diamonds + 75 Bonus - Rp. 225.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option16" name="diamond" value="800">
                <label for="option16">
                    800 Diamonds + 80 Bonus - Rp. 240.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option17" name="diamond" value="850">
                <label for="option17">
                    850 Diamonds + 85 Bonus - Rp. 255.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option18" name="diamond" value="900">
                <label for="option18">
                    900 Diamonds + 90 Bonus - Rp. 270.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option19" name="diamond" value="950">
                <label for="option19">
                    950 Diamonds + 95 Bonus - Rp. 285.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option20" name="diamond" value="1000">
                <label for="option20">
                    1000 Diamonds + 100 Bonus - Rp. 300.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option21" name="diamond" value="1050">
                <label for="option21">
                    1050 Diamonds + 105 Bonus - Rp. 315.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option22" name="diamond" value="1100">
                <label for="option22">
                    1100 Diamonds + 110 Bonus - Rp. 330.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option23" name="diamond" value="1150">
                <label for="option23">
                    1150 Diamonds + 115 Bonus - Rp. 345.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option24" name="diamond" value="1200">
                <label for="option24">
                    1200 Diamonds + 120 Bonus - Rp. 360.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option25" name="diamond" value="1250">
                <label for="option25">
                    1250 Diamonds + 125 Bonus - Rp. 375.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option26" name="diamond" value="1300">
                <label for="option26">
                    1300 Diamonds + 130 Bonus - Rp. 390.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option27" name="diamond" value="1350">
                <label for="option27">
                    1350 Diamonds + 135 Bonus - Rp. 405.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option28" name="diamond" value="1400">
                <label for="option28">
                    1400 Diamonds + 140 Bonus - Rp. 420.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option29" name="diamond" value="1450">
                <label for="option29">
                    1450 Diamonds + 145 Bonus - Rp. 435.000,- 
                    <img src="{{ asset('images/diamondml.png') }}" alt="Diamond" class="diamond-icon">
                </label>
            </div>
            <div class="item">
                <input type="radio" id="option30" name="diamond" value="1500">
                <label for="option30">
                    1500 Diamonds + 150 Bonus - Rp. 450.000,- 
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
                        <img src="{{ asset('images/qris-logo.png') }}" alt="Diamond" class="payment-logo">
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
            <div class="form-card">
                <div class="form-section">
                    <label for="whatsapp">4. No. WhatsApp</label>
                    <div class="input-whatsapp">
                        <input type="text" id="whatsapp" name="whatsapp" placeholder="08xxxxxxxx" required oninput="this.value = this.value.replace(/[^0-9]/g, '');" maxlength="15">
                    </div>                                        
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
