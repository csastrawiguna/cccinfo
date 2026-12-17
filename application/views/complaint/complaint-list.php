<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-fluid pt-2">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
        <?php
            require 'view-function.php';
        ?>

        <div class="card card-outline card-info">
            <div class="card-header">
                <span class="h6">Daftar Keluhan Konsumen : <span class="text-primary"><span id="complaintListTitleStartDate"><?= date("d M Y", strtotime($filterStartPeriod)) ?> - <?= date("d M Y", strtotime($filterEndPeriod)) ?></span> </span> <span id="containerInfoRecordTotal" class="ml-2 badge badge-info py-1"></span></span>
                <div class="card-tools">
                    <div class="btn-group mr-3 text-right">
                        <a type="button" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="text-info"><i class="fas fa-download"></i> Download</span></a>
                        <div class="dropdown-menu dropdown-menu-right p-2" style="min-width: 180px;">
                            <div class="pb-2 pt-1 ml-2 border-bottom"><span id="complaintListExportExcelFilter" style="cursor: pointer;"><i class="fas fa-list"></i> - Data Setelah  Filter</span></div>
                            <div class="pb-2 pt-1 ml-2 border-bottom"><span id="complaintListExportExcelOutstanding" style="cursor: pointer;"><i class="fas fa-archive"></i> - Semua Outstanding</span></div>
                        </div>
                    </div>
                    <a href="#" class="mr-3 text-info" id="buttonShowAllOutstanding"><i class="fas fa-hourglass-half"></i> Outstanding</a>
                    <a href="#" class="mr-3 text-info" id="buttonToggleFilterRow"><i class="fas fa-filter"></i> Filter</a>
                    <a href="#" class="mr-2 text-info" data-toggle="modal" data-target="#modalComplaintSearch"><i class="fas fa-search"></i> Cari</a>
                    <?php if (in_array($this->session->userdata('useraccess'), $allowedAccess)) : ?>
                        <a href="#" class="mr-3 text-info" id="buttonModalClosedStatus" data-toggle="modal" data-target="#modalSolvedExport">
                            <i class="fas fa-check-circle"></i> Solved
                        </a>
                        <a href="<?= base_url('complaint/add') ?>" class="mr-3 text-info" ><i class="fas fa-plus-circle"></i> Tambah</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <div class="row rounded mb-3 px-1 pt-2 bg-light" id="complaintFilterRow" style="display: none;">
                    <div class="col">
                        <form action="" method="POST" id="complaintListFilterForm">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group row">
                                        <label for="complaintListFilterStartPeriod" class="col-sm-4 col-form-label" style="max-width: 80px;">Periode</label>
                                        <div class="col-sm-4">
                                            <input type="date" class="form-control" id="complaintListFilterStartPeriod" name="complaintListFilterStartPeriod" style="min-width: 140px; max-width: 150px;" value="<?= $filterStartPeriod ?>">
                                        </div>
                                        <div>-</div><div class="col-sm-4">
                                            <input type="date" class="form-control" id="complaintListFilterEndPeriod" name="complaintListFilterEndPeriod" style="min-width: 140px; max-width: 150px;" value="<?= $filterEndPeriod ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-start">
                                        <label for="complaintListFilterStatus" class="col-sm-4 col-form-label" style="max-width: 80px;">Status</label>
                                        <div class="col-sm-8">
                                            <div class="pretty p-svg p-curve">
                                                <input type="checkbox" class="form-control" name="complaintListFilterStatus[]" id="complaintListFilterStatusNoSolution" value="no solution" checked />
                                                <div class="state p-danger">
                                                    <svg class="svg svg-icon" viewBox="0 0 20 20">
                                                        <path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
                                                    </svg>
                                                    <label>In Progress No Solution</label>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="pretty p-svg p-curve">
                                                <input type="checkbox" class="form-control" name="complaintListFilterStatus[]" id="complaintListFilterStatusHasSolution" value="has solution" checked />
                                                <div class="state p-warning">
                                                    <svg class="svg svg-icon" viewBox="0 0 20 20">
                                                        <path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
                                                    </svg>
                                                    <label>In Progress Has Solution</label>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="pretty p-svg p-curve">
                                                <input type="checkbox" class="form-control" name="complaintListFilterStatus[]" id="complaintListFilterStatusCaseClosed" value="50" checked />
                                                <div class="state p-success">
                                                    <svg class="svg svg-icon" viewBox="0 0 20 20">
                                                        <path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
                                                    </svg>
                                                    <label>Case Closed</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group row">
                                        <label for="complaintListFilterRegional" class="col-sm-4 col-form-label text-right" style="max-width: 100px;">Regional</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select" id="complaintListFilterRegional" name="complaintListFilterRegional" style="max-width: 280px;" <?= allowChangeRegional($allowedAccessRegional, $useraccess) ?>>
                                                <?php if (in_array($this->session->userdata('useraccess'), $allowedAccessAll)) : ?>
                                                    <option value="<?= $filterRegional ?>" selected><?= filterRegional($filterRegional) ?></option>
                                                    <option value="">- all data -</option>
                                                    <option value="Jakarta">Jakarta</option>
                                                    <option value="Jawa Bali">Jawa Bali</option>
                                                    <option value="Sumatera">Sumatera</option>
                                                    <option value="Kalimantan Sulawesi">Kalimantan Sulawesi</option>
                                                <?php else : ?>
                                                    <option value="<?= $filterRegional ?>"><?= $filterRegional ?></option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="complaintListFilterUnderBranch" class="col-sm-4 col-form-label text-right" style="max-width: 100px;">Branch</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select" id="complaintListFilterUnderBranch" name="complaintListFilterUnderBranch" style="max-width: 280px;">
                                                <option value="">-</option>
                                                <option value="<?= $underBranch ?>" selected><?= $underBranch ?></option>
                                                <?php if ($this->session->userdata('useraccess') == 5) { ?>
                                                    <?php foreach ($params['under_branch_list'] as $row) : ?>
                                                        <option value="<?= $row['under_branch'] ?>"><?= $row['under_branch'] ?></option>
                                                    <?php endforeach; ?>
                                                <?php } else if ($this->session->userdata('useraccess') == 3 || $this->session->userdata('useraccess') == 4) { ?>
                                                    <option value="<?= $underBranch ?>" selected><?= $underBranch ?></option>
                                                <?php } else { ?>
                                                    <option value="">-</option>
                                                <?php } ?>                                                
                                            </select>
                                        </div>
                                    </div>
                                    <?php if ($this->session->userdata('useraccess') == 6) : ?>
                                        <div class="form-group row">
                                            <label for="complaintListFilterPicReport1" class="col-sm-4 col-form-label text-right" style="max-width: 100px;">PIC report</label>
                                            <div class="col-sm-8">
                                                <select type="" class="custom-select" id="complaintListFilterPicReport1" name="complaintListFilterPicReport1" style="max-width: 280px;">
                                                    <option value="Part Center" selected>Part Center</option>
                                                </select>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="form-group row">
                                        <label for="complaintListFilterSass" class="col-sm-4 col-form-label text-right" style="max-width: 100px;">SASS</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select js-example-basic-multiple js-states" id="complaintListFilterSass" name="complaintListFilterSass[]" multiple="multiple" style="max-width: 280px;"></select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group row">
                                        <label for="complaintListFilterDisposition" class="col-sm-3 col-form-label text-right" style="max-width: 100px;">Track Status</label>
                                        <div class="col-sm-9">
                                            <select type="" class="custom-select js-example-basic-multiple js-states" id="complaintListFilterDisposition" name="complaintListFilterDisposition[]" multiple="multiple" style="max-width: 320px;">
                                                <?php foreach($dispositionStatus as $row) : ?>
                                                    <option value="<?= $row['status'] ?>"><?= $row['status'] . ' - ' . $row['description'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="complaintListFilterOrderby" class="col-sm-3 col-form-label text-right" style="max-width: 100px;">Order by</label>
                                        <div class="col-sm-9">
                                            <select type="" class="custom-select" id="complaintListFilterOrderby" name="complaintListFilterOrderby" style="max-width: 180px;">
                                                <option value="<?= $this->input->post('complaintListFilterOrderby') ?>" selected><?= $this->input->post('complaintListFilterOrderby') ?></option>
                                                <option value="is_urgent">Urgensi</option>
                                                <option value="claim_description">Jenis keluhan</option>
                                                <option value="claim_date">Tanggal</option>
                                                <option value="claim_status">Status</option>
                                            </select>
                                            <div class="pretty p-default p-curve">
                                                <input type="radio" name="complaintListFilterOrdertype" value="ASC" <?= orderlistchecking($this->input->post('complaintListFilterOrdertype'), 'ASC') ?>/>
                                                <div class="state p-success-o">
                                                    <label>A-Z</label>
                                                </div>
                                            </div>
                                            <div class="pretty p-default p-curve">
                                                <input type="radio" name="complaintListFilterOrdertype" value="DESC" <?= orderlistchecking($this->input->post('complaintListFilterOrdertype'), 'DESC') ?> />
                                                <div class="state p-success-o">
                                                    <label>Z-A</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-4">
                                        <label for="" class="col-sm-3" style="max-width: 100px;"></label>
                                        <div class="col-sm-9">
                                            <button type="button" class="btn btn-success px-3" id="complaintListExportExcel" name="complaintListExportExcel" style="width: 130px;"><i class="fas fa-file-excel"></i> Export Excel</button>
                                            <button type="button" class="btn btn-info px-3" id="complaintListFilterSubmit" name="complaintListFilterSubmit" style="width: 130px;"><i class="fas fa-filter"></i> Filter data</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row d-flex flex-row-reverse">
                                <div class="p-1">
                                    <a href="#" id="buttonCloseComplaintFilterPanel" class="text-secondary mr-2" style="width: 20px;"><small>Close filter</small> <i class="fas fa-times"></i></a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <table class="table" id="tableComplaintListServerside">
                            <thead class="">
                                <tr>
                                    <th class="align-middle">#</th>
                                    <th class="align-middle">Tgl</th>
                                    <th class="align-middle">TAT<br>(claim/notif)</th>
                                    <th class="align-middle">Kategori / Desc.</th>
                                    <th class="align-middle">Customer</th>
                                    <th class="align-middle">Notif / unit</th>
                                    <th class="align-middle">Keluhan</th>
                                    <th class="align-middle">Action report</th>
                                    <th class="align-middle">PIC report</th>
                                    <th class="align-middle">Status</th>
                                    <th class="align-middle">...</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal search keluhan -->
<div class="modal fade" id="modalComplaintSearch">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('complaint/search') ?>">
                <div class="modal-header">
                    <h4 class="modal-title">Cari Keluhan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="complaintSearchClue" class="form-label">Notif atau nomor telepon</label>
                        <input type="" class="form-control" id="complaintSearchClue" name="complaintSearchClue" placeholder="Masukkan nomor notif atau nomor telepon">
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Export Solved (Status = 50) -->
<div class="modal fade" id="modalSolvedExport" tabindex="-1" role="dialog" aria-labelledby="modalSolvedExportLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="formSolvedExport" action="<?= base_url('complaint/solvedToExcel') ?>" method="POST" target="_blank">
                <!-- CSRF Token CI3 (mun diaktipkeun) -->
                <?php if ($this->security->get_csrf_token_name()) : ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="modalSolvedExportLabel">
                        <i class="fas fa-file-excel text-success mr-1"></i> Export Data Solved (Status 50)
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="solvedStartDate">Tanggal Awal (Updated At)</label>
                        <input type="date" class="form-control" id="solvedStartDate" name="solved_start_date" value="<?= date('Y-m-01') ?>" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="solvedEndDate">Tanggal Akhir (Updated At)</label>
                        <input type="date" class="form-control" id="solvedEndDate" name="solved_end_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm" id="btnDownloadSolvedExcel">
                        <i class="fas fa-download mr-1"></i> Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>