<?php

$conn = mysqli_connect("localhost", "root", "", "simbs");


// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;


    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}


// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;
  

    $isbn = $data['isbn'];
    $judul = $data['judul'];
    $jmlhal = $data['jmlhal'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit= $data['tahun_terbit'];
    $id_kategori = $data['id_kategori'];
    $gambar = $data['gambar'];

    // upload gambar
    $gambar = upload_gambar($isbn, $judul);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO buku 
        (isbn, judul, jmlhal, penulis, penerbit, tahun_terbit, gambar, id_kategori)
        VALUES 
        ('$isbn', '$judul', '$jmlhal', '$penulis', '$penerbit', '$tahun_terbit', '$gambar', '$id_kategori')";

        mysqli_query($conn, $query);
        

            return mysqli_affected_rows($conn);    
    }

// fungsi untuk upload gambar
function upload_gambar($isbn, $judul)
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        return false;
    }

    $extValid = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $extValid)) {
        echo "<script>alert('File bukan gambar');</script>";
        return false;
    }

    if ($ukuranFile > 5000000) {
        echo "<script>alert('Ukuran terlalu besar');</script>";
        return false;
    }

    
    $namaBaru = uniqid() . '.' . $ext;

    if (!move_uploaded_file($tmpName, 'img/' . $namaBaru)) {
        echo "<script>alert('Gagal upload file');</script>";
        return false;
    }

    return $namaBaru;
}




// fungsi untuk menghapus data dari database
function hapus_data($id){
    global $conn;

    $query = "DELETE FROM buku WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}






// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;


    $id = $data ["id"];
    $isbn = $data["isbn"];              // ISBN baru    
    $judul = $data["judul"];
    $jmlhal = $data["jmlhal"];
    $penulis = $data["penulis"];
    $penerbit = $data["penerbit"];
    $tahun_terbit = $data["tahun_terbit"];
    $id_kategori = $data["id_kategori"];
    $gambarLama = $data["gambarLama"];

    // cek upload gambar baru atau tidak
    if ($_FILES["gambar"]["error"] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload_gambar($isbn, $judul);
    }

    $query = "UPDATE buku SET
                isbn = '$isbn',
                judul = '$judul',
                jmlhal = '$jmlhal',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun_terbit',
                gambar = '$gambar',
                id_kategori = '$id_kategori'
              WHERE id = '$id'";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}



// fungsi untuk mencari data
function search_data($keyword){
    $query = "
        SELECT buku.*, kategori.nama_kategori
        FROM buku
        LEFT JOIN kategori 
        ON buku.id_kategori = kategori.id_kategori
        WHERE
            judul LIKE '%$keyword%' OR
            isbn LIKE '%$keyword%' OR
            jmlhal LIKE '%$keyword%' OR
            penulis LIKE '%$keyword%' OR
            penerbit LIKE '%$keyword%' OR
            kategori.nama_kategori LIKE '%$keyword%' OR
            tahun_terbit LIKE '%$keyword%'
    ";
    return query($query);
}
// fungsi untuk register
function register($data){
    global $conn;


    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);
    

    // query untuk ngecek username yang diinputkan oleh user di database
    $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result = mysqli_fetch_assoc($query);


    if($result != NULL){
        return "username atau email sudah terdaftar, gunakan yang lain!";
    }


    if(strlen($password) < 8){
        return "password harus mengandung minimal 8 karakter!";
    }


    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");


    return true;
}

// fungsi untuk login
function login($data){
    global $conn;

    $username = $data['username'];
    $password = $data['password'];


    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    if(mysqli_num_rows($result) === 1){//ketika uname ada dalam database maka data akan langsung beralih ke halaman lain
        $row = mysqli_fetch_assoc($result);


        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
           
            return "salah password";
        }


    }else{
        return "username salah";
    }
}


?>