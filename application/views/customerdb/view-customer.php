<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
        <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>        
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col">
                    <div class="card collapsed-card">
                        <div class="card-header bg-info">
                            <a href="<?= base_url('customerdb/addcustomer') ?>">
                                <span class="h6 text-bold"><i class="fas fa-plus-circle"></i> Tambah konsumen</span>
                            </a>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><span class="h6"><i class="fas fa-search"></i> Cari konsumen</span> 
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- <form method="POST" action="<?= base_url('customerdb/testsearch') ?>"> -->
                            <form method="POST" action="">
                                <div class="form-group row">
                                    <label for="customerdbCustomerFormStartPeriod" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Periode</label>
                                    <div class="col-sm-2" style="max-width: 160px; min-width: 150px;">
                                        <input type="date" class="form-control" id="customerdbCustomerFormStartPeriod" name="customerdbCustomerFormStartPeriod">
                                    </div>
                                    <div class="col-sm " style="max-width: 10px;">-</div>
                                    <div class="col-sm-2" style="max-width: 160px; min-width: 150px;">
                                        <input type="date" class="form-control" id="customerdbCustomerFormEndPeriod" name="customerdbCustomerFormEndPeriod">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Kategori</label>
                                    <div class="col-sm-3">
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryAirconditioner" id="customerdbCustomerFormCategoryAirconditioner" value="Air Conditioner" />
                                                <div class="state p-info">
                                                    <label>Air Conditioner</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryAircooler" id="customerdbCustomerFormCategoryAircooler" value="Air Cooler" />
                                                <div class="state p-info">
                                                    <label>Air Cooler</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryAirpurifier" id="customerdbCustomerFormCategoryAirpurifier" value="Air Purifier" />
                                                <div class="state p-info">
                                                    <label>Air Purifier</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryAudio" id="customerdbCustomerFormCategoryAudio" value="Audio" />
                                                <div class="state p-info">
                                                    <label>Audio</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryBicycle" id="customerdbCustomerFormCategoryBicycle" value="Bike" />
                                                <div class="state p-info">
                                                    <label>Bicycle</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryHairdryer" id="customerdbCustomerFormCategoryHairdryer" value="Hair Dryer/Straightener" />
                                                <div class="state p-info">
                                                    <label>Hair Dryer/Straightener</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryHealsiocookware" id="customerdbCustomerFormCategoryHealsiocookware" value="Healsio Cookware" />
                                                <div class="state p-info">
                                                    <label>Healsio Cookware</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryHealsiowateroven" id="customerdbCustomerFormCategoryHealsiowateroven" value="Healsio Water Oven" />
                                                <div class="state p-info">
                                                    <label>Healsio Water Oven</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryLaptop" id="customerdbCustomerFormCategoryLaptop" value="Laptop" />
                                                <div class="state p-info">
                                                    <label>Laptop</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryLcdtv" id="customerdbCustomerFormCategoryLcdtv" value="LCD/LED TV" />
                                                <div class="state p-info">
                                                    <label>LCD/LED TV</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryMicrowaveoven" id="customerdbCustomerFormCategoryMicrowaveoven" value="Microwave Oven" />
                                                <div class="state p-info">
                                                    <label>Microwave Oven</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategorySmartphone" id="customerdbCustomerFormCategorySmartphone" value="Mobile Phone" />
                                                <div class="state p-info">
                                                    <label>Mobile Phone</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryRefrigerator" id="customerdbCustomerFormCategoryRefrigerator" value="Refrigerator" />
                                                <div class="state p-info">
                                                    <label>Refrigerator</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategorySha" id="customerdbCustomerFormCategorySha" value="SHA" />
                                                <div class="state p-info">
                                                    <label>Small Home Appliances</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryWashingmachine" id="customerdbCustomerFormCategoryWashingmachine" value="Washing Machine" />
                                                <div class="state p-info">
                                                    <label>Washing Machine</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryWaterdispenser" id="customerdbCustomerFormCategoryWaterdispenser" value="Water Dispenser" />
                                                <div class="state p-info">
                                                    <label>Water Dispenser</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryWaterpump" id="customerdbCustomerFormCategoryWaterpump" value="Water Pump" />
                                                <div class="state p-info">
                                                    <label>Water Pump</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" name="customerdbCustomerFormCategoryOthers" id="customerdbCustomerFormCategoryOthers" value="" />
                                                <div class="state p-info">
                                                    <label>Others</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-1">
                                        <div class="custom-control custom-checkbox my-2 mr-sm-2 p-0">
                                            <div class="pretty p-switch p-fill">
                                                <input type="checkbox" id="customerdbCustomerFormCategoryAll" />
                                                <div class="state p-info">
                                                    <label>ALL</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="customerdbCustomerFormProvince" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Provinsi/Kota</label>
                                    <div class="col-sm-2 mr-2" style="max-width: 270px; min-width: 260px;">
                                        <select type="" class="custom-select form-control" id="customerdbCustomerFormProvince" name="customerdbCustomerFormProvince">
                                            <option value="">- pilih provinsi -</option>
                                            <?php foreach ($allProvinces as $row) : ?>
                                                <option value="<?= $row['province'] ?>"><?= $row['province'] ?></option>
                                            <?php endforeach; ?>                                            
                                        </select>
                                    </div>
                                    <div class="col-sm-2" style="max-width: 250px; min-width: 240px;">
                                        <select type="" class="custom-select form-control" id="customerdbCustomerFormCity" name="customerdbCustomerFormCity">
                                            <option value="">- pilih kota -</option>                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="customerdbCustomerFormAgemin" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Usia</label>
                                    <div class="col-sm-2" style="max-width: 100px; min-width: 90px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormAgemin" name="customerdbCustomerFormAgemin" placeholder="0">
                                    </div>
                                    <div class="col-sm " style="max-width: 10px;">-</div>
                                    <div class="col-sm-2" style="max-width: 100px; min-width: 90px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormAgemax" name="customerdbCustomerFormAgemax" placeholder="99">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="customerdbCustomerFormUnitqtymin" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Jumlah unit</label>
                                    <div class="col-sm-2" style="max-width: 100px; min-width: 90px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormUnitqtymin" name="customerdbCustomerFormUnitqtymin" placeholder="1">
                                    </div>
                                    <div class="col-sm " style="max-width: 10px;">-</div>
                                    <div class="col-sm-2" style="max-width: 100px; min-width: 90px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormUnitqtymax" name="customerdbCustomerFormUnitqtymax" placeholder="999">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="customerdbCustomerFormPurchasevaluemin" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Harga unit</label>
                                    <div class="col-sm-2" style="max-width: 190px; min-width: 180px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormPurchasevaluemin" name="customerdbCustomerFormPurchasevaluemin" placeholder="Rp. ">
                                    </div>
                                    <div class="col-sm " style="max-width: 10px;">-</div>
                                    <div class="col-sm-2" style="max-width: 190px; min-width: 180px;">
                                        <input type="number" class="form-control" id="customerdbCustomerFormPurchasevaluemax" name="customerdbCustomerFormPurchasevaluemax" placeholder="Rp. ">
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <label for="customerdbCustomerFormBlasthistoryExist" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Blast history</label>
                                    <div class="col-sm-2 mr-2" style="max-width: 180px; min-width: 170px;">
                                        <select type="" class="custom-select form-control" id="customerdbCustomerFormBlasthistoryExist" name="customerdbCustomerFormBlasthistoryExist">
                                            <option value="">- pilih history -</option>
                                            <option value="listed">Existing</option>
                                            <option value="unlisted">Not exist</option>
                                        </select>
                                    </div>
                                    <label for="customerdbCustomerFormBlasthistoryStart" class="col-sm-1 col-form-label ml-5" style="min-width: 70px; max-width: 70px;">Periode</label>
                                    <div class="col-sm-2" style="max-width: 150px; min-width: 160px;">
                                        <input type="date" class="custom-select form-control" id="customerdbCustomerFormBlasthistoryStart" name="customerdbCustomerFormBlasthistoryStart">
                                    </div>
                                    <div class="col-sm text-center" style="max-width: 10px;">-</div>
                                    <div class="col-sm-2" style="max-width: 150px; min-width: 160px;">
                                        <input type="date" class="custom-select form-control" id="customerdbCustomerFormBlasthistoryEnd" name="customerdbCustomerFormBlasthistoryEnd">
                                    </div>
                                </div> -->
                                <div class="form-group row mb-4">
                                    <label for="customerdbCustomerFormPhone" class="col-sm-1 col-form-label" style="min-width: 150px; max-width: 150px;">Telepon</label>
                                    <div class="col-sm-3 mr-5" style="min-width: 180px; max-width: 200px;">
                                        <input type="" class="form-control" id="customerdbCustomerFormPhone" name="customerdbCustomerFormPhone">
                                    </div>
                                    <label for="customerdbCustomerFormEmail" class="col-sm-1 col-form-label ml-2" style="min-width: 60px; max-width: 60px;">Email</label>
                                    <div class="col-sm-4" style="min-width: 320px; max-width: 324px;">
                                        <input type="" class="form-control" id="customerdbCustomerFormEmail" name="customerdbCustomerFormEmail">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-outline-info py-2 px-4" name="customerdbCustomerFormSubmit">Cari</button>
                            </form>
                        </div>
                    </div>

                    <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Provinsi : <?= date("d M Y", strtotime($minMaxDateReg['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateReg['date_max'])) ?>  (<?= $totalCustomers ?> customers)</p>
                            <div class="row py-1 my-3">
                                <div class="col">
                                    <canvas id="chartCustomerDbCustomerByArea">
                                    </canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Regional : <?= date("d M Y", strtotime($minMaxDateReg['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateReg['date_max'])) ?>  (<?= $totalCustomers ?> customers)</p>
                            <div class="row py-1 my-3">
                                <div class="col">
                                    <canvas id="chartCustomerDbCustomerByRegion">
                                    </canvas>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    
                    <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Usia (tahun) : <?= date("d M Y", strtotime($minMaxDateReg['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateReg['date_max'])) ?>  (<?= number_format($totalCustomers, 0) ?> customers)</p>
                            <div class="row">
                                <div class="col-7">
                                    <canvas id="chartCustomerDbCustomerByAge">
                                    </canvas>
                                </div>
                            <!-- </div>
                            <div class="row mt-5"> -->
                                <div class="col-5">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Age</th>
                                                <th class="bg-primary">Male</th>
                                                <th class="bg-pink">Female</th>
                                                <!-- <th class="bg-secondary">No info</th> -->
                                                <th class="bg-light">TTL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $customerByAgeMaleTotal = 0;
                                                $customerByAgeFemaleTotal = 0;
                                                $customerByAgeOthersTotal = 0;
                                            ?>
                                            <?php for ($i = 0; $i < count($customerByAgeMale); $i++) : ?>
                                                <tr>
                                                    <td class=""><span class="ml-5"><?= $customerByAgeMale[$i]['labels'] ?></span></td>
                                                    <td class="">
                                                        <!-- <small class="float-right">
                                                            <i class=" mr-5 fas fa-download text-secondary customerdbDownloadButton"></i>
                                                        </small> -->
                                                        <span class="float-right mr-3">
                                                            <?= number_format($customerByAgeMale[$i]['values'], 0); ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <!-- <small class="float-right">
                                                            <i class=" mr-5 fas fa-download text-secondary customerdbDownloadButton"></i>
                                                        </small> -->
                                                        <span class="float-right mr-3">
                                                            <?= number_format($customerByAgeFemale[$i]['values'], 0); ?>
                                                        </span>
                                                    </td>
                                                   <!--  <td class="text-center">
                                                        <span class="float-right mr-3">
                                                            <?= number_format($customerByAgeOthers[$i]['values'], 0); ?>
                                                        </span>
                                                    </td> -->
                                                    <td>
                                                        <span class="float-right mr-3">
                                                            <?= number_format($customerByAgeMale[$i]['values']+$customerByAgeFemale[$i]['values']+$customerByAgeOthers[$i]['values'], 0); ?>
                                                        </span>
                                                    </td>
                                                    <?php 
                                                        $customerByAgeMaleTotal += $customerByAgeMale[$i]['values'];
                                                        $customerByAgeFemaleTotal += $customerByAgeFemale[$i]['values'];
                                                        $customerByAgeOthersTotal += $customerByAgeOthers[$i]['values'];
                                                    ?>
                                                </tr>
                                            <?php endfor; ?>
                                            <tr class="">
                                                <td class="text-center"><strong>Total</strong></td>
                                                <td>
                                                    <!-- <small class="float-right">
                                                        <i class=" mr-5 fas fa-download text-secondary customerdbDownloadButton"></i>
                                                    </small> -->
                                                    <span class="float-right mr-3 text-bold">
                                                        <?= number_format($customerByAgeMaleTotal, 0) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <!-- <small class="float-right">
                                                        <i class=" mr-5 fas fa-download text-secondary customerdbDownloadButton"></i>
                                                    </small> -->
                                                    <span class="float-right mr-3 text-bold">
                                                        <?= number_format($customerByAgeFemaleTotal, 0) ?>
                                                    </span>
                                                </td>
                                                <!-- <td>
                                                    <span class="float-right mr-3 text-bold">
                                                        <?= number_format($customerByAgeOthersTotal, 0) ?>
                                                    </span>
                                                </td> -->
                                                <td>
                                                    <!-- <small class="float-right">
                                                        <i class=" mr-5 fas fa-download text-secondary customerdbDownloadButton"></i>
                                                    </small> -->
                                                    <span class="float-right mr-3 text-bold">
                                                        <?= number_format($customerByAgeMaleTotal+$customerByAgeFemaleTotal+$customerByAgeOthersTotal, 0) ?>
                                                    </span>
                                                </td>   
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- <div class="row mt-5">
                                <div class="col-sm-3">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr class="bg-primary">
                                                <th>Male</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($customerByAgeMale as $row) : ?>
                                                <tr>
                                                    <td><?= $row['labels'] ?></td>
                                                    <td><?= number_format($row['values'], 0); ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
                                                </tr>    
                                            <?php endforeach; ?>                                            
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-1"></div>
                                <div class="col-sm-3">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr class="bg-pink">
                                                <th>Female</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($customerByAgeFemale as $row) : ?>
                                                <tr>
                                                    <td><?= $row['labels'] ?></td>
                                                    <td><?= number_format($row['values'], 0); ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
                                                </tr>    
                                            <?php endforeach; ?>                                            
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-1"></div>
                                <div class="col-sm-3">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr class="bg-secondary">
                                                <th>No info</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($customerByAgeOthers as $row) : ?>
                                                <tr>
                                                    <td><?= $row['labels'] ?></td>
                                                    <td><?= number_format($row['values'], 0); ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
                                                </tr>    
                                            <?php endforeach; ?>                                            
                                        </tbody>
                                    </table>
                                </div>        
                            </div> -->
                        </div>
                    </div>
                    
                    <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Kategori Produk : <?= date("d M Y", strtotime($minMaxDateRegProduct['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateRegProduct['date_max'])) ?></p>
                            <div class="row">
                                <div class="col-sm-6 my-3">
                                    <canvas id="chartCustomerDbCustomerByProductcategory">
                                    </canvas>
                                </div>
                                
                                <div class="col-sm-6">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Kategory</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                            <?php foreach ($customerByCategory as $row):  ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $row['category'] ?></td>
                                                    <td><?= number_format($row['qty'], 0) ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
                                                </tr>
                                            <?php endforeach; ?>                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Jumlah Unit Yang Dimiliki : <?= date("d M Y", strtotime($minMaxDateRegProduct['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateRegProduct['date_max'])) ?></p>
                            <div class="row">
                                <div class="col-sm-6 my-3">
                                    <canvas id="chartCustomerDbCustomerByUnitqty">
                                    </canvas>
                                </div>
                                <div class="col-sm-6">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Unit dimiliki</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $j = 1; ?>
                                            <?php foreach ($customerByUnitQty as $row) : ?>
                                                <tr>
                                                    <td><?= $j++ ?></td>
                                                    <td><?= $row['labels'] ?></td>
                                                    <td><?= number_format($row['values'], 0) ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
                                                </tr>
                                            <?php endforeach; ?>                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card card-outline card-info">
                        <div class="card-body">
                            <p class="mb-5 text-center lead text-indigo">Berdasarkan Purchase Value : <?= date("d M Y", strtotime($minMaxDateRegProduct['date_min'])) ?> - <?= date("d M Y", strtotime($minMaxDateRegProduct['date_max'])) ?></p>
                            <div class="row">
                                <div class="col-sm-8 my-3">
                                    <canvas id="chartCustomerDbCustomerByPurchasevalue">
                                    </canvas>
                                </div>
                                <div class="col-sm-4">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Purchase value (IDR)</th>
                                                <th>Qty</th>
                                                <th>...</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $k = 1; ?>
                                            <?php foreach ($customerByPurchaseValue as $row) : ?>
                                                <tr>
                                                    <td><?= $k++; ?></td>
                                                    <td><?= $row['labels'] ?></td>
                                                    <td><?= number_format($row['values'], 0) ?></td>
                                                    <td><i class="fas fa-download customerdbDownloadButton"></i></td>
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
        </div>
    </section>
</div>