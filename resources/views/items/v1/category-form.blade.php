@extends('layouts.app')
@section('content')
@php
    $editing = !empty($category);
@endphp
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="mb-1">{{ $editing ? 'Edit category' : 'New category' }}</h4>
                <p class="text-muted mb-0 small">Categories hold the POS items.</p>
            </div>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('items.index') }}">Items</a></li>
                <li class="breadcrumb-item active">{{ $editing ? 'Edit' : 'New' }}</li>
            </ol>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ $editing ? route('items.categories.update', $category->id) : route('items.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="categoryName">Name</label>
                        <input type="text" name="name" id="categoryName" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $editing ? $category->name : '') }}" maxlength="255" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="categoryDescription">Description</label>
                        <textarea name="description" id="categoryDescription" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="1000">{{ old('description', $editing ? $category->description : '') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="categoryStatus">Status</label>
                        <select name="status" id="categoryStatus" class="form-select @error('status') is-invalid @enderror">
                            @foreach(['active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $editing ? $category->status : 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save category' : 'Create category' }}</button>
                        <a href="{{ $editing ? route('items.categories.show', $category->id) : route('items.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
