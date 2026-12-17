@extends('common.blogmain')
@section('title', $blog ? 'Edit Blog' : 'Create Blog')

@section('blogcontent')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.css">
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.umd.min.js"></script>

@php
    $isEdit = $blog !== null;
    $heading = $isEdit ? 'Edit Blog' : 'Create Blog';
    $button = $isEdit ? 'Save changes' : 'Publish blog';
    $action = $isEdit ? route('blogs.update', $blog->idblogs) : route('blogs.store');
    $author_id = $isEdit ? $blog->author_id : '';
    $category_id = $isEdit ? $blog->category_id : '';
    $title = $isEdit ? $blog->title : '';
    $description = $isEdit ? $blog->description : '';
    $body = $isEdit ? $blog->body : '';
    $selectedTagIds = old('tags', $selected ?? []);
    $initialTagNames = old('tag_names', []);
@endphp

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h4 class="mb-4">{{ $heading }}</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($authors->isEmpty())
            <div class="alert alert-warning">
                No active users available. Please
                <a href="{{ route('users.create') }}" class="alert-link">add a user</a>
                before publishing a blog post.
            </div>
        @endif

        <form action="{{ $action }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="author_id" class="form-label">Author</label>
                    <select id="author_id" name="author_id"
                        class="form-select @error('author_id') is-invalid @enderror" required>
                        <option value="">Select author</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->blogusers_id }}" @selected(old('author_id', $author_id) == $author->blogusers_id)>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label d-flex align-items-center gap-2">
                        <span>Category</span>
                        <span id="selectedCategoryPreview" class="badge d-none"></span>
                    </label>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <select id="category_id" name="category_id"
                            class="form-select flex-grow-1 @error('category_id') is-invalid @enderror">
                            <option value="" data-color="">No category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    data-color="{{ $category->resolvedColor() }}"
                                    data-badge-classes="{{ $category->badgeClasses() }}"
                                    @selected(old('category_id', $category_id) == $category->id)>
                                    {{ $category->name }} ({{ $palette[$category->resolvedColor()] ?? 'Gray' }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button"
                            class="btn btn-outline-secondary text-nowrap flex-shrink-0"
                            id="openAddCategoryModalBtn"
                            data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal">
                            <i class="bi bi-plus-lg"></i> Add New Category
                        </button>
                    </div>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" id="title" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $title) }}" maxlength="255" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" id="description" name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    value="{{ old('description', $description) }}" maxlength="255">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tags</label>

                @if ($tags->isNotEmpty())
                    <div class="mb-2 d-flex flex-wrap column-gap-3 row-gap-2">
                        @foreach ($tags as $tag)
                            <div class="form-check">
                                <input class="form-check-input existing-tag-checkbox"
                                    type="checkbox"
                                    id="tag_{{ $tag->id }}"
                                    name="tags[]"
                                    value="{{ $tag->id }}"
                                    data-tag-name="{{ $tag->name }}"
                                    {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}>
                                <label class="form-check-label text-break" for="tag_{{ $tag->id }}">
                                    #{{ $tag->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="input-group">
                    <input type="text"
                        id="tagInput"
                        class="form-control"
                        placeholder="Add a custom tag and press Enter or click Add"
                        list="existingTagsList"
                        maxlength="50"
                        autocomplete="off">
                    <button type="button" id="addTagBtn" class="btn btn-outline-secondary">
                        <i class="bi bi-plus-lg"></i> Add
                    </button>
                </div>
                <datalist id="existingTagsList">
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->name }}"></option>
                    @endforeach
                </datalist>

                <div id="tagFeedback" class="form-text text-danger d-none"></div>

                <div id="tagChipsContainer" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>

            <div class="mb-4">
                <label class="form-label">Body</label>
                <input type="hidden" id="body" name="body" value="{{ old('body', $body) }}">
                <trix-editor input="body" class="form-control @error('body') is-invalid @enderror" style="min-height: 200px"></trix-editor>
                @error('body')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">{{ $button }}</button>
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<!-- Add New Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="addCategoryModalLabel">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="newCategoryName" class="form-label">Category name</label>
                    <input type="text" id="newCategoryName" class="form-control" maxlength="255" placeholder="e.g. DevOps">
                    <div id="newCategoryError" class="invalid-feedback"></div>
                </div>
                <div>
                    <label class="form-label d-block">Category color</label>
                    <div class="d-flex flex-wrap gap-2" id="categoryColorPalette">
                        @foreach (($palette ?? \App\Models\Category::PALETTE) as $colorKey => $colorLabel)
                            <div class="form-check form-check-inline m-0">
                                <input class="btn-check" type="radio" name="new_category_color"
                                    id="catColor-{{ $colorKey }}" value="{{ $colorKey }}"
                                    @checked($colorKey === 'primary')>
                                <label class="btn btn-sm badge bg-{{ $colorKey }}-subtle text-{{ $colorKey }}-emphasis border border-{{ $colorKey }}-subtle px-3 py-2"
                                    for="catColor-{{ $colorKey }}">
                                    {{ $colorLabel }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveCategoryBtn" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Add New Category Modal (AJAX)
    const categoryModalEl = document.getElementById('addCategoryModal');
    const categorySelect = document.getElementById('category_id');
    const categoryPreview = document.getElementById('selectedCategoryPreview');
    const newCategoryInput = document.getElementById('newCategoryName');
    const newCategoryError = document.getElementById('newCategoryError');
    const saveCategoryBtn = document.getElementById('saveCategoryBtn');
    const csrfToken = '{{ csrf_token() }}';

    const updateCategoryPreview = () => {
        if (!categorySelect || !categoryPreview) return;
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const badgeClasses = selectedOption ? selectedOption.getAttribute('data-badge-classes') : '';
        if (!selectedOption || !selectedOption.value || !badgeClasses) {
            categoryPreview.className = 'badge d-none';
            categoryPreview.textContent = '';
            return;
        }
        categoryPreview.className = `badge ${badgeClasses}`;
        categoryPreview.textContent = selectedOption.textContent.replace(/\s*\([^)]*\)$/, '');
    };

    if (categorySelect) {
        updateCategoryPreview();
        categorySelect.addEventListener('change', updateCategoryPreview);
    }

    const resetCategoryModal = () => {
        newCategoryInput.value = '';
        newCategoryInput.classList.remove('is-invalid');
        newCategoryError.textContent = '';
        const defaultColor = document.getElementById('catColor-primary');
        if (defaultColor) defaultColor.checked = true;
    };

    if (categoryModalEl) {
        categoryModalEl.addEventListener('shown.bs.modal', () => {
            newCategoryInput.focus();
        });
        categoryModalEl.addEventListener('hidden.bs.modal', resetCategoryModal);
    }

    const submitNewCategory = async () => {
        const name = newCategoryInput.value.trim();
        newCategoryInput.classList.remove('is-invalid');
        newCategoryError.textContent = '';

        if (!name) {
            newCategoryInput.classList.add('is-invalid');
            newCategoryError.textContent = 'The category name field is required.';
            return;
        }

        saveCategoryBtn.disabled = true;

        const selectedColorInput = document.querySelector('input[name="new_category_color"]:checked');
        const color = selectedColorInput ? selectedColorInput.value : 'secondary';

        try {
            const response = await fetch('{{ route('categories.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ name, color }),
            });

            const data = await response.json();

            if (!response.ok) {
                const msg = (data.errors && data.errors.name && data.errors.name[0])
                    || data.message
                    || 'Could not create category.';
                newCategoryInput.classList.add('is-invalid');
                newCategoryError.textContent = msg;
                return;
            }

            const option = document.createElement('option');
            option.value = data.category.id;
            option.textContent = data.category.name;
            option.setAttribute('data-color', data.category.color || 'secondary');
            option.setAttribute('data-badge-classes', data.category.badge_classes || '');
            categorySelect.appendChild(option);
            categorySelect.value = String(data.category.id);
            updateCategoryPreview();

            if (window.showMyBlogToast) {
                window.showMyBlogToast(`Category "${data.category.name}" created!`, 'success');
            }

            const modalInstance = window.bootstrap?.Modal.getOrCreateInstance(categoryModalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
        } catch (error) {
            newCategoryInput.classList.add('is-invalid');
            newCategoryError.textContent = 'Network error. Please try again.';
        } finally {
            saveCategoryBtn.disabled = false;
        }
    };

    if (saveCategoryBtn) {
        saveCategoryBtn.addEventListener('click', submitNewCategory);
    }

    if (newCategoryInput) {
        newCategoryInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                submitNewCategory();
            }
        });
    }

    // 2. Custom Tags (Badges / Chips)
    const tagInput = document.getElementById('tagInput');
    const addTagBtn = document.getElementById('addTagBtn');
    const tagChipsContainer = document.getElementById('tagChipsContainer');
    const tagFeedback = document.getElementById('tagFeedback');
    const initialTags = @json(array_values($initialTagNames));
    const addedTags = [];

    const showTagFeedback = (message) => {
        if (!message) {
            tagFeedback.textContent = '';
            tagFeedback.classList.add('d-none');
            return;
        }
        tagFeedback.textContent = message;
        tagFeedback.classList.remove('d-none');
    };

    const renderTagChips = () => {
        tagChipsContainer.innerHTML = '';

        addedTags.forEach((tagName, index) => {
            const chip = document.createElement('span');
            chip.className = 'badge rounded-pill bg-body-secondary text-body border d-inline-flex align-items-center gap-2 py-2 px-3';

            const label = document.createElement('span');
            label.textContent = `#${tagName}`;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn-close';
            removeBtn.style.fontSize = '0.6rem';
            removeBtn.setAttribute('aria-label', `Remove tag ${tagName}`);
            removeBtn.addEventListener('click', () => {
                addedTags.splice(index, 1);
                showTagFeedback('');
                renderTagChips();
            });

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'tag_names[]';
            hiddenInput.value = tagName;

            chip.appendChild(label);
            chip.appendChild(removeBtn);
            chip.appendChild(hiddenInput);
            tagChipsContainer.appendChild(chip);
        });
    };

    const addTag = (rawValue) => {
        const clean = String(rawValue || '').replace(/^#+/, '').trim();
        if (!clean) {
            return;
        }

        const existingCheckboxes = Array.from(document.querySelectorAll('.existing-tag-checkbox'));
        const matchingCheckbox = existingCheckboxes.find(
            (cb) => (cb.getAttribute('data-tag-name') || '').toLowerCase() === clean.toLowerCase()
        );

        if (matchingCheckbox) {
            const labelName = matchingCheckbox.getAttribute('data-tag-name') || clean;
            if (matchingCheckbox.checked) {
                showTagFeedback(`Tag "#${labelName}" is already selected.`);
                return;
            }
            matchingCheckbox.checked = true;
            showTagFeedback('');
            return;
        }

        const exists = addedTags.some((t) => t.toLowerCase() === clean.toLowerCase());
        if (exists) {
            showTagFeedback(`Tag "#${clean}" is already added.`);
            return;
        }

        addedTags.push(clean);
        showTagFeedback('');
        renderTagChips();
    };

    initialTags.forEach((tagName) => addTag(tagName));

    if (addTagBtn) {
        addTagBtn.addEventListener('click', () => {
            addTag(tagInput.value);
            tagInput.value = '';
            tagInput.focus();
        });
    }

    if (tagInput) {
        tagInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addTag(tagInput.value);
                tagInput.value = '';
            } else {
                showTagFeedback('');
            }
        });
    }
});
</script>
@endsection
