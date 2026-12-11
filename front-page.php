<?php
/**
 * Front Page Template — Tema 05 Obsidian Cobalt Bento (Figma 4178:325)
 *
 * @package SMAN_1_Namakota
 */

get_header();
?>

<!-- SECTION 1: DARK OBSIDIAN BENTO HERO -->
<section class="ob-hero-sec">
	<div class="ws-container">
		<div class="ob-hero-grid">
			<div class="ob-hero-left">
				<span class="ob-overline">KURIKULUM MERDEKA &middot; PEMINATAN MIPA, IPS &amp; BAHASA</span>
				<h1 class="ob-hero-h1">Pusat Unggulan Sains, Karakter &amp; Inovasi Digital SMAN 1 Namakota</h1>
				<p class="ob-hero-desc">Sekolah negeri terakreditasi A sejak 1985 dengan ekosistem akademik berbasis data, bimbingan olimpiade nasional, serta portal PPDB dan kelulusan terintegrasi.</p>
				<div class="ob-hero-ctas">
					<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-primary">Daftar PPDB 2026 &rarr;</a>
					<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ws-btn ws-btn-dark">Cek Kelulusan NISN</a>
				</div>
				<div class="ob-stat-4">
					<div class="ob-stat-card"><strong>1.250</strong><span>Siswa Aktif</span></div>
					<div class="ob-stat-card"><strong>75</strong><span>Guru &amp; Tendik</span></div>
					<div class="ob-stat-card"><strong>45</strong><span>Rombel</span></div>
					<div class="ob-stat-card"><strong>96/100</strong><span>Akreditasi A</span></div>
				</div>
			</div>

			<div class="ob-hero-right">
				<div class="ob-campus-frame">
					<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Gedung SMAN 1 Namakota" loading="eager">
				</div>
				<div class="ob-quick-2">
					<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ob-quick-card ob-quick-cobalt">
						<i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
						<strong>PPDB 2026/2027 Dibuka</strong>
						<span>Jalur Zonasi, Prestasi &amp; Afirmasi &mdash; Daftar online &rarr;</span>
					</a>
					<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ob-quick-card">
						<i class="fa-regular fa-circle-check" aria-hidden="true"></i>
						<strong>Cek Kelulusan &amp; SKL</strong>
						<span>Verifikasi NISN resmi &amp; unduh SKL PDF instan &rarr;</span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 2: SAMBUTAN & CONTRAST BENTO -->
<section class="ws-section ws-section-surface">
	<div class="ws-container">
		<div class="ob-sambutan-grid reveal-up">
			<div class="ob-sambutan-white">
				<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Ahmad Hidayat Ali, M.Pd" class="ob-kepsek-img">
				<div>
					<span class="ob-tag-sky">SAMBUTAN KEPALA SEKOLAH</span>
					<h2>Ahmad Hidayat Ali, M.Pd</h2>
					<p class="ob-quote">&ldquo;Kami memadukan kedisiplinan akademik, penguasaan sains-teknologi, dan keterbukaan layanan digital agar setiap siswa SMAN 1 Namakota bertumbuh maksimal menuju perguruan tinggi terbaik.&rdquo;</p>
					<span class="ob-nip">Pembina Utama Muda (IV/c) &middot; NIP 19710412 199512 1 002</span>
				</div>
			</div>

			<div class="ob-stack-2">
				<a href="<?php echo sman1_url( '/identitas' ); ?>" class="ob-bento-dark">
					<small>IDENTITAS &amp; SEJARAH 1985</small>
					<p>NPSN 20219304 &middot; Berdiri 17 Juli 1985 &middot; 18.400+ Alumni di PTN &amp; Industri &rarr;</p>
				</a>
				<a href="<?php echo sman1_url( '/visi-misi' ); ?>" class="ob-bento-cobalt">
					<small>VISI, MISI &amp; STRUKTUR ORGANISASI</small>
					<p>Unggul akademik, berakhlak mulia, didukung Komite, 4 Wakasek, TU, Wali Kelas &amp; BK &rarr;</p>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 3: DARK OBSIDIAN VIDEO PROFIL & PRESTASI -->
<section class="ws-section ws-section-dark">
	<div class="ws-container">
		<div class="ws-video-prestasi-grid">
			<button type="button" class="ws-video-card reveal-up" data-open-video aria-label="Putar Video Profil Sekolah">
				<img src="<?php echo sman1_asset( 'img/video-profil.png' ); ?>" alt="Video Profil Sekolah" class="ws-video-poster">
				<span class="ws-video-scrim" aria-hidden="true"></span>
				<span class="ob-play-orb"><i class="fa-solid fa-play" aria-hidden="true"></i></span>
			</button>

			<div class="ws-prestasi-stack reveal-up">
				<span class="ob-overline" style="margin-bottom:0;">VIDEO PROFIL (04:18) &amp; PRESTASI 2026</span>
				<h2 class="ws-section-title">Rekam Jejak Prestasi &amp; Testimoni</h2>
				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ob-prestasi-row">
					<span class="ob-badge-cobalt">EMAS OSN PROVINSI</span>
					<span>Fisika &mdash; M. Fajar Ramadhan (XI MIPA 1)</span>
				</a>
				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ob-prestasi-row">
					<span class="ob-badge-cobalt">PERAK NASIONAL</span>
					<span>Kompetisi Robotika &amp; AI Pelajar &mdash; Tim KIR</span>
				</a>
				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ob-prestasi-row">
					<span class="ob-badge-cobalt">JUARA 1 NSDC</span>
					<span>Debat Bahasa Inggris Tingkat Kota &mdash; Nabila dkk.</span>
				</a>
				<div class="ob-testi-dark">&ldquo;Pembinaan olimpiade &amp; pemetaan SNBP membantu saya diterima di Informatika ITB.&rdquo; &mdash; <strong>Nadya Larasati, Alumni 2024</strong></div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 4: 3-COLUMN BENTO — BERITA, AGENDA & DARK CALENDAR -->
<section class="ws-section ws-section-white">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<h2 class="ws-section-title">Berita Terbaru, Agenda &amp; Kalender Juli 2026</h2>
			<div class="ws-filter-pills" data-filter-group="ob-news-feed">
				<button type="button" class="ws-pill-btn is-active" data-filter="all">Semua</button>
				<button type="button" class="ws-pill-btn" data-filter="berita">Berita</button>
				<button type="button" class="ws-pill-btn" data-filter="artikel">Artikel</button>
				<button type="button" class="ws-pill-btn" data-filter="agenda">Agenda</button>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-pill-btn">Cetak Kalender</a>
			</div>
		</div>

		<div class="ob-3col-bento reveal-up">
			<a href="<?php echo sman1_url( '/berita-detail/?b=osn-fisika-2026' ); ?>" class="ob-featured-card">
				<img src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>" alt="Tim Fisika SMAN 1 Namakota">
				<div class="ob-featured-body">
					<span class="ob-tag-sky">BERITA UTAMA &middot; 10 JUN 2026</span>
					<h3>Tim Fisika SMAN 1 Namakota Raih Emas OSN Tingkat Provinsi 2026</h3>
					<p>Riset energi surya terapan mengantarkan dua siswa kelas XI MIPA melaju ke tingkat nasional.</p>
				</div>
			</a>

			<div class="ob-mid-stack" id="ob-news-feed">
				<a href="<?php echo sman1_url( '/berita-detail/?b=strategi-literasi-utbk' ); ?>" class="ob-mid-card" data-cat="artikel">
					<small>ARTIKEL &middot; 04 JUN</small>
					<strong>Strategi Literasi Numerasi Efektif Hadapi UTBK-SNBT</strong>
					<span>Panduan persiapan mandiri dari tim kurikulum.</span>
				</a>
				<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ob-mid-card" data-cat="berita">
					<small>PENGUMUMAN &middot; 28 MEI</small>
					<strong>Verifikasi Berkas &amp; Daftar Ulang PPDB Jalur Prestasi</strong>
					<span>Unggah dokumen asli melalui portal sebelum 30 Juni.</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ob-mid-card" data-cat="agenda">
					<small>AGENDA &middot; 14 JUL</small>
					<strong>MPLS Siswa Baru 2026 &amp; Sosialisasi Orang Tua (22 Jul)</strong>
					<span>Lapangan Utama &amp; Auditorium &middot; 07.00&ndash;13.00 WIB.</span>
				</a>
			</div>

			<div class="ob-dark-cal" id="ws-home-calendar">
				<div class="ob-dark-cal-title">Kalender &middot; Juli 2026</div>
				<div class="ws-cal-weekdays">
					<span class="ws-cal-weekday">Sn</span><span class="ws-cal-weekday">Sl</span><span class="ws-cal-weekday">Rb</span><span class="ws-cal-weekday">Km</span><span class="ws-cal-weekday">Jm</span><span class="ws-cal-weekday">Sb</span><span class="ws-cal-weekday">Mg</span>
				</div>
				<div class="ws-cal-grid">
					<span class="ws-cal-cell is-muted">29</span><span class="ws-cal-cell is-muted">30</span>
					<?php
					$cal_notes = array(
						14 => '14 Jul 2026: MPLS Hari ke-2 Siswa Baru Kelas X.',
						22 => '22 Jul 2026: Rapat Pleno Komite & Orang Tua di Auditorium.',
						27 => '27 Jul 2026: Libur Nasional Tahun Baru Islam 1448 H.',
					);
					for ( $d = 1; $d <= 31; $d++ ) :
						$cls = 'ws-cal-cell';
						if ( in_array( $d, array( 14, 22 ), true ) ) {
							$cls .= ' is-event';
						} elseif ( $d === 27 ) {
							$cls .= ' is-holiday';
						}
						$note_attr = isset( $cal_notes[ $d ] ) ? ' data-cal-note="' . esc_attr( $cal_notes[ $d ] ) . '"' : '';
						?>
						<span class="<?php echo esc_attr( $cls ); ?>"<?php echo $note_attr; ?>><?php echo esc_html( $d ); ?></span>
					<?php endfor; ?>
				</div>
				<div class="ob-cal-note" id="ws-cal-note-text">&bull; 14 Jul: MPLS &nbsp;&bull; 22 Jul: Rapat Komite</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 5: FASILITAS, DARK 7 EKSKUL BAR, 6 UNIT KERJA & STAF -->
