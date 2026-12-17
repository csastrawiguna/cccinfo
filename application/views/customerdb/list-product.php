<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>

        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <span class="h6 text-primary">Daftar Produk</span>
                            <div class="card-tools">
                                <a href="#" data-toggle="modal" data-target="" class="mr-3"><i class="fas fa-plus"></i> Tambah Data Tunggal</a>
                                <a href="#" data-toggle="modal" data-target="#modalUploadProductExcel" class="mr-3"><i class="fas fa-upload"></i> Upload Excel</a>
                                <a href="#" data-toggle="modal" data-target="" class="mr-3"><i class="fas fa-file-excel"></i> Format Upload</a>
                            </div>
                        </div>
                        <div class="card-body" style="min-height: 73vh;">
                            <div class="row">
                                <div class="card mx-1">
                                    <div class="card-header bg-warning">
                                        berdasarkan jenis produk
                                    </div>
                                    <div class="card-body">
                                        
                                    </div>
                                </div>
                                <div class="card mx-1">
                                    <div class="card-header bg-warning">
                                        berdasarkan jenis produk
                                    </div>
                                    <div class="card-body">
                                        
                                    </div>
                                </div>
                            </div>                             
                        </div>
                    </div>
                </div>
            </div>
        </div>                              
    </section>
</div>

<div class="modal fade" id="modalUploadProductExcel" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modalUploadProductExcelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="POST">
                <div class="modal-header">
                    <h6 class="modal-title text-info h6" id="modalUploadProductExcelTitle"></h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">                    
                </div>
                <div class="modal-footer justify-content-between">
                    <!-- <button type="submit" class="btn btn-primary" id="addSingleScheduleAcinstallSubmit" name="addSingleScheduleAcinstallSubmit">Save</button> -->
                </div>
            </form>
        </div>
    </div>
</div>
