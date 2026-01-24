@extends('layouts.admin')
<link rel="stylesheet" href="{{ asset('../css/style.css') }}">
@section('content')
<div class="admin-container">
    @include('layouts.navbar')

    <div class="content-wrapper">
        <div class="form-container">
            <h2 class="form-title">Edit Event</h2>
            
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="event-form">
                @csrf
                @method('PUT')

                <!-- Event Title -->
                <div class="form-group">
                    <label for="title">Event Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" class="form-control" 
                           value="{{ old('title', $event->title) }}" 
                           placeholder="Enter event title" required>
                    @error('title')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id">Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Date Row -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Start Date <span class="required">*</span></label>
                        <input type="date" id="start_date" name="start_date" class="form-control" 
                               value="{{ old('start_date', $event->start_date) }}" required>
                        @error('start_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">End Date <span class="required">*</span></label>
                        <input type="date" id="end_date" name="end_date" class="form-control" 
                               value="{{ old('end_date', $event->end_date) }}" required>
                        @error('end_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Place -->
                <div class="form-group">
                    <label for="place">Place <span class="required">*</span></label>
                    <input type="text" id="place" name="place" class="form-control" 
                           value="{{ old('place', $event->place) }}" 
                           placeholder="Event location" required>
                    @error('place')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Pricing Type -->
                <div class="form-group">
                    <label>Pricing Type <span class="required">*</span></label>
                    <div class="pricing-toggle">
                        <label class="pricing-option">
                            <input type="radio" name="is_free" value="1" 
                                {{ old('is_free', $event->is_free) == 1 ? 'checked' : '' }}
                                onchange="togglePriceField(true)">
                            <span>Free Event</span>
                        </label>
                        <label class="pricing-option">
                            <input type="radio" name="is_free" value="0" 
                                {{ old('is_free', $event->is_free) == 0 ? 'checked' : '' }}
                                onchange="togglePriceField(false)">
                            <span>Paid Event</span>
                        </label>
                    </div>
                </div>

                <!-- Price and Capacity Row -->
                <div class="form-row">
                    <div class="form-group" id="priceField">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" class="form-control" 
                               value="{{ old('price', $event->price) }}" 
                               placeholder="0.00" step="0.01" min="0">
                        @error('price')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity <span class="required">*</span></label>
                        <input type="number" id="capacity" name="capacity" class="form-control" 
                               value="{{ old('capacity', $event->capacity) }}" 
                               placeholder="Number of attendees" min="1" required>
                        @error('capacity')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status">Status <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="active" {{ old('status', $event->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="archived" {{ old('status', $event->status) == 'archived' ? 'selected' : '' }}>
                            Archived
                        </option>
                    </select>
                    @error('status')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Event Image -->
                <div class="form-group">
                    <label for="image">Event Image</label>
                    
                    @if($event->image)
                        <div class="current-image-section">
                            <p class="current-image-label">Current Image:</p>
                            <img src="{{ asset('storage/' . $event->image) }}" alt="Current event image" class="current-image">
                        </div>
                    @endif
                    
                    <div class="image-upload-area">
                        <input type="file" id="image" name="image" class="form-control-file" accept="image/*" hidden>
                        <label for="image" class="image-upload-label">
                            <div class="upload-placeholder" id="uploadPlaceholder">
                                <span class="upload-icon">📷</span>
                                <span class="upload-text">Click to upload new image</span>
                                <span class="upload-hint">PNG, JPG, WEBP up to 2MB</span>
                            </div>
                        </label>
                        <div id="imagePreview" class="image-preview" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <button type="button" class="btn-remove-image" onclick="removeImage()">Remove</button>
                        </div>
                    </div>
                    @error('image')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Event Description -->
                <div class="form-group">
                    <label for="description">Event Description <span class="required">*</span></label>
                    <textarea id="description" name="description" class="form-control textarea-large" 
                              rows="6" placeholder="Describe your event..." required>{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <a href="{{ route('admin.events.index') }}" class="btn-light">Cancel</a>
                    <button type="submit" class="btn-submit">Update Event</button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('uploadPlaceholder').style.display = 'none';
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('previewImg').src = '';
    document.getElementById('uploadPlaceholder').style.display = 'block';
    document.getElementById('imagePreview').style.display = 'none';
}

function togglePriceField(isFree) {
    const priceField = document.getElementById('priceField');
    const priceInput = document.getElementById('price');
    
    if (isFree) {
        priceField.style.opacity = '0.5';
        priceInput.disabled = true;
        priceInput.value = '0';
    } else {
        priceField.style.opacity = '1';
        priceInput.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const isFreeRadio = document.querySelector('input[name="is_free"]:checked');
    if (isFreeRadio) {
        togglePriceField(isFreeRadio.value === '1');
    }
});
</script>


@endsection