<!DOCTYPE html>
<html lang="id">
<head>

    <title>Form Pendaftaran</title>
</head>
<body>
    <h1>Form Pendaftaran</h1>
    <form action="tugas_proses.php" method="POST">
        <table>
            <tr>
                <td>
                    <fieldset>
                        <legend><b>Data Pribadi</b></legend>
                        <table>
                            <tr>
                                <td>Nama Lengkap</td>
                                <td>:</td>
                                <td><input type="text" name="nama" placeholder="input nama"></td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td><input type="email" name="email"></td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon</td>
                                <td>:</td>
                                <td><input type="tel" name="telepon"></td>
                            </tr>
                            <tr>
                                <td>Alamat Lengkap</td>
                                <td>:</td>
                                <td>
                                    <textarea name="alamat"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Lahir</td>
                                <td>:</td>
                                <td><input type="date" name="tanggal_lahir"></td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin</td>
                                <td>:</td>
                                <td>
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki">Laki-laki
                                    <input type="radio" name="jenis_kelamin" value="Perempuan">Perempuan
                                </td>
                            </tr>
                            <tr>
                                <td>Agama</td>
                                <td>:</td>
                                <td>
                                    <select name="agama">
                                        <option>Pilih Agama</option>
                                        <option>Islam</option>
                                        <option>Kristen</option>
                                        <option>Katolik</option>
                                        <option>Hindu</option>
                                        <option>Buddha</option>
                                        <option>Konghucu</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Pendidikan Terakhir</td>
                                <td>:</td>
                                <td>
                                    <input type="radio" name="pendidikan" value="SMA"> SMA
                                    <input type="radio" name="pendidikan" value="D3"> D3
                                    <input type="radio" name="pendidikan" value="S1"> S1
                                </td>
                            </tr>
                            <tr>
                                <td>Gambar</td>
                                <td>:</td>
                                <td>
                                    <select name="gambar">
                                        <option>Pilih Gambar</option>
                                        <option value="gambar1.png">Gambar 1</option>
                                        <option value="gambar2.png">Gambar 2</option>   
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </td>
                <td>
                    <fieldset>
                        <legend><b>Data Orang Tua</b></legend>

                        <table>
                            <tr>
                                <td>Nama Ayah</td>
                                <td>:</td>
                                <td><input type="text" name="nama_ayah"></td>
                            </tr>
                            <tr>
                                <td>Pekerjaan Ayah</td>
                                <td>:</td>
                                <td><input type="text" name="pekerjaan_ayah"></td>
                            </tr>
                            <tr>
                                <td>Alamat Ayah</td>
                                <td>:</td>
                                <td>
                                    <textarea name="alamat_ayah"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon Ayah</td>
                                <td>:</td>
                                <td><input type="tel" name="telepon_ayah"></td>
                            </tr>
                            <tr>
                                <td>Nama Ibu</td>
                                <td>:</td>
                                <td><input type="text" name="nama_ibu"></td>
                            </tr>
                            <tr>
                                <td>Pekerjaan Ibu</td>
                                <td>:</td>
                                <td><input type="text" name="pekerjaan_ibu"></td>
                            </tr>
                            <tr>
                                <td>Alamat Ibu</td>
                                <td>:</td>
                                <td>
                                    <textarea name="alamat_ibu"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor Ibu</td>
                                <td>:</td>
                                <td><input type="tel" name="telepon_ibu"></td>
                            </tr>
                            <tr>
                                <td colspan="3" align="center">
                                    <input type="submit" value="Simpan">
                                    <input type="reset" value="Reset">
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>