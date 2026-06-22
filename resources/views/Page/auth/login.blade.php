@extends('layout.auth')

@section('title', 'Dashboard')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <section class="section">
        <div class="container mt-5">
            <div class="row">
                <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                    <div class="login-brand">
                        <img src="../assets/img/logokedaii.png" alt="logo" width="150"
                            class="shadow-light rounded-circle">
                    </div>

                    <div class="card card-">
                        <div class="card-header">
                            <h4 style="color:#801e1e;">Login</h4>
                        </div>

                        <div class="card-body">
                            <form method="POST" action="/login" class="needs-validation" novalidate="">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Username</label>
                                    <input id="name" type="name" class="form-control" name="name" tabindex="1"
                                        required autofocus>
                                    <div class="invalid-feedback">
                                        Please fill in your username
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="d-block">
                                        <label for="password" class="control-label">Password</label>
                                    </div>
                                    <input id="password" type="password" class="form-control" name="password"
                                        tabindex="2" required>
                                    <div class="invalid-feedback">
                                        please fill in your password
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary-kedai btn-lg btn-block" tabindex="4">
                                        Login
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <!-- JS Libraies -->

    <!-- Page Specific JS File -->
@endpush
