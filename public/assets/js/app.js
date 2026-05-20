/*function loadTransactions(){

    $.ajax({
        url: "api/get_transactions.php",
        method: "GET",
        dataType: "json",
        success: function(response){
            let html = '';

            // HISTORY
            if(response.transactions.length === 0){
                html = `
                    <div class="alert alert-light border rounded-5">
                        Belum ada transaksi.
                    </div>
                `;
            }else{
                response.transactions.forEach(function(item){
                    html += `

                        <div class="card border-0 rounded-4 mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="fw-bold fs-5">
                                            ${item.kategori}
                                        </div>
                                        <div class="text-muted">
                                            ${item.subkategori} - ${item.merek}
                                        </div>
                                        <small class="text-secondary">
                                            ${item.catatan}
                                        </small>
                                    </div>
                                    <div class="fw-bold fs-5 text-end">
                                        <span class="badge bg-dark text-neon rounded-5">
                                            Rp ${parseInt(item.nominal).toLocaleString('id-ID')}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            $("#transactionList").html(html);
            // INSIGHT
            if(response.top_category){

                $("#topCategoryInsight").html(`
                    <div class="mb-2">
                        <small class="text-muted">
                            Pengeluaran terbesar saat ini: 
                        </small>
                    </div>
                    <div class="fw-bold fs-4 mb-2">
                        ${response.top_category.kategori}
                    </div>
                    <div class="text-dark fw-bold h3">
                        Rp ${parseInt(response.top_category.total).toLocaleString('id-ID')}
                    </div>
                `);
            }
        }
    });
}*/

function loadTransactions(page = 1){

    $.ajax({
        url: `api/get_transactions.php?page=${page}`,
        method: 'GET',

        success: function(response){

            const result = JSON.parse(response);
            let html = '';
            result.data.forEach(item => {

                html += `
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-1">
                                        ${item.merek}
                                    </h5>

                                    <small class="text-muted">
                                        ${item.kategori}
                                        •
                                        ${item.subkategori}

                                    </small>

                                    <div class="mt-2">
                                        ${item.catatan}
                                    </div>
                                </div>

                                <div class="text-end">
                                    <strong>
                                        Rp ${parseInt(item.nominal).toLocaleString('id-ID')}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            $('#historiTransaksi').html(html);
            renderPagination(result.pagination);
        }
    });
}

$(document).ready(function(){

    loadTransactions();
    $("#btnKirim").click(function(){

        let pesan = $("#inputUser").val();

        if(pesan.trim() === ''){

            $("#hasilAI").html(`
                <div class="alert alert-warning">
                    Input transaksi tidak boleh kosong.
                </div>
            `);

            return;
        }

        $("#hasilAI").html(`
            <div class="alert alert-info">
                AI sedang menganalisa transaksi...
            </div>
        `);

        $.ajax({
            url: "api/ai.php",
            method: "POST",
            dataType: "json",
            data: {
                pesan: pesan
            },

            success: function(response){

                console.log(response);

                if(response.error){

                    $("#hasilAI").html(`
                        <div class="alert alert-danger">
                            ${response.error}
                        </div>
                    `);

                    return;
                }

                $("#hasilAI").html(`
                    <div class="alert box-result-ai mt-4 rounded-4 border-0 shadow-sm p-4">

                        <h5 class="mb-3">
                            Transaksi Berhasil Disimpan
                        </h5>

                        <div class="mb-3">
                            <small class="text-muted">Kategori</small>
                            <div class="fw-semibold">
                                ${response.kategori}
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Subkategori</small>
                            <div class="fw-semibold">
                                ${response.subkategori}
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Merek</small>
                            <div class="fw-semibold">
                                ${response.merek}
                            </div>
                        </div>

                        <div class="mb-1">
                            <small class="text-muted">Nominal</small>
                            <div class="fw-bold fs-4 text-dark text-end">
                                Rp ${parseInt(response.nominal).toLocaleString('id-ID')}
                            </div>
                        </div>

                        <div class="mt-3">
                            <span class="badge bg-dark rounded-5">
                                Source:
                                ${response.source || 'ai'}
                            </span>
                        </div>

                    </div>
                `);

                $("#inputUser").val('');
                loadTransactions();
            },

            error: function(xhr){
                console.log(xhr.responseText);
                $("#hasilAI").html(`
                    <div class="alert alert-danger">
                        Terjadi error pada server.
                    </div>
                `);
            }

        });

    });

});