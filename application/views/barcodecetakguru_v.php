<?php
$barcode_width = 4; // 1cm in pixels
$barcode_height = 2.5;
function truncateString($string, $length = 15) {
    // Check if the string needs to be truncated
    if (strlen($string) > $length) {
        // Truncate the string and append ellipsis
        return substr($string, 0, $length) . '..';
    }
    // Return the original string if no truncation is needed
    return $string;
}
?>
<style>
    img {
        width: 100%;
        height: 1.5cm;
    }

    .barc {
        height: <?= $barcode_height; ?>cm;
        width: <?= $barcode_width; ?>cm;
        margin: 1px;
        padding: 5px;
        border: black solid 1px;
        float:left;
    }

    .nama {

        text-align: center;
    }
</style>
<?php

if (isset($_GET['barcode']) && $_GET['barcode'] > 0) {
    $this->db->where("user.user_nik", $_GET['barcode']);
}
$userd = $this->db->from("user")
->order_by("user_name", "ASC")
->get();
// echo $this->db->last_query();die;
foreach ($userd->result() as $row) {
    $kode_barcode = $row->user_nik;
    $user_name = truncateString($row->user_name);
    $file_gambar = base_url("barcode?text=" . $kode_barcode . "&print=false&size=65");
?>
    <div class="barc">
        <img src="<?php echo $file_gambar; ?>">
        <div class="nama"><?= $user_name; ?></div>
        <div class="nama"><?= $kode_barcode; ?></div>
    </div>
<?php } ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        window.print();
    });
</script>