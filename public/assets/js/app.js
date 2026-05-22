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

let categoryLoaded = false;
let searchTimeout;

function loadTransactions(page = 1){
    const search = $('#searchInput').val() || '';
    const kategori = $('#filterKategori').val() || '';

    $.ajax({
        // url: `api/get_transactions.php?page=${page}`,
        url: `api/get_transactions.php?page=${page}&search=${search}&kategori=${kategori}`,
        method: 'GET',
        dataType: 'json',
        success: function(response){
            // const result = JSON.parse(response);
            const result = response;
            let html = '';

            // HISTORY
            if(result.data.length === 0){
                html = `
                    <div class="alert alert-light border rounded-4">
                        Belum ada transaksi.
                    </div>
                `;
            }else{
                result.data.forEach(item => {
                    html += `
                        <div class="card mb-3 shadow-sm border-0 rounded-4">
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
                                        <div class="mt-2 text-secondary">
                                            ${item.catatan}
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge bg-light text-dark">
                                                ${item.sumber_dana || 'Unknown'}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-dark text-neon rounded-5 fs-6">
                                            Rp ${parseInt(item.nominal).toLocaleString('id-ID')}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            $('#historiTransaksi').html(html);
            renderPagination(result.pagination);

            // INSIGHT
            if(result.top_category){
                $('#topCategoryInsight').html(`
                    <div class="fw-bold fs-4">
                        ${result.top_category.kategori}
                    </div>
                    <div class="mb-4">
                        <small class="text-gray">
                            Pengeluaran terbesar saat ini
                        </small>
                    </div>
                    <div class="text-neon text-end fw-bold h3">
                        Rp ${parseInt(result.top_category.total).toLocaleString('id-ID')}
                    </div>
                `);
            }

            // TOTAL
            $('#totalPengeluaran').html(`
                <div class="text-white text-end fw-bold h3">
                Rp ${parseInt(result.total_pengeluaran).toLocaleString('id-ID')}
                </div>`
            );

            // CATEGORY FILTER
            let categoryOptions = `
                <option value="">
                    Semua Kategori
                </option>
            `;
            result.categories.forEach(cat => {
                categoryOptions += `
                    <option value="${cat}">
                        ${cat}
                    </option>
                `;
            });
            // $('#filterKategori').html(categoryOptions);
            if(!categoryLoaded){
                $('#filterKategori').html(categoryOptions);
                categoryLoaded = true;
            }
        }
    });
}

function renderPagination(pagination){
    let html = '';
    // PREV
    if(pagination.current_page > 1){
        html += `
            <button
                class="btn bg-gray rounded-4 me-2"
                onclick="loadTransactions(${pagination.current_page - 1})"
            >
                Prev
            </button>
        `;
    }

    // NUMBER
    for(let i = 1; i <= pagination.total_pages; i++){
        html += `
            <button
                class="btn ${
                    i === pagination.current_page
                    ? 'btn-dark'
                    : 'btn-outline-dark'
                } me-1 rounded-circle pagination-circle"
                onclick="loadTransactions(${i})"
            >
                ${i}
            </button>
        `;
    }

    // NEXT
    if(pagination.current_page < pagination.total_pages){
        html += `
            <button
                class="btn bg-gray rounded-4 ms-2"
                onclick="loadTransactions(${pagination.current_page + 1})"
            >
                Next
            </button>
        `;
    }

    $('#pagination').html(html);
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
                    <hr>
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

$(document).on('keyup', '#searchInput', function(){
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        loadTransactions();
    }, 300);
});

$(document).on('change', '#filterKategori', function(){
    loadTransactions();
});