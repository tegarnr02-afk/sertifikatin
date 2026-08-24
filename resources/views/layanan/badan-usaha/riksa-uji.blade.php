@extends('layouts.app')
@section('title', $data['title'] . ' | Sertifikatin')

@section('content')
@include('layanan._layout', ['data' => $data])

<section class="layanan-body">
    <div class="container">
        <div class="layanan-grid">
            <div>

                {{-- Benefit --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-star"></i> Benefit yang Didapat</h2>
                    <ul class="check-list">
                        <li>Free Konsultasi</li>
                        <li>Sertifikat Audit</li>
                        <li>Free Konsultasi Online</li>
                    </ul>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h2>
                    <p style="font-size:14px;color:#374151;line-height:1.7;margin-bottom:14px">
                        Uji Riksa K3 (Keselamatan dan Kesehatan Kerja) adalah serangkaian pemeriksaan dan pengujian yang dilakukan pada peralatan, instalasi, dan lingkungan kerja untuk memastikan kesesuaiannya dengan standar K3 yang berlaku. Tujuannya adalah untuk mengidentifikasi potensi bahaya dan risiko kecelakaan, serta memastikan bahwa peralatan dan lingkungan kerja aman untuk digunakan.
                    </p>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <div style="padding:12px 14px;background:#F8FAFC;border-radius:8px;border-left:3px solid #880f06;">
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:4px">Uji Riksa Peralatan</p>
                            <p style="font-size:13px;color:#6B7280;line-height:1.6;margin:0">Pemeriksaan dan pengujian terhadap berbagai jenis peralatan kerja, seperti pesawat angkat, pesawat angkut, bejana tekan, instalasi listrik, dan lain-lain.</p>
                        </div>
                        <div style="padding:12px 14px;background:#F8FAFC;border-radius:8px;border-left:3px solid #880f06;">
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:4px">Uji Riksa Instalasi</p>
                            <p style="font-size:13px;color:#6B7280;line-height:1.6;margin:0">Pemeriksaan dan pengujian terhadap instalasi listrik, instalasi penangkal petir, dan instalasi lainnya di tempat kerja.</p>
                        </div>
                        <div style="padding:12px 14px;background:#F8FAFC;border-radius:8px;border-left:3px solid #880f06;">
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:4px">Uji Riksa Lingkungan Kerja</p>
                            <p style="font-size:13px;color:#6B7280;line-height:1.6;margin:0">Pengujian terhadap kondisi lingkungan kerja, seperti pencahayaan, ventilasi, kebisingan, dan lain-lain.</p>
                        </div>
                    </div>
                </div>

                {{-- Lingkup Sertifikasi --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-th-list"></i> Lingkup Sertifikasi Peralatan K3</h2>

                    <div style="display:flex;flex-direction:column;gap:14px;">

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Pesawat Angkat Angkut (PAA)</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Crane (Mobile Crane, Truck Crane, Hoist Crane, Overhead Crane, Gantry Crane, Jib Crane, Tower Crane)</li>
                                <li>Gondola</li>
                                <li>Forklift</li>
                                <li>Wheel Loader</li>
                                <li>Traktor</li>
                                <li>Dozer</li>
                                <li>Motor Grader</li>
                                <li>Dump Truck</li>
                                <li>Excavator</li>
                                <li>Belt Conveyor</li>
                                <li>Lori</li>
                                <li>Towing Truck</li>
                                <li>Kereta Gantung</li>
                                <li>Gerbong</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Pesawat Uap dan Bejana Tekan (PUBT)</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Boiler</li>
                                <li>Bejana Uap (Sterilizer)</li>
                                <li>Pompa</li>
                                <li>Back Pressure Vessel (BPV)</li>
                                <li>Compressor</li>
                                <li>Tabung Gas</li>
                                <li>Tangki Timbun</li>
                                <li>Pipa bertenaga / bertekanan</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Pesawat Tenaga Produksi</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Generator Set</li>
                                <li>Mesin Diesel</li>
                                <li>Mesin Turbin</li>
                                <li>Crusher</li>
                                <li>Mesin Perkakas</li>
                                <li>Mesin Produksi</li>
                                <li>Tanur</li>
                                <li>Transmisi Tenaga</li>
                                <li>Mekanik</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Instalasi Proteksi Kebakaran (IPK)</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Instalasi Hydrant</li>
                                <li>Fire Alarm</li>
                                <li>APAR</li>
                                <li>Instalasi Water Sprinkle</li>
                                <li>Instalasi Floading System (FM 200, Vesda System, CO2, dll)</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Instalasi Penyalur Petir (IPP)</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Lightning Rod / Lightning Tower</li>
                                <li>Earth Line</li>
                                <li>Grounding</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Instalasi Listrik</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Gardu</li>
                                <li>Trafo</li>
                                <li>PHB</li>
                                <li>Kabel</li>
                                <li>Grounding</li>
                            </ul>
                        </div>

                        <div>
                            <p style="font-size:13px;font-weight:700;color:#1E3A5F;margin-bottom:6px"><i class="fas fa-caret-right" style="color:#880f06;margin-right:6px"></i>Elevator dan Eskalator</p>
                            <ul style="font-size:13px;color:#374151;padding-left:18px;margin:0;line-height:1.9">
                                <li>Elevator dan Eskalator Penumpang</li>
                                <li>Elevator dan Eskalator Barang</li>
                                <li>Elevator dan Eskalator Khusus</li>
                            </ul>
                        </div>

                    </div>
                </div>

                {{-- Harga --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-tags"></i> Biaya Riksa Uji</h2>
                    <div class="price-list">
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Pesawat Uap dan Bejana Tekan</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Pesawat Tenaga dan Produksi</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Pesawat Angkat dan Angkut</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Instalasi Listrik dan Penyalur Petir</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Riksa Uji Elevator dan Eskalator</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                        <div class="price-item highlight">
                            <div>
                                <div class="price-label">Riksa Uji Instalasi Proteksi Kebakaran</div>
                                <div class="price-desc">Berkala: Rp 4.000.000</div>
                            </div>
                            <div class="price-value">Baru: Rp 4.500.000</div>
                        </div>
                    </div>
                    <p style="font-size:12px;color:#9CA3AF;margin-top:10px">* Harga sudah termasuk semua benefit di atas. Syarat dan ketentuan berlaku.</p>
                </div>

                {{-- FAQ --}}
                <div class="card-section">
                    <h2 class="section-title"><i class="fas fa-question-circle"></i> Pertanyaan Umum</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-q">Berapa lama proses pengurusan {{ $data['breadcrumb'] }}?</div>
                            <div class="faq-a">Durasi proses bervariasi tergantung jenis layanan dan kelengkapan dokumen. Konsultasikan dengan tim kami untuk estimasi waktu yang lebih akurat.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah layanan ini bisa diurus dari seluruh Indonesia?</div>
                            <div class="faq-a">Ya, kami melayani pengurusan dari seluruh Indonesia secara online. Tim kami berpengalaman dalam mengurus berbagai izin dan sertifikasi di berbagai daerah.</div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-q">Apakah ada garansi keberhasilan pengurusan?</div>
                            <div class="faq-a">Kami berkomitmen memberikan layanan terbaik dan pendampingan penuh. Tim kami berpengalaman dan memahami persyaratan serta prosedur yang berlaku.</div>
                        </div>
                    </div>
                </div>

            </div>

            <div>@include('layanan._sidebar', ['data' => $data])</div>
        </div>
    </div>
</section>

<style>
.faq-list { display: flex; flex-direction: column; gap: 14px; }
.faq-item { border: 1px solid #E5E7EB; border-radius: 8px; padding: 14px 16px; }
.faq-q { font-weight: 700; font-size: 14px; color: #1E3A5F; margin-bottom: 6px; }
.faq-a { font-size: 13.5px; color: #6B7280; line-height: 1.6; }

.price-list { display: flex; flex-direction: column; gap: 10px; }
.price-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #FAFAFA;
}
.price-item.highlight {
    background: #FFF5F5;
    border-color: #880f06;
}
.price-label { font-weight: 600; font-size: 14px; color: #1E3A5F; }
.price-desc { font-weight: 400; font-size: 12px; color: #9CA3AF; }
.price-value { font-weight: 700; font-size: 15px; color: #880f06; }
</style>

@endsection