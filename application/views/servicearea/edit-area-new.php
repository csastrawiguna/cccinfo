<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
            <?php
                $allowedAccess = [1, 9];
            ?>

            <div class="card card-outline card-info">
                <div class="card-header">
                    <span class="h6 text-primary">Edit data Multiple Service Area</span>
                    <div class="card-tools">
                        <a href="<?= base_url('servicearea/index') ?>" class="mr-3 text-info"><i class="fas fa-arrow-circle-left"></i> Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('servicearea/catchPos') ?>" method="POST">
                        <div class="row">
                            <div class="col-sm-7 px-4">
                                <div class="card-header">
                                    <span class="h5">Pilih wilayah berdasarkan Kode Pos - Provinsi - Kota/Kab - Kecamatan</span>
                                </div>
                                <div class="card-body">  
                                    <div class="form-group">
                                        <label for="editServiceAreaNewPostalcode">Kode Pos</label>
                                        <div class="row">
                                            <div class="col-sm-4 mr-0">
                                                <input type="" class="form-control" id="editServiceAreaNewPostalcode" name="editServiceAreaNewPostalcode">
                                            </div>
                                            <div class="col-sm-4 px-0 ml-0">
                                                <button type="button" class=" btn btn-outline-info"><i class="fas fa-search"></i></button>
                                                <small class="text-info">Cari dari kode pos</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="editServiceAreaNewProvince">Provinsi</label>
                                        <select class="custom-select js-example-basic-single" id="editServiceAreaNewProvince" name="editServiceAreaNewProvince">
                                            <option value="">- pilih provinsi -</option>
                                            <?php foreach($allProvinces as $prov) : ?>
                                                <option value="<?= $prov['province'] ?>"><?= $prov['province'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="editServiceAreaNewCity">Kota/Kabupaten</label>
                                        <select class="custom-select js-example-basic-multiple" id="editServiceAreaNewCity" name="editServiceAreaNewCity[]" multiple="multiple">
                                            <option value="">- pilih kota/kabupaten -</option>
                                            <?php foreach($allProvinces as $prov) : ?>
                                                <option value="<?= $prov['province'] ?>"><?= $prov['province'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="editServiceAreaNewDistrict">Kecamatan</label>
                                        <select class="custom-select js-example-basic-multiple" id="editServiceAreaNewDistrict" name="editServiceAreaNewDistrict[]" multiple="multiple">
                                            <option value="">- pilih kecamatan -</option>
                                            <?php foreach($allProvinces as $prov) : ?>
                                                <option value="<?= $prov['province'] ?>"><?= $prov['province'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="editServiceAreaNewSubdistrict">Desa/Kelurahan</label>
                                        <select class="custom-select js-example-basic-multiple" id="editServiceAreaNewSubdistrict" name="editServiceAreaNewSubdistrict[]" multiple="multiple">
                                            <option value="">- pilih desa/kelurahan -</option>
                                            <?php foreach($allProvinces as $prov) : ?>
                                                <option value="<?= $prov['province'] ?>"><?= $prov['province'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="editServiceAreaNewAddress">alamat</label>
                                        <textarea class="form-control" id="editServiceAreaNewAddress" name="editServiceAreaNewAddress"></textarea>
                                    </div>

                                </div>
                            </div>
                            <div class="col-sm-1"></div>
                            <div class="card card-outline-warning col-sm-4">
                                <div class="card-header">
                                    <span class="h5">Masuk area servis mana</span>
                                </div>
                                <div class="card-body">
                                    Here is it!
                                    <div class="form-group row">
                                        <div class="col-sm-10">
                                            <button type="submit" class="btn btn-primary px-3"><i class="fas fa-save"></i> Save</button>
                                            <button type="reset" class="btn btn-outline-warning"><i class="fas fa-undo"></i> Reset</button>
                                            <a href="<?= base_url('servicearea/index') ?>"><button type="button" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Cancel</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>