<?php
session_start();

$message = "";
$result = "";
$document = "";
$signature = "";
$key = "";

if (!isset($_SESSION['secret_key'])) {
    $_SESSION['secret_key'] = "";
}

if (isset($_POST['generate_key'])) {
    $_SESSION['secret_key'] = bin2hex(random_bytes(16));
    $message = "Key berhasil dibuat.";
}

if (isset($_POST['sign'])) {
    $key = $_POST['key'];
    $document = $_POST['document'];

    if ($key == "" || $document == "") {
        $message = "Dokumen dan key wajib diisi.";
    } else {
        $signature = hash_hmac('sha256', $document, $key);
        $message = "Dokumen berhasil ditandatangani.";
    }
}

if (isset($_POST['verify'])) {
    $key = $_POST['key'];
    $document = $_POST['document'];
    $signature = $_POST['signature'];

    if ($key == "" || $document == "" || $signature == "") {
        $result = "Data belum lengkap.";
    } else {
        $new_signature = hash_hmac('sha256', $document, $key);

        if (hash_equals($signature, $new_signature)) {
            $result = "VALID - Dokumen asli dan tidak dimodifikasi.";
        } else {
            $result = "TIDAK VALID / DIMODIFIKASI - Isi dokumen sudah berubah.";
        }
    }
}

if (isset($_POST['ubah_andi'])) {
    $document = str_replace("Budi", "Andi", $_POST['document']);
    $signature = $_POST['signature'];
    $key = $_POST['key'];
    $message = "Simulasi modifikasi berhasil: kata Budi diubah menjadi Andi.";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Web Verifikator Dokumen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-700 via-indigo-700 to-purple-800 p-6 text-gray-500">

    <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-2xl p-8">

        <h1 class="text-3xl font-bold text-center text-gray-500 mb-2">
            Web Verifikator Dokumen
        </h1>

        <p class="text-center text-gray-400 mb-8">
            Generate Key, Tanda Tangani Dokumen, dan Verifikasi Keaslian Dokumen
        </p>

        <?php if ($message != "") : ?>
            <div class="mb-5 p-4 rounded-xl bg-blue-100 text-gray-500 font-semibold">
                <?= $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($result != "") : ?>
            <?php if (strpos($result, "VALID") === 0) : ?>
                <div class="mb-5 p-5 rounded-xl bg-green-100 border border-green-400 text-gray-500 font-bold text-center">
                    <?= $result; ?>
                </div>
            <?php else : ?>
                <div class="mb-5 p-5 rounded-xl bg-red-100 border border-red-400 text-gray-500 font-bold text-center">
                    <?= $result; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" class="space-y-6">

            <div class="bg-gray-50 p-6 rounded-2xl border">
                <h2 class="text-xl font-bold text-gray-500 mb-4">
                    1. Generate Key
                </h2>

                <label class="block font-semibold mb-2 text-gray-500">Secret Key</label>

                <input
                    type="text"
                    name="key"
                    value="<?= htmlspecialchars($_SESSION['secret_key']); ?>"
                    readonly
                    class="w-full border p-3 rounded-xl bg-white mb-4 text-black placeholder-gray-400"
                    placeholder="Klik tombol Generate Key">

                <button
                    type="submit"
                    name="generate_key"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700">
                    Generate Key
                </button>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border">
                <h2 class="text-xl font-bold text-gray-500 mb-4">
                    2. Tanda Tangani Dokumen
                </h2>

                <label class="block font-semibold mb-2 text-gray-500">Isi Dokumen</label>

                <textarea
                    name="document"
                    rows="4"
                    class="w-full border p-3 rounded-xl mb-4 text-black placeholder-gray-400"
                    placeholder="Transfer ke Budi: Rp 100.000"><?= htmlspecialchars($document); ?></textarea>

                <button
                    type="submit"
                    name="sign"
                    class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700">
                    Tanda Tangani / Sign
                </button>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border">
                <h2 class="text-xl font-bold text-gray-500 mb-4">
                    3. Hasil Signature
                </h2>

                <label class="block font-semibold mb-2 text-gray-500">Signature Dokumen</label>

                <textarea
                    name="signature"
                    rows="3"
                    class="w-full border p-3 rounded-xl mb-4 text-black placeholder-gray-400"
                    placeholder="Signature akan muncul setelah dokumen ditandatangani"><?= htmlspecialchars($signature); ?></textarea>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border">
                <h2 class="text-xl font-bold text-gray-500 mb-4">
                    4. Simulasi Modifikasi Man-in-the-Middle
                </h2>

                <p class="text-gray-500 mb-4">
                    Tombol ini akan mengubah kalimat
                    <b class="text-gray-500">Transfer ke Budi: Rp 100.000</b>
                    menjadi
                    <b class="text-gray-500">Transfer ke Andi: Rp 100.000</b>.
                </p>

                <button
                    type="submit"
                    name="ubah_andi"
                    class="bg-yellow-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-yellow-600">
                    Ubah Budi Menjadi Andi
                </button>
            </div>

            <div class="bg-gray-50 p-6 rounded-2xl border">
                <h2 class="text-xl font-bold text-gray-500 mb-4">
                    5. Verifikasi Keaslian
                </h2>

                <button
                    type="submit"
                    name="verify"
                    class="bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-purple-700">
                    Verifikasi Dokumen
                </button>
            </div>

        </form>

        <div class="mt-8 bg-gray-900 p-5 rounded-2xl">
            <h2 class="font-bold text-lg mb-3 text-gray-400">Cara Pengujian:</h2>

            <p class="text-gray-400">
                1. Klik <b class="text-gray-400">Generate Key</b>.
                2. Ketik dokumen: <b class="text-gray-400">Transfer ke Budi: Rp 100.000</b>.
                3. Klik <b class="text-gray-400">Tanda Tangani / Sign</b>.
                4. Klik <b class="text-gray-400">Verifikasi Dokumen</b>, maka hasilnya <b class="text-gray-400">VALID</b>.
                5. Klik <b class="text-gray-400">Ubah Budi Menjadi Andi</b>.
                6. Klik <b class="text-gray-400">Verifikasi Dokumen</b> lagi, maka hasilnya menjadi
                <b class="text-gray-400">TIDAK VALID / DIMODIFIKASI</b>.
            </p>
        </div>

    </div>

</body>

</html>