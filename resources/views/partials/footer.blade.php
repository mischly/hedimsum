<style>
    /* FOOTER */
        .footer-section {
            background: #D0021B;
            color: #fff;
            padding: 24px 16px 0;
        }
        .footer-top {
            display: flex;
            flex-direction: column;
            gap: 18px;
            font-size: 12px;
        }
        .footer-top h6 {
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .footer-top a {
            color: #fff;
            text-decoration: none;
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }
        .footer-download {
            text-align: center;
            margin-top: 16px;
        }
        .footer-download p {
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 8px;
        }
        .footer-download a img {
            width: 35%;
        }
        .app-badges img {
            height: 34px;
            margin: 0 4px;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.3);
            margin-top: 18px;
            padding: 14px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
        }
        .footer-bottom .social-icons a {
            color: #fff;
            margin-left: 10px;
            font-size: 15px;
        }
</style>
<footer class="footer-section">
    <div class="footer-top">
        <div>
            <h6>PT Dimsum Indonesia</h6>
            <p>
                Alamat: Jl. Raya Kopo No.401, RT.007/RW.005, Kb. Lega, Kec. Bojongloa Kidul, Kota Bandung, Jawa Barat 40235<br><br>
                Operating hours<br>
                Weekday 09.00 - 20.00<br>
                Weekend 10.00 - 19.00<br><br>
                Telephone: 676767<br>
                E-mail: info@heidimsum.com
            </p>
        </div>
        <div>
            <h6>Layanan</h6>
            <a href="#">Delivery Order</a>
            <a href="#">Dine In</a>
        </div>
        <div>
            <h6>Info</h6>
            <a href="#">Privacy Policy</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="#">FAQ</a>
        </div>
    </div>

    <div class="footer-download">
        <p>DOWNLOAD APP</p>
        <a href="#"><img src="{{ asset('images/gplay.png') }}" alt="Google Play"></a>
        <a href="#"><img src="{{ asset('images/appstore.png') }}" alt="App Store"></a>
    </div>

    <div class="footer-bottom">
        <span>© {{ date('Y') }} info@heidimsum.com by PT Dimsum Indonesia Tbk. | All rights reserved.</span>
        <div class="social-icons">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-whatsapp"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-twitter-x"></i></a>
        </div>
    </div>
</footer>