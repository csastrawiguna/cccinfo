<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-fluid pt-2">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
        <?php
            require 'view-function.php';
        ?>

        <div class="card card-outline card-info">
            <div class="card-header">
                <span class="h6">Daftar Keluhan Konsumen : <span class="text-primary"><span id="complaintListTitleStartDate"><?= date("d M Y", strtotime($filterStartPeriod));?></span> - <?= date("d M Y", strtotime($filterEndPeriod));?></span> <span class="ml-2 badge badge-info py-1"><?= $totalComplaintData ?> keluhan</span></span>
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
                        <a href="<?= base_url('complaint/add') ?>" class="mr-3 text-info" ><i class="fas fa-plus-circle"></i> Tambah</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <div class="row rounded mb-3 px-1 pt-2 bg-light" id="complaintFilterRow" style="display: none;">
                    <div class="col">
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group row">
                                        <label for="complaintListFilterStartPeriod" class="col-sm-4 col-form-label" style="max-width: 80px;">Periode</label>
                                        <div class="col-sm-8">
                                            <input type="date" class="form-control" id="complaintListFilterStartPeriod" name="complaintListFilterStartPeriod" style="max-width: 180px;" value="<?= $filterStartPeriod ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="complaintListFilterEndPeriod" class="col-sm-4 col-form-label" style="color: rgba(0,0,0,0); max-width: 80px;">Periode</label>
                                        <div class="col-sm-8">
                                            <input type="date" class="form-control" id="complaintListFilterEndPeriod" name="complaintListFilterEndPeriod" style="max-width: 180px;" value="<?= $filterEndPeriod ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="complaintListFilterStatus" class="col-sm-4 col-form-label" style="max-width: 80px;">Status</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select" id="complaintListFilterStatus" name="complaintListFilterStatus" style="max-width: 180px;">
                                                <option value="<?= $filterStatus ?>"><?= filterRegional($filterStatus) ?></option>
                                                <option value="">- all data -</option>
                                                <option value="case closed">Case closed</option>
                                                <option value="In progress & new">In progress & new</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-group row">
                                        <label for="complaintListFilterRegional" class="col-sm-4 col-form-label" style="max-width: 100px;">Regional</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select" id="complaintListFilterRegional" name="complaintListFilterRegional" style="max-width: 180px;">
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
                                        <label for="complaintListFilterUnderBranch" class="col-sm-4 col-form-label" style="max-width: 100px;">Cabang</label>
                                        <div class="col-sm-8">
                                            <select type="" class="custom-select" id="complaintListFilterUnderBranch" name="complaintListFilterUnderBranch" style="max-width: 180px;">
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
                                            <label for="complaintListFilterPicReport1" class="col-sm-4 col-form-label" style="max-width: 100px;">PIC report</label>
                                            <div class="col-sm-8">
                                                <select type="" class="custom-select" id="complaintListFilterPicReport1" name="complaintListFilterPicReport1" style="max-width: 180px;">
                                                    <option value="Part Center" selected>Part Center</option>
                                                </select>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-group row">
                                        <label for="complaintListFilterOrderby" class="col-sm-4 col-form-label" style="max-width: 100px;">Order by</label>
                                        <div class="col-sm-5">
                                            <select type="" class="custom-select" id="complaintListFilterOrderby" name="complaintListFilterOrderby" style="max-width: 180px;">
                                                <option value="<?= $this->input->post('complaintListFilterOrderby') ?>" selected><?= $this->input->post('complaintListFilterOrderby') ?></option>
                                                <option value="is_urgent">Urgensi</option>
                                                <option value="claim_description">Jenis keluhan</option>
                                                <option value="claim_date">Tanggal</option>
                                                <option value="claim_status">Status</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-auto">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="complaintListFilterOrdertype" id="complaintListFilterOrdertypeAsc" value="ASC" <?= orderlistchecking($this->input->post('complaintListFilterOrdertype'), 'ASC') ?>>
                                                <label class="form-check-label" for="complaintListFilterOrdertypeAsc">A-Z</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="complaintListFilterOrdertype" id="complaintListFilterOrdertypeDesc" value="DESC" <?= orderlistchecking($this->input->post('complaintListFilterOrdertype'), 'DESC') ?>>
                                                <label class="form-check-label" for="complaintListFilterOrdertypeDesc">Z-A</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="row">
                                        <div class="col">
                                            <button type="submit" class="btn btn-info px-3" id="complaintListFilterSubmit" name="complaintListFilterSubmit" style="width: 130px;"><i class="fas fa-filter"></i> Filter data</button>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col">
                                            <button type="button" class="btn btn-success px-3" id="complaintListExportExcel" name="complaintListExportExcel" style="width: 130px;"><i class="fas fa-file-excel"></i> Export Excel</button>
                                        </div>
                                    </div>
                                    <?php if (in_array($this->session->userdata('useraccess'), $allowedAccess)) : ?>
                                    <?php endif; ?>
                                </div>

                                <div class="col-sm-4">

                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table" id="tableComplaintList">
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
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach ($complaintData as $row) : ?>
                                    <tr class="<?= isurgentToStyle($row['is_urgent'], $row['claim_status'], $row['claim_description']) ?>">
                                        <td>
                                            <small><?= $i++ ?></small>
                                        </td>
                                        <td>
                                            <small><?= date("d-M", strtotime($row['claim_date'])) ?></small>
                                            <br>
                                            <small class="text-muted">[<?= $row['claim_source'] ?>]</small>
                                        </td>
                                        <td>
                                            <?= stringTat($row['claim_tatclosed'], $row['claim_tat']);  ?> / 
                                            <?= stringTat($row['notif_tatclosed'], $row['notif_tat']);  ?>
                                        </td>
                                        <td>
                                            <!-- <?= $row['claim_category'] ?>
                                            <br>/ -->
                                            <!-- <?= stringLimiter12($row['claim_description']) ?> -->
                                            <?= $row['claim_description'] ?>
                                            <br>
                                            <small class="text-muted"><?= $row['part1_code'] ?></small><br>
                                            <small class="text-muted"><?= $row['part2_code'] ?></small><br>
                                            <small class="text-muted"><?= $row['part3_code'] ?></small>
                                        </td>
                                        <td>
                                            <?= $row['customer_name'] ?>
                                            <br>
                                            <small class="text-muted"><?= substr($row['customer_phone'], 0, 13) ?> ...</small>
                                        </td>
                                        <td>
                                            <?= $row['notification'] ?>
                                            <br>
                                            <small><?= $row['model'] ?></small>
                                            <br>
                                            <small><?= $row['product_category'] ?></small>
                                            <?php if(strtolower($row['claim_status']) != '50') :  ?>
                                                <span class="requestInfoSign" data-by="<?= $row['responsed_by'] . ' - ' . date("d-M", strtotime($row['responsed_at'])) ?>" data-message="<?= $row['response_request'] ?>" data-notif="<?= $row['notification'] ?>">
                                                    <?= responseRequest($row['response_request']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= substr($row['claim_detail'], 0, 80) ?> ...</td>
                                        <td><?= progressToArray($row['progress']) ?> </td>
                                        <td>
                                            <?= cekNullPicReport($row['pic_report_1'], $row['pic_report_2']) ?>
                                            <p><?= isresponsedBranch($row['isresponsed_branch']) ?> <?= isresponsedSass($row['isresponsed_sass']) ?> <?= isresponsedSasshq($row['isresponsed_sasshq']) ?> <?= isresponsedPart($row['isresponsed_part']) ?></p>
                                        </td>
                                        <td class="text-center"><?= statusToBadge($row['claim_status']) ?><br><span class="badge badge-info font-weight-normal" title="<?= $row['status_desc'] ?>"><?= $row['claim_status'] ?></span></td>
                                        <td>
                                            <div>
                                                <a href="<?= base_url() . 'complaint/view/' . $row['id']; ?>" class="buttonComplaintEdit" target="_blank" title="View detail atau update progress">
                                                    <i class="fas fa-search"></i>
                                                </a>
                                            </div>
                                            <div class="btn-group">
                                                <i class="fas fa-bars" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor: pointer;"></i>
                                                <div class="dropdown-menu dropdown-menu-right p-2" style="min-width: 420px;">
                                                    <table class="table table-sm table-borderless table-hover">
                                                        <tbody>
                                                            <tr>
                                                                <td>Reservasi part</td>
                                                                <td class="">: <?= $row['part_reservation']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Under cabang</td>
                                                                <td class="">: <?= $row['under_branch']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Regional area</td>
                                                                <td class="">: <?= $row['regional_area']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Agent penerima keluhan</td>
                                                                <td class="">: <?= $row['agent']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" class="border-bottom"></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Disimpan oleh</td>
                                                                <td class="">: <?= $row['saved_by']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Disimpan pada</td>
                                                                <td class="">: <?= toStringDatetime($row['saved_at']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Update oleh</td>
                                                                <td>: <?= $row['updated_by']; ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Update pada</td>
                                                                <td>: <?= toStringDatetime($row['updated_at']); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-sm table-borderless">
                                                        <tbody>
                                                            <tr class="border-top">
                                                                <td class="py-2">
                                                                    <p>
                                                                        <a href="<?= base_url() . 'complaint/view/' . $row['id']; ?>" class="text-primary buttonComplaintEdit" target="_blank" title="View detail">
                                                                            <i class="fas fa-search"></i> View detail / <i class="fas fa-plus-circle"></i> Update progress
                                                                        </a>
                                                                    </p>
                                                                    <?php if (in_array($this->session->userdata('useraccess'), $allowedAccess = [1, 9])) : ?>
                                                                        <p>
                                                                            <a href="<?= base_url() . 'complaint/edit/' . $row['id']; ?>" class="text-primary buttonComplaintEdit" target="_blank" title="Edit data">
                                                                                <i class="far fa-edit"></i> Edit data
                                                                            </a>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                            <?php if (in_array($this->session->userdata('useraccess'), $allowedAccess = [1, 9])) : ?>
                                                                <tr class="border-top">
                                                                    <td class="py-2">
                                                                        <p>
                                                                            <a href="<?= base_url() . 'complaint/delete/' . $row['id']; ?>" class="text-danger buttonComplaintDelete" title="Delete data">
                                                                                <i class="fas fa-trash"></i> Delete data
                                                                            </a>
                                                                        </p>
                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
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