<?php
// koneksi database
$conn = new mysqli("localhost", "root", "", "db_uploadpdf");

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// cek tombol submit
if (isset($_POST['submit'])) {
    $file = $_FILES['filepdf'];
    $filename = $file['name'];
    $filetmp = $file['tmp_name'];
    $filesize = $file['size'];
    $fileerror = $file['error'];

    if ($fileerror === 0) {
        // batas ukuran 10 MB
        if ($filesize <= 10 * 1024 * 1024) {
            // pastikan tipe file pdf
            $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if ($filetype === 'pdf') {
                // ubah nama file
                $epochtime = time();
                $newfilename = "afriza_{$epochtime}_" . basename($filename);
                $destination = "uploads/" . $newfilename;

                // pindahkan file
                if (move_uploaded_file($filetmp, $destination)) {
                    // simpan path ke database
                    $sql = "INSERT INTO files (path, name) VALUES ('$destination', '$filename')";
                    if ($conn->query($sql) === TRUE) {
                        echo "✅ File berhasil diupload!<br>";
                        echo "Disimpan di: $destination";
                    } else {
                        echo "❌ Gagal menyimpan ke database: " . $conn->error;
                    }
                } else {
                    echo "❌ Gagal memindahkan file ke folder uploads.";
                }
            } else {
                echo "❌ File bukan PDF.";
            }
        } else {
            echo "❌ Ukuran file lebih dari 10 MB.";
        }
    } else {
        echo "❌ Terjadi kesalahan saat upload.";
    }
}
?>