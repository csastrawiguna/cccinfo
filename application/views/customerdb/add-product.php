<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>

        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-10">
                    <div class="card card-info">
                        <div class="card-header">
                            <span class="h6">Tambah/upload data produk</span>
                        </div>

                        <div class="card-body">
                            <form action="<?= base_url('customerdb/uploadProductExcel') ?>" method="POST" class="col-sm-8" enctype="multipart/form-data">
                                <div class="custom-file mb-4">
                                    <input type="file" class="custom-file-input" id="addProductUploadFile" name="addProductUploadFile">
                                    <label class="custom-file-label" for="addProductUploadFile">Pilih file untuk diunggah</label>
                                    <small id="addProductUploadHelp" class="form-text text-muted"><em>Demi kesehatan server aplikasi CCCInfo, <code>maksimum 4,000 row data</code> per upload</em></small>
                                </div>
                                <button type="submit" class="btn btn-outline-info px-3 mt-3" id="addProductUploadSubmit" name="addProductUploadSubmit"><i class="fas fa-upload"></i> Upload data</button>
                                <a href="<?= base_url('files/format_upload/Format_Upload_Membership_Product.xlsx') ?>" class="btn btn-outline-info px-3 mt-3"><i class="fas fa-cloud-download-alt"></i> Format upload</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    var cont = document.getElementById("addProductUploadFile");
    var labelCont = document.querySelector("form .custom-file .custom-file-label");
    cont.addEventListener("change", function(e) {
        var fileName = this.value;
        labelCont.innerHTML = fileName;
    });
</script>