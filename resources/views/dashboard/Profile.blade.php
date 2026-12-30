@extends('templates.dashboard')

@section('title', 'Profile')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Profile</h3>
                    <p class="text-subtitle text-muted">Manage your personal information and account details.</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div id="profileAlertContainer"></div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Basic Inputs</h4>
                </div>

                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-xl me-3">
                            <img src="{{ asset('assets/images/logo/default.webp') }}" alt="Avatar">
                            <span class="avatar-status bg-success"></span>
                        </div>
                        <div>
                            <h5 class="mb-1">John Ducky</h5>
                            <p class="text-muted mb-0">Administrator</p>
                        </div>
                    </div>

                    <form id="profileForm" action="#" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputUsername">Username</label>
                                    <input type="text" class="form-control" id="inputUsername" placeholder="Enter username" value="johnducky">
                                </div>

                                <div class="form-group">
                                    <label for="inputEmail">Email</label>
                                    <input type="email" class="form-control" id="inputEmail" placeholder="Enter email" value="john.ducky@mazer.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputRole">Role</label>
                                    <input type="text" class="form-control" id="inputRole" placeholder="Administrator" value="Administrator" disabled>
                                </div>

                                <div class="form-group">
                                    <label for="inputPhone">Phone</label>
                                    <input type="text" class="form-control" id="inputPhone" placeholder="Enter phone number" value="0812 3456 7890">
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" id="btnSaveProfile" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span class="btn-text">Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

