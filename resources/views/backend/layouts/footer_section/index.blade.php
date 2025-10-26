@extends('backend.app')

@section('title', 'Footer Section')

@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Cms </li>
                    <li class="breadcrumb-item text-muted"> Footer Section </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card-style mb-4">
                    <div class="card card-body">
                        <form method="POST" action="{{ route('admin.footer_section.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="input-style-1 mt-4">
                                <label for="title">Title:</label>
                                <input type="text" placeholder="Enter title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" name="title"
                                    value="{{ $footer_section->title ?? old('title') }}" />
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="description">Description:</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Enter Description" value="{{ old('description') }}" rows="4">{{ $footer_section->description ?? '' }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="play_store_app_url">Play Store App Link:</label>
                                <input type="text" placeholder="Enter Play Store App Link" id="play_store_app_url"
                                    class="form-control @error('play_store_app_url') is-invalid @enderror" name="play_store_app_url"
                                    value="{{ $footer_section->play_store_app_url ?? old('play_store_app_url') }}" />
                                @error('play_store_app_url')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="app_store_app_url">App Store App Link:</label>
                                <input type="text" placeholder="Enter App Store App Link" id="app_store_app_url"
                                    class="form-control @error('app_store_app_url') is-invalid @enderror" name="app_store_app_url"
                                    value="{{ $footer_section->app_store_app_url ?? old('app_store_app_url') }}" />
                                @error('app_store_app_url')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                           <div class="input-style-1 mt-4">
                                <label for="image">Upload Image:</label>

                                <input type="file" placeholder="Enter local image" id="file_url"
                                    class="dropify form-control @error('file_url') is-invalid @enderror" name="file_url" value="{{ old('file_url') }}" accept="image/*" data-default-file="{{ asset($footer_section->file_url ?? 'backend/images/placeholder/image_placeholder.png') }}" />
                                    <p class="text-muted mt-2">Please upload an image file (JPG, JPEG, PNG, GIF, SVG, or WEBP) with a maximum size of 5MB.</p>
                                @error('file_url')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger me-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
     
@endpush
