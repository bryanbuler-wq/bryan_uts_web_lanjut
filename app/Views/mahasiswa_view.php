<!DOCTYPE html>
<html>
<head>

    <title>CRUD AJAX Mahasiswa</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<h2>Data Mahasiswa</h2>

<input type="text" id="nama" placeholder="Nama">

<input type="text" id="nim" placeholder="NIM">

<button id="btnSimpan">Simpan</button>

<br><br>

<table border="1" cellpadding="10">

    <thead>

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
        </tr>

    </thead>

    <tbody id="tbody">

    </tbody>

</table>

<script>

$(document).ready(function(){

    loadData();

    function loadData(){

        $.ajax({

            url: "/mahasiswa/getData",

            method: "GET",

            dataType: "json",

            success: function(response){

                let html = '';

                response.forEach(function(row){

                    html += "<tr>";
                    html += "<td>" + row.id + "</td>";
                    html += "<td>" + row.nama + "</td>";
                    html += "<td>" + row.nim + "</td>";
                    html += "</tr>";

                });

                $("#tbody").html(html);

            }

        });

    }

    $("#btnSimpan").click(function(){

        let nama = $("#nama").val();

        let nim = $("#nim").val();

        $.ajax({

            url: "/mahasiswa/simpan",

            method: "POST",

            data: {
                nama: nama,
                nim: nim
            },

            success: function(response){

                alert("Data berhasil disimpan");

                $("#nama").val('');
                $("#nim").val('');

                loadData();

            }

        });

    });

});

</script>

</body>
</html>