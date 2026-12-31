@php $isEdit = isset($recipe) && $recipe; @endphp
<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('recipes.update', $recipe) : route('recipes.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="mb-3">
                <label for="title" class="form-label">Recipe title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $recipe->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Select a category...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $recipe->category_id ?? 0) === (int) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Short description</label>
                <textarea id="description" name="description" rows="2" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $recipe->description ?? '') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="ingredients" class="form-label">Ingredients <span class="text-muted small">(one per line)</span></label>
                <textarea id="ingredients" name="ingredients" rows="6" class="form-control @error('ingredients') is-invalid @enderror" required>{{ old('ingredients', $recipe->ingredients ?? '') }}</textarea>
                @error('ingredients') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="steps" class="form-label">Steps <span class="text-muted small">(one per line)</span></label>
                <textarea id="steps" name="steps" rows="6" class="form-control @error('steps') is-invalid @enderror" required>{{ old('steps', $recipe->steps ?? '') }}</textarea>
                @error('steps') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="prep_time_minutes" class="form-label">Preparation time (minutes)</label>
                    <input type="number" min="1" id="prep_time_minutes" name="prep_time_minutes" value="{{ old('prep_time_minutes', $recipe->prep_time_minutes ?? '') }}" class="form-control @error('prep_time_minutes') is-invalid @enderror" required>
                    @error('prep_time_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6">
                    <label for="servings" class="form-label">Servings</label>
                    <input type="number" min="1" id="servings" name="servings" value="{{ old('servings', $recipe->servings ?? '') }}" class="form-control @error('servings') is-invalid @enderror" required>
                    @error('servings') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="mb-3">
                <label class="form-label">Recipe photo</label>
                <img id="imgPreview" src="{{ $isEdit ? $recipe->image_url : asset('images/placeholder.svg') }}" class="img-preview mb-2" alt="Photo preview">
                <input type="file" name="image" accept="image/*" data-preview="#imgPreview" class="form-control @error('image') is-invalid @enderror">
                <div class="form-text">JPG, PNG or WEBP, max 2 MB.@if ($isEdit) Leave empty to keep the current photo.@endif</div>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="video_url" class="form-label">YouTube video link <span class="text-muted small">(optional)</span></label>
                <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $recipe->video_url ?? '') }}" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=...">
                @error('video_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="card form-card mb-3" style="background:var(--hk-green-soft);">
                <div class="card-body">
                    <div class="form-check">
                        <input class="form-check-input @error('halal_declared') is-invalid @enderror" type="checkbox" name="halal_declared" value="1" id="halal_declared" @checked(old('halal_declared'))>
                        <label class="form-check-label" for="halal_declared">
                            I declare that all ingredients and methods in this recipe are <strong>halal</strong>.
                        </label>
                        @error('halal_declared') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-text mt-2">Read our <a href="{{ route('guidelines') }}" target="_blank">halal guidelines</a>. Please tick this each time you save.</div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ $isEdit ? 'Save changes' : 'Submit recipe' }}</button>
                <a href="{{ route('recipes.mine') }}" class="btn btn-outline-dark">Cancel</a>
            </div>
        </div>
    </div>
</form>
