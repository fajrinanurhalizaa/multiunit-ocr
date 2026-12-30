@extends('templates.dashboard')

@section('title', 'DataTable')

@section('content')
    <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>DataTable</h3>
                            <p class="text-subtitle text-muted">For user to check they list</p>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div id="alertContainer"></div>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center pb-3">
                            <h5 class="card-title mb-0">Simple Datatable</h5>
                            <button type="button" id="btnTambah" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-1" style="margin-right: 10px;">
                                <i class="bi bi-plus fs-5 lh-1"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>City</th>
                                        <th>Status</th>
                                        <th data-sortable="false">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Graiden</td>
                                        <td>vehicula.aliquet@semconsequat.co.uk</td>
                                        <td>076 4820 8838</td>
                                        <td>Offenburg</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Dale</td>
                                        <td>fringilla.euismod.enim@quam.ca</td>
                                        <td>0500 527693</td>
                                        <td>New Quay</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Nathaniel</td>
                                        <td>mi.Duis@diam.edu</td>
                                        <td>(012165) 76278</td>
                                        <td>Grumo Appula</td>
                                        <td>
                                            <span class="badge bg-danger">Inactive</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Darius</td>
                                        <td>velit@nec.com</td>
                                        <td>0309 690 7871</td>
                                        <td>Ways</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Oleg</td>
                                        <td>rhoncus.id@Aliquamauctorvelit.net</td>
                                        <td>0500 441046</td>
                                        <td>Rossignol</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>Kermit</td>
                                        <td>diam.Sed.diam@anteVivamusnon.org</td>
                                        <td>(01653) 27844</td>
                                        <td>Patna</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>Jermaine</td>
                                        <td>sodales@nuncsit.org</td>
                                        <td>0800 528324</td>
                                        <td>Mold</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td>Ferdinand</td>
                                        <td>gravida.molestie@tinciduntadipiscing.org</td>
                                        <td>(016977) 4107</td>
                                        <td>Marlborough</td>
                                        <td>
                                            <span class="badge bg-danger">Inactive</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td>Kuame</td>
                                        <td>Quisque.purus@mauris.org</td>
                                        <td>(0151) 561 8896</td>
                                        <td>Tresigallo</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td>Deacon</td>
                                        <td>Duis.a.mi@sociisnatoquepenatibus.com</td>
                                        <td>07740 599321</td>
                                        <td>Karapınar</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td>Channing</td>
                                        <td>tempor.bibendum.Donec@ornarelectusante.ca</td>
                                        <td>0845 46 49</td>
                                        <td>Warrnambool</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td>Aladdin</td>
                                        <td>sem.ut@pellentesqueafacilisis.ca</td>
                                        <td>0800 1111</td>
                                        <td>Bothey</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>13</td>
                                        <td>Cruz</td>
                                        <td>non@quisturpisvitae.ca</td>
                                        <td>07624 944915</td>
                                        <td>Shikarpur</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>14</td>
                                        <td>Keegan</td>
                                        <td>molestie.dapibus@condimentumDonecat.edu</td>
                                        <td>0800 200103</td>
                                        <td>Assen</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>15</td>
                                        <td>Ray</td>
                                        <td>placerat.eget@sagittislobortis.edu</td>
                                        <td>(0112) 896 6829</td>
                                        <td>Hofors</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>16</td>
                                        <td>Maxwell</td>
                                        <td>diam@dapibus.org</td>
                                        <td>0334 836 4028</td>
                                        <td>Thane</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>17</td>
                                        <td>Carter</td>
                                        <td>urna.justo.faucibus@orci.com</td>
                                        <td>07079 826350</td>
                                        <td>Biez</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td>Stone</td>
                                        <td>velit.Aliquam.nisl@sitametrisus.com</td>
                                        <td>0800 1111</td>
                                        <td>Olivar</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td>Berk</td>
                                        <td>fringilla.porttitor.vulputate@taciti.edu</td>
                                        <td>(0101) 043 2822</td>
                                        <td>Sanquhar</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td>Philip</td>
                                        <td>turpis@euenimEtiam.org</td>
                                        <td>0500 571108</td>
                                        <td>Okara</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>21</td>
                                        <td>Kibo</td>
                                        <td>feugiat@urnajustofaucibus.co.uk</td>
                                        <td>07624 682306</td>
                                        <td>La Cisterna</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>22</td>
                                        <td>Bruno</td>
                                        <td>elit.Etiam.laoreet@luctuslobortisClass.edu</td>
                                        <td>07624 869434</td>
                                        <td>Rocca d"Arce</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>23</td>
                                        <td>Leonard</td>
                                        <td>blandit.enim.consequat@mollislectuspede.net</td>
                                        <td>0800 1111</td>
                                        <td>Lobbes</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>24</td>
                                        <td>Hamilton</td>
                                        <td>mauris@diam.org</td>
                                        <td>0800 256 8788</td>
                                        <td>Sanzeno</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>25</td>
                                        <td>Harding</td>
                                        <td>Lorem.ipsum.dolor@etnetuset.com</td>
                                        <td>0800 1111</td>
                                        <td>Obaix</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>26</td>
                                        <td>Emmanuel</td>
                                        <td>eget.lacus.Mauris@feugiatSednec.org</td>
                                        <td>(016977) 8208</td>
                                        <td>Saint-Remy-Geest</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>
            </div>
             <!-- Modal Tambah / Edit Data -->
    <div class="modal fade text-left" id="dataModal" tabindex="-1" role="dialog"
        aria-labelledby="dataModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="dataModalLabel">Tambah Data</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="dataForm">
                    <div class="modal-body">
                        <input type="hidden" id="editRowIndex" value="">
                        <div class="form-group mb-3">
                            <label for="inputName" class="form-label">Name</label>
                            <input type="text" id="inputName" class="form-control" placeholder="Masukkan nama" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="inputEmail" class="form-label">Email</label>
                            <input type="email" id="inputEmail" class="form-control" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="inputPhone" class="form-label">Phone</label>
                            <input type="text" id="inputPhone" class="form-control" placeholder="Masukkan nomor telepon" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="inputCity" class="form-label">City</label>
                            <input type="text" id="inputCity" class="form-control" placeholder="Masukkan kota" required>
                        </div>
                        <div class="form-group mb-1">
                            <label for="inputStatus" class="form-label">Status</label>
                            <select id="inputStatus" class="form-select" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnSaveData" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            <i class="bi bi-check2 btn-icon"></i>
                            <span class="btn-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection