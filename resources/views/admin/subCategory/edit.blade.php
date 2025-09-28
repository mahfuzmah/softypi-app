@extends('admin.master')
@section('body')
    <div class="page-header">
        <div>
            <h1 class="page-title">Sub-Category Module</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Sub-Category</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Sub-Category</li>
            </ol>
        </div>
    </div>
    <div class="row row-deck">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-header border-bottom">
                    <h3 class="card-title">Edit Sub-Category form</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ session('message') }}</p>
                    <form class="form-horizontal" action="{{ route('subCategory.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-4">
                            <label for="firstName" class="col-md-3 form-label">Sub-Category Name</label>
                            <div class="col-md-9">
                                <select name="category_id" class="form-control" id="">
                                    <option value=""> -- Select Category Name -- </option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @selected($category->id == $sub_category->category_id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <label for="firstName" class="col-md-3 form-label">Category Name</label>
                            <div class="col-md-9">
                                <input type="hidden" name="id" value="{{ $sub_category->id }}"/>
                                <input class="form-control" id="firstName" placeholder="Enter your Sub-Category Name" type="text" name="name" value="{{ $sub_category->name }}"/>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <label for="lastName" class="col-md-3 form-label">Sub-Category Description</label>
                            <div class="col-md-9">
                                <textarea class="form-control" name="description" placeholder="Enter Sub-Category description">{{ $sub_category->description }}</textarea>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <label for="email" class="col-md-3 form-label">Sub-Category Image</label>
                            <div class="col-md-9">
                                <input class="form-control" id="email" placeholder="Enter Sub-Category image" type="file" name="image" {{ $sub_category->image }}/>
                                <img src="{{ asset($sub_category->image) }}" alt="">
                            </div>
                        </div>
                        <div class="row mb-4">
                            <label for="" class="col-md-3 form-label">publication Status</label>
                            <div class="col-md-9 pt-2">
                                <label for=""><input type="radio" name="status" value="1" {{ $sub_category->status == 1 ? 'checked':'' }}/> Published</label>
                                <label for=""><input type="radio" name="status" value="0" {{ $sub_category->status == 0 ? 'checked':'' }}>Unpublished </label>
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">Edit New Sub-Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
