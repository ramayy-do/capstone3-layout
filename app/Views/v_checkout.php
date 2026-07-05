<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden',
            'name' => 'total_harga',
            'id'   => 'total_harga'
        ]) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true
            ]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control'
            ]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kode Kupon', 'kode_kupon', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'kode_kupon',
                'id'    => 'kode_kupon',
                'class' => 'form-control'
            ]) ?>
            <small class="text-muted">Tersedia: HEMAT (15%), SUPER (20%)</small>
        </div>
        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']
            ) ?>
        </div>

        <?= form_close() ?>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-body pt-3">
                <h5 class="card-title">Ringkasan Pesanan</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($items)) :
                            foreach ($items as $index => $item) :
                        ?>
                                <tr>
                                    <td><?= $item['name'] ?></td>
                                    <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                                    <td><?= $item['qty'] ?></td>
                                    <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                                </tr>
                        <?php
                            endforeach;
                        endif;
                        ?>

                        <tr>
                            <td colspan="2"></td>
                            <td>Subtotal</td>
                            <td><?= number_to_currency($total, 'IDR') ?></td>
                        </tr>
                        <tr id="row_diskon" style="display: none;">
                            <td colspan="2"></td>
                            <td><span class="text-danger">Diskon Kupon</span></td>
                            <td><span class="text-danger" id="text_diskon"></span></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>Biaya Admin</td>
                            <td><span id="text_admin"></span></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>Cashback</td>
                            <td><span class="text-success" id="text_cashback"></span></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td><span class="text-info">Subtotal<br><small>(+Admin -Kupon)</small></span></td>
                            <td><strong><span class="text-info" id="text_subtotal_akhir"></span></strong></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td><strong>Grand Total</strong><br><small>(incl. Ongkir)</small></td>
                            <td><strong><span id="total"></span></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        let ongkir = 0;
        let subtotal = <?= $total ?>;

        // Fungsi untuk format mata uang Rupiah
        const formatIDR = (angka) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        };

        hitungTotal();

        function hitungTotal() {
            // 1. Logika Kupon Promo
            let diskonPersen = 0;
            let kodeKupon = $("#kode_kupon").val().trim().toUpperCase();

            if (kodeKupon === 'HEMAT') {
                diskonPersen = 15;
            } else if (kodeKupon === 'SUPER') {
                diskonPersen = 20;
            }

            let diskonNominal = subtotal * (diskonPersen / 100);

            // 2. Logika Biaya Admin
            let biayaAdmin = subtotal > 20000000 ? subtotal * 0.0075 : subtotal * 0.005;

            // 3. Logika Cashback
            let cashback = subtotal > 10000000 ? subtotal * 0.02 : 0;

            // 4. Perhitungan Akhir
            let subtotalAkhir = (subtotal - diskonNominal) + biayaAdmin;
            let totalFinal = subtotalAkhir + ongkir;

            // Memperbarui tampilan di layar (DOM)
            $("#text_admin").text(formatIDR(biayaAdmin));
            $("#text_cashback").text(cashback > 0 ? formatIDR(cashback) : "IDR 0");
            $("#text_subtotal_akhir").text(formatIDR(subtotalAkhir));

            if (diskonNominal > 0) {
                $("#row_diskon").show();
                $("#text_diskon").text(`-${formatIDR(diskonNominal)} (${diskonPersen}%)`);
            } else {
                $("#row_diskon").hide();
            }

            $("#ongkir").val(ongkir);
            $("#total").text(formatIDR(totalFinal));
            $("#total_harga").val(totalFinal); // Dikirim ke Controller
        }

        // Memicu perhitungan ulang saat pengguna mengetik kode kupon
        $("#kode_kupon").on('input', function() {
            hitungTotal();
        });

        $('#kelurahan').select2({
            placeholder: 'Cari daerah tujuan',
            minimumInputLength: 3,
            ajax: {
                url: '<?= site_url('ajax/destinations') ?>',
                dataType: 'json',
                delay: 300,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return data;
                },
                cache: true
            }
        });

        $("#kelurahan").on('change', function() {
            let id_kelurahan = $(this).val();

            $("#layanan").empty();
            ongkir = 0;
            hitungTotal();

            $.ajax({
                url: "<?= site_url('ajax/costs') ?>",
                dataType: "json",
                data: {
                    destination: id_kelurahan
                },
                success: function(data) {
                    data.forEach(function(item) {
                        $("#layanan").append(
                            $('<option>', {
                                value: item.cost,
                                text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                            })
                        );
                    });
                }
            });
        });

        $("#layanan").on('change', function() {
            ongkir = parseInt($(this).val());
            hitungTotal();
        });
    });
</script>
<?= $this->endSection() ?>