<section class="ws-section ws-section-surface">
	<div class="ws-container">
		<h2 class="ws-section-title reveal-up" style="margin-bottom:24px;">Fasilitas Kampus, 7 Ekstrakurikuler &amp; 6 Unit Kerja</h2>

		<div class="ob-fas-4 reveal-up">
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=perpustakaan' ); ?>" class="ob-fas-card">
				<img src="<?php echo sman1_asset( 'img/perpustakaan.png' ); ?>" alt="Perpustakaan Digital">
				<div><strong>Perpustakaan Digital</strong><span>18.500+ buku &amp; e-journal</span></div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=lab-ipa' ); ?>" class="ob-fas-card">
				<img src="<?php echo sman1_asset( 'img/lab-ipa.png' ); ?>" alt="Lab IPA Terpadu">
				<div><strong>Lab IPA Terpadu</strong><span>Fisika, Kimia &amp; Biologi SNI</span></div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=lab-komputer' ); ?>" class="ob-fas-card">
				<img src="<?php echo sman1_asset( 'img/lab-komputer.png' ); ?>" alt="Lab Komputer & CBT">
				<div><strong>Lab Komputer &amp; CBT</strong><span>120 unit PC gigabit</span></div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=sarana-olahraga' ); ?>" class="ob-fas-card">
				<img src="<?php echo sman1_asset( 'img/olahraga-gor.png' ); ?>" alt="Olahraga, Aula & Musholla">
				<div><strong>Olahraga, Aula &amp; Musholla</strong><span>Basket, futsal &amp; auditorium</span></div>
			</a>
		</div>

		<div class="ob-ekskul-bar reveal-up">
			<span class="ob-ekskul-lbl">7 EKSKUL:</span>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">Pramuka</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">PMR Wira</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">KIR &amp; Robotika</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">Paskibra</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">Basket &amp; Futsal</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">Paduan Suara</a>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ob-ekskul-chip">Rohis &amp; Literasi</a>
		</div>

		<div class="ob-unit-6 reveal-up">
			<a href="<?php echo sman1_url( '/kurikulum' ); ?>" class="ob-unit-card"><strong>Wakasek Kurikulum</strong><span>Unit Layanan Aktif</span></a>
			<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ob-unit-card"><strong>Wakasek Kesiswaan</strong><span>Unit Layanan Aktif</span></a>
			<a href="<?php echo sman1_url( '/humas' ); ?>" class="ob-unit-card"><strong>Wakasek Humas</strong><span>Unit Layanan Aktif</span></a>
			<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ob-unit-card"><strong>Wakasek Sarpras</strong><span>Unit Layanan Aktif</span></a>
			<a href="<?php echo sman1_url( '/walikelas' ); ?>" class="ob-unit-card"><strong>Wali Kelas X&ndash;XII</strong><span>Unit Layanan Aktif</span></a>
			<a href="<?php echo sman1_url( '/bk' ); ?>" class="ob-unit-card"><strong>Bimbingan Konseling</strong><span>Unit Layanan Aktif</span></a>
		</div>

		<div class="ws-grid-3 reveal-up">
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini" style="background:#ffffff; border-color:var(--border-subtle);">
				<img src="<?php echo sman1_asset( 'img/guru-dian.png' ); ?>" alt="Dra. Hj. Ratna Kusuma, M.Pd" class="ws-staff-avatar">
				<div><h3>Dra. Hj. Ratna Kusuma, M.Pd</h3><span class="ws-staff-role">Wakasek Kurikulum &middot; Matematika</span><span class="ws-staff-nip">NIP 19740819 199903 2 004</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini" style="background:#ffffff; border-color:var(--border-subtle);">
				<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Budi Santoso, S.Pd., M.Si" class="ws-staff-avatar">
				<div><h3>Budi Santoso, S.Pd., M.Si</h3><span class="ws-staff-role">Wakasek Kesiswaan &middot; Fisika</span><span class="ws-staff-nip">NIP 19810325 200604 1 009</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-staff-mini" style="background:#ffffff; border-color:var(--border-subtle);">
				<img src="<?php echo sman1_asset( 'img/guru-dinda.png' ); ?>" alt="Siti Nurhaliza, S.Kom" class="ws-staff-avatar">
				<div><h3>Siti Nurhaliza, S.Kom</h3><span class="ws-staff-role">Koordinator Lab TIK &amp; Tendik</span><span class="ws-staff-nip">NIP 19881110 201402 2 003</span></div>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
