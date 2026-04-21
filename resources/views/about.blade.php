@extends('layouts.app')

@section('title', 'Tentang Kami - PLC')

@section('content')
<section class="section about-section">
    <div class="container">
        <div class="section-title">
            <h2>Tentang Peduli Lingkungan Community</h2>
            <p>Wadah masyarakat untuk peduli terhadap lingkungan melalui aksi nyata.</p>
        </div>
        
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-lg-6">
                <div class="vm-card">
                    <h4>🎯 Visi</h4>
                    <p>Mewujudkan lingkungan yang asri, bersih, dan lestari melalui kolaborasi masyarakat yang berkelanjutan.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="vm-card">
                    <h4>🚀 Misi</h4>
                    <ul class="mb-0">
                        <li>Meningkatkan kesadaran lingkungan masyarakat</li>
                        <li>Melaksanakan aksi nyata pengelolaan sampah</li>
                        <li>Membangun kemitraan strategis dengan berbagai pihak</li>
                        <li>Menyediakan edukasi lingkungan yang mudah diakses</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Lokasi dengan Map -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="vm-card">
                    <div class="text-center mb-4">
                        <div style="width: 50px; height: 50px; background: var(--light-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="bi bi-geo-alt-fill" style="font-size: 1.5rem; color: var(--primary-green);"></i>
                        </div>
                        <h4 style="color: var(--primary-green); margin-bottom: 5px;">Lokasi Kami</h4>
                        <p class="text-muted mb-0">Balai Desa Kedaleman<br>Kecamatan Rogojampi, Kabupaten Banyuwangi, Jawa Timur</p>
                    </div>
                    
                    <!-- Google Maps Embed -->
                    <div style="width: 100%; height: 450px; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(46,89,54,0.1);">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4503.036059755205!2d114.28937909999998!3d-8.315990099999985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd157160c647ee9%3A0x7f7dc8e1c86bb82e!2sBalai%20Desa%20Kedaleman!5e1!3m2!1sid!2sid!4v1775725755054!5m2!1sid!2sid" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi PLC - Balai Desa Kedaleman">
                        </iframe>
                    </div>
                    <p class="text-center text-muted small mt-3">
                        <i class="bi bi-info-circle me-1"></i>Klik peta untuk melihat detail lokasi dan rute
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection