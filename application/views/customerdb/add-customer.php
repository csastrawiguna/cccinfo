<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
        <?php
            function qtyToString($num) {
                $out = '';
                if ($num < 100) {
                    $out = '<a href="' . base_url('customerdb/addproduct') . '"><i class="fas fa-upload"></i> Upload data product</a>';
                } else {
                    $out = '';
                }
                return $out;
            }
        ?>
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-10">
                    <div class="card card-info card-tabs">
                        <div class="card-header p-0 pt-1">
                            <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                                <!-- Summary by Category Tab -->
                                <li class="nav-item">
                                    <a class="nav-link active" id="custom-tabs-one-addCustomerUpload-tab" data-toggle="pill" href="#custom-tabs-one-addCustomerUpload" role="tab" aria-controls="custom-tabs-one-addCustomerUpload" aria-selected="false"><i class="fas fa-file-excel"></i> Upload data Excel</a>
                                </li>

                                <!-- Summary Result Tab -->
                                <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-one-addCustomerSingle-tab" data-toggle="pill" href="#custom-tabs-one-addCustomerSingle" role="tab" aria-controls="custom-tabs-one-addCustomerSingle" aria-selected="true"><i class="fas fa-plus-circle"></i> Tambah data (single)</a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content pt-4 px-3" id="custom-tabs-one-tabContent">
                                <!-- Summary by Category Content -->
                                <div class="tab-pane fade show active" id="custom-tabs-one-addCustomerUpload" role="tabpanel" aria-labelledby="custom-tabs-one-addCustomerUpload-tab">
                                    <div class="row mb-2">
                                        <form action="<?= base_url('customerdb/uploadCustomerExcel') ?>" method="POST" class="col-sm-8" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <select type="" class="form-control custom-select" id="addCustomerUploadSource" name="addCustomerUploadSource">
                                                    <option value="">- pilih source data -</option>
                                                    <option value="CSMS">CSMS</option>
                                                    <option value="WABOT">WABOT</option>
                                                </select>
                                            </div>
                                            <div class="custom-file mb-4">
                                                <input type="file" class="custom-file-input" id="addCustomerUploadFile" name="addCustomerUploadFile">
                                                <label class="custom-file-label" for="addCustomerUploadFile">Pilih file untuk diunggah</label>
                                                <small id="addCustomerUploadHelp" class="form-text text-muted"><em>Demi kesehatan server aplikasi CCCInfo, <code>maksimum 4,000 row data</code> per upload</em></small>
                                            </div>
                                            <button type="submit" class="btn btn-outline-info px-3 mt-3" id="addCustomerUploadSubmit" name="addCustomerUploadSubmit"><i class="fas fa-upload"></i> Upload data</button>
                                            <a href="<?= base_url('files/format_upload/Format_Upload_Membership_Customer.xlsx') ?>" class="btn btn-outline-info px-3 mt-3"><i class="fas fa-cloud-download-alt"></i> Format upload</a>
                                        </form>
                                    </div>
                                </div>

                                <!-- Summary Result Content -->
                                <div class="tab-pane fade" id="custom-tabs-one-addCustomerSingle" role="tabpanel" aria-labelledby="custom-tabs-one-addCustomerSingle-tab">
                                    <div class="row mb-2">
                                        <p class="lead text-center"> On Progress...</p>
                                        <!-- <form class="col-sm-10">
                                            <div class="form-group row">
                                                <label for="addCustomerSingleName" class="col-sm-2 col-form-label">Nama</label>
                                                <div class="col-sm-10">
                                                    <input type="email" class="form-control" id="addCustomerSingleName" name="addCustomerSingleName">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <button type="button" class="btn btn-outline-info px-3"><i class="fas fa-save"></i> Save</button>
                                                </div>
                                            </div>
                                        </form> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-10">
                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <span class="h6">History 3 bulan terakhir</span>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Bulan</th>
                                        <th class="text-right">Customer Qty</th>
                                        <th class="text-right">Product Qty</th>
                                        <th class="text-left"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach($monthlyTransition as $row) : ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= date("F Y", strtotime($row['month'])) ?></td>
                                            <td class="text-right"><?= number_format($row['customer']) ?></td>
                                            <td class="text-right"><?= number_format($row['product']) ?></td>
                                            <td class="text-left"><?= qtyToString($row['product']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    var cont = document.getElementById("addCustomerUploadFile");
    var labelCont = document.querySelector("#custom-tabs-one-addCustomerUpload form .custom-file .custom-file-label");
    cont.addEventListener("change", function(e) {
        var fileName = this.value;
        labelCont.innerHTML = fileName;
    });
</script>