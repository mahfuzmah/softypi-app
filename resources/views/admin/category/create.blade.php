@extends('admin.master')
@section('body')
    <div class="page-header">
        <div>
            <h1 class="page-title">Category Module</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Category</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Category</li>
            </ol>
        </div>
    </div>

    <div class="row row-deck">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-header border-bottom">
                    <h3 class="card-title">Add category form</h3>
                </div>
                <div class="card-body">
                    @if(session('message'))
                        <div class="alert alert-success">{{ session('message') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="form-horizontal" action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-4">
                            <label for="firstName" class="col-md-3 form-label">Category Name</label>
                            <div class="col-md-9">
                                <input
                                    class="form-control"
                                    id="firstName"
                                    placeholder="Enter your Category Name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"/>
                                @error('name')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="lastName" class="col-md-3 form-label">Category Description</label>
                            <div class="col-md-9">
                            <textarea
                                class="form-control"
                                name="description"
                                placeholder="Enter category description"
                            >{{ old('description') }}</textarea>
                                @error('description')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label for="email" class="col-md-3 form-label">Category Image</label>
                            <div class="col-md-9">
                                <input
                                    class="form-control"
                                    id="email"
                                    type="file"
                                    name="image"
                                />
                                @error('image')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label class="col-md-3 form-label">Publication Status</label>
                            <div class="col-md-9 pt-2">
                                <label>
                                    <input type="radio" name="status" value="1" {{ old('status', 1) == 1 ? 'checked' : '' }}> Published
                                </label>
                                <label>
                                    <input type="radio" name="status" value="0" {{ old('status') == '0' ? 'checked' : '' }}> Unpublished
                                </label>
                                @error('status')
                                <span class="text-danger d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">Create New Category</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
