/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 *
 */

// PERBAIKAN: Typo, seharusnya "use strict"
"use strict";

// SOLUSI: Buat variabel global untuk menyimpan data
var dataAkun3 = null;
var dataStatus = null;


function hapus(id) {
    $('#del-' + id).submit();
}


// menu dinamis
var path = location.pathname.split('/');
var url = location.origin + '/' + path[1];
if (path[1]) {
    $('ul.sidebar-menu li a').each(function () {
        var href = $(this).attr('href');
        if (href && href !== '#' && href.indexOf(url) !== -1) {
            $(this).parent().addClass('active').parent().parent('li').addClass('active');
        }
    });
}

//pagination
$(document).ready(function () {
    $('#myTable').DataTable();
});

function Barisbaru() {
    var Nomor = $("#tableloop tbody tr").length + 1;
    var Baris = '<tr>';
    Baris += '<td class="text-center">' + Nomor + '</td>';
    Baris += '<td>';
    Baris += '<select class="form-control" name="kode_akun3[]" id="kode_akun3' + Nomor + '" required> </select>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<input type="number" name="debit[]" class="form-control debit" placeholder="Debit..." required>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<input type="number" name="kredit[]" class="form-control kredit" placeholder="Kredit..." required>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<select class="form-control" name="id_status[]" id="id_status' + Nomor + '" required> </select>';
    Baris += '</td>';
    Baris += '<td class="text-center">';
    Baris += '<button type="button" class="btn btn-sm btn-warning HapusBaris" title="Hapus Baris"><i class="fas fa-times"></i></button>';
    Baris += '</td>';
    Baris += '</tr>';

    $("#tableloop tbody").append(Baris);
    $("#tableloop tbody tr").each(function () {
        $(this).find('td:nth-child(2) input').focus();
    });

    // Panggil fungsi yang sudah dioptimalkan
    FormSelectAkun(Nomor);
    FormSelectStatus(Nomor);
}

$(document).ready(function () {

    // SOLUSI: Ambil data SATU KALI saat halaman siap
    $.getJSON('/transaksi/akun3', function (data) {
        dataAkun3 = data; // Simpan data ke variabel global
        console.log('Data Akun3 berhasil dimuat.');
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Error fetching initial data for Akun3: " + textStatus, errorThrown);
    });

    $.getJSON('/transaksi/status', function (data) {
        dataStatus = data; // Simpan data ke variabel global
        console.log('Data Status berhasil dimuat.');
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Error fetching initial data for Status: " + textStatus, errorThrown);
    });


    // Pasang click handler
    $('#Barisbaru').click(function (e) {
        e.preventDefault();
        Barisbaru();
    });

    $("#tableloop tbody").find('input[type=text]').filter(':visible:first').focus();
});

$(document).on('click', '.HapusBaris', function (e) {
    e.preventDefault();
    var Nomor = 1;
    $(this).parent().parent().remove();
    $('#tableloop tbody tr').each(function () {
        $(this).find('td:nth-child(1)').html(Nomor);
        Nomor++;
    });
});

function FormSelectAkun(Nomor) {
    var output = [];
    output.push('<option value="">Pilih Data</option>');

    // SOLUSI: Gunakan data dari variabel global (jika sudah ada)
    if (dataAkun3) {
        $.each(dataAkun3, function (key, value) {
            output.push('<option value="' + value.kode_akun3 + '">' + value.kode_akun3 + ' | ' + value.nama_akun3 + '</option>');
        });
        $('#kode_akun3' + Nomor).html(output.join(''));
    } else {
        // Fallback: Jika data belum siap (misal, user klik terlalu cepat)
        // kita panggil lagi, tapi ini jarang terjadi jika pre-load berhasil
        $.getJSON('/transaksi/akun3', function (data) {
            dataAkun3 = data; // Simpan juga
            $.each(data, function (key, value) {
                output.push('<option value="' + value.kode_akun3 + '">' + value.kode_akun3 + ' | ' + value.nama_akun3 + '</option>');
            });
            $('#kode_akun3' + Nomor).html(output.join(''));
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
            console.error("Error fetching data for FormSelectAkun: " + textStatus, errorThrown);
        });
    }
}

function FormSelectStatus(Nomor) {
    var output = [];
    output.push('<option value="">Pilih Data</option>');

    // SOLUSI: Gunakan data dari variabel global (jika sudah ada)
    if (dataStatus) {
         $.each(dataStatus, function (key, value) {
            output.push('<option value="' + value.id_status + '">' + value.status + '</option>');
        });
        $('#id_status' + Nomor).html(output.join(''));
    } else {
         // Fallback
        $.getJSON('/transaksi/status', function (data) {
            dataStatus = data; // Simpan juga
            $.each(data, function (key, value) {
                output.push('<option value="' + value.id_status + '">' + value.status + '</option>');
            });
            $('#id_status' + Nomor).html(output.join(''));
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
            console.error("Error fetching data for FormSelectStatus: " + textStatus, errorThrown);
        });
    }
}

