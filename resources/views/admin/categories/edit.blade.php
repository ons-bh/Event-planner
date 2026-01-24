@extends('layouts.admin')
<link rel="stylesheet" href="{{ asset('../css/style.css') }}">
@section('content')
<div class="admin-container">
    @include('layouts.navbar')

    <div class="content-wrapper">
        <div class="edit-container">
            <div class="edit-header">
                <h2 class="edit-title">Edit category</h2>
                <a href="{{ route('admin.categories.index') }}" class="btn-back">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.5 15L7.5 10L12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to list
                </a>
            </div>

            <div class="edit-form-container">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="edit-form">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Category name</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="{{ old('name', $category->name) }}" 
                               placeholder="Enter category name" required>
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.categories.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-submit-edit">Update category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection