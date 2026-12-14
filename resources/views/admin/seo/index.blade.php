@extends('layouts.admin')

@section('title', 'SEO & Meta · ' . $currentPage['name'])
@section('page_title', 'SEO & Meta Management')

@section('content')
<style>
.se-wrap {
    max-width: 960px;
    margin: 0 auto;
    padding-bottom: 90px;
}
.se-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 15px 20px;
    margin-bottom: 18px;
}
.se-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.se-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #EEF6FC;
    color: #083B7A;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.se-page-title {
    margin: 0;
    font-size: 1.18rem;
    font-weight: 800;
    color: #083B7A;
    line-height: 1.25;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.se-status-badge {
    font-size: 0.7rem;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 999px;
}
.se-status-custom {
    background: #DCFCE7;
    color: #166534;
}
.se-status-default {
    background: #F1F5F9;
    color: #64748B;
}
.se-page-url {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: #64748B;
    text-decoration: none;
    margin-top: 2px;
}
.se-page-url:hover {
    color: #F37021;
}
.se-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.se-switcher {
    padding: 8px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 0.84rem;
    font-weight: 600;
    min-width: 220px;
    cursor: pointer;
}
.se-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 9px;
    font-size: 0.84rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.se-btn-ghost {
    background: #FFFFFF;
    border-color: #CBD5E1;
    color: #334155;
}
.se-btn-ghost:hover {
    border-color: #083B7A;
    color: #083B7A;
    background: #F8FAFC;
}
.se-btn-primary {
    background: #F37021;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(243, 112, 33, 0.25);
}
.se-btn-primary:hover {
    background: #DC5F16;
    color: #FFFFFF;
}

/* Cards */
.se-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 16px;
}
.se-card-title {
    margin: 0 0 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #F1F5F9;
    font-size: 0.94rem;
    font-weight: 800;
    color: #083B7A;
    display: flex;
    align-items: center;
    gap: 8px;
}
.se-card-title i {
    color: #F37021;
}

/* Google Preview Box */
.se-serp-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 16px 18px;
}
.se-serp-site {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.se-serp-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #083B7A;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.se-serp-name {
    font-size: 13px;
    font-weight: 600;
    color: #202124;
    line-height: 1.2;
}
.se-serp-url {
    font-size: 12px;
    color: #4D5156;
    word-break: break-all;
}
.se-serp-title {
    margin: 0 0 4px;
    font-size: 18px;
    font-weight: 500;
    color: #1A0DAB;
    line-height: 1.3;
}
.se-serp-desc {
    margin: 0;
    font-size: 13.5px;
    color: #4D5156;
    line-height: 1.48;
}

/* Form Fields */
.se-field {
    margin-bottom: 16px;
}
.se-field:last-child {
    margin-bottom: 0;
}
.se-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
}
.se-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #334155;
    margin: 0;
}
.se-counter {
    font-size: 0.74rem;
    font-weight: 700;
    color: #64748B;
}
.se-input,
.se-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    font-size: 0.88rem;
    color: #0F172A;
    background: #FFFFFF;
    box-sizing: border-box;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.se-input:focus,
.se-textarea:focus {
    outline: none;
    border-color: #083B7A;
    box-shadow: 0 0 0 3px rgba(8, 59, 122, 0.08);
}
.se-textarea {
    resize: vertical;
    line-height: 1.5;
}
.se-hint {
    display: block;
    font-size: 0.75rem;
    color: #64748B;
    margin-top: 5px;
}
.se-error {
    display: block;
    font-size: 0.76rem;
    color: #DC2626;
    margin-top: 4px;
}

/* Sticky Save Footer */
.se-savebar {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 90;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(8px);
    border-top: 1px solid #E2E8F0;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    box-shadow: 0 -4px 20px rgba(15, 23, 42, 0.06);
}
.se-savebar-note {
    margin-right: auto;
    font-size: 0.8rem;
    color: #64748B;
    padding-left: 250px;
}
@media (max-width: 991px) {
    .se-savebar-note {
        padding-left: 0;
        display: none;
    }
    .se-switcher {
        min-width: 0;
        width: 100%;
    }
}
</style>

<div class="se-wrap">
    <!-- Clean Top Bar -->
    <div class="se-topbar">
        <div class="se-topbar-left">
            <div class="se-icon-box">
                <i class="{{ $currentPage['icon'] }}"></i>
            </div>
            <div>
                <h1 class="se-page-title">
                    <span>{{ $currentPage['name'] }} SEO</span>
                    @if($currentPage['is_customized'])
                        <span class="se-status-badge se-status-custom">Custom</span>
                    @else
                        <span class="se-status-badge se-status-default">Default</span>
                    @endif
                </h1>
                <a href="{{ url($currentPage['url']) }}" target="_blank" class="se-page-url">
                    <i class="fa-solid fa-globe"></i>
                    <span>{{ $currentPage['url'] }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                </a>
            </div>
        </div>

        <div class="se-topbar-right">
            <select class="se-switcher" aria-label="Select page for SEO" onchange="if(this.value) window.location.href=this.value;">
                @foreach($pages as $key => $page)
                    <option value="{{ route('admin.seo.index', ['page' => $key]) }}" {{ $selectedKey === $key ? 'selected' : '' }}>
                        {{ $page['name'] }} {{ $page['is_customized'] ? '✓' : '' }}
                    </option>
                @endforeach
            </select>

            <button type="submit" form="seoEditorForm" class="se-btn se-btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Save</span>
            </button>
        </div>
    </div>

    <!-- Live Google Preview Card -->
    <div class="se-card">
        <h2 class="se-card-title">
            <i class="fa-brands fa-google"></i>
            <span>Google Search Preview</span>
        </h2>
        <div class="se-serp-box">
            <div class="se-serp-site">
                <div class="se-serp-avatar">A</div>
                <div>
                    <div class="se-serp-name">Advaita School of Excellence</div>
                    <div class="se-serp-url" id="serpUrlPreview">{{ url($currentPage['url']) }}</div>
                </div>
            </div>
            <h3 id="serpTitlePreview" class="se-serp-title">{{ $currentPage['title'] }}</h3>
            <p id="serpDescPreview" class="se-serp-desc">{{ $currentPage['description'] }}</p>
        </div>
    </div>

    <!-- SEO Form Card -->
    <div class="se-card">
        <h2 class="se-card-title">
            <i class="fa-solid fa-magnifying-glass-chart"></i>
            <span>Meta Details</span>
        </h2>

        <form action="{{ route('admin.seo.update') }}" method="POST" id="seoEditorForm">
            @csrf
            @method('PATCH')
            <input type="hidden" name="page_key" value="{{ $selectedKey }}">

            <div class="se-field">
                <div class="se-label-row">
                    <label for="seoUrlInput" class="se-label">Page URL / Slug</label>
                    @if($selectedKey === 'home')
                        <span class="se-counter">Fixed</span>
                    @endif
                </div>
                <div style="display: flex; align-items: stretch;">
                    <span style="display: inline-flex; align-items: center; padding: 0 12px; background: #F1F5F9; border: 1px solid #CBD5E1; border-right: 0; border-radius: 9px 0 0 9px; font-size: 0.82rem; color: #475569; white-space: nowrap;">
                        {{ rtrim(url('/'), '/') }}
                    </span>
                    <input type="text"
                           name="url"
                           id="seoUrlInput"
                           value="{{ old('url', $currentPage['url']) }}"
                           {{ $selectedKey === 'home' ? 'readonly' : '' }}
                           maxlength="255"
                           placeholder="/about-us"
                           class="se-input"
                           style="border-radius: 0 9px 9px 0; {{ $selectedKey === 'home' ? 'background: #F8FAFC; color: #64748B;' : '' }}"
                           oninput="updateSerpPreview()">
                </div>
                <span class="se-hint">
                    {{ $selectedKey === 'home' ? 'Homepage URL stays /.' : 'Use lowercase letters, numbers, hyphens (-), and slashes (/). Example: /our-story' }}
                </span>
                @error('url')
                    <span class="se-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="se-field">
                <div class="se-label-row">
                    <label for="seoTitleInput" class="se-label">Page Title <span style="color: #DC2626;">*</span></label>
                    <span class="se-counter"><span id="titleChars">{{ strlen($currentPage['title']) }}</span> / 60</span>
                </div>
                <input type="text"
                       name="title"
                       id="seoTitleInput"
                       value="{{ old('title', $currentPage['title']) }}"
                       required
                       maxlength="255"
                       placeholder="Enter page meta title..."
                       class="se-input"
                       oninput="updateSerpPreview()">
                <span class="se-hint">Recommended: 50–60 characters for best Google display.</span>
                @error('title')
                    <span class="se-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="se-field">
                <div class="se-label-row">
                    <label for="seoDescInput" class="se-label">Meta Description <span style="color: #DC2626;">*</span></label>
                    <span class="se-counter"><span id="descChars">{{ strlen($currentPage['description']) }}</span> / 160</span>
                </div>
                <textarea name="description"
                          id="seoDescInput"
                          rows="3"
                          required
                          maxlength="1000"
                          placeholder="Write a clear summary for search engines..."
                          class="se-textarea"
                          oninput="updateSerpPreview()">{{ old('description', $currentPage['description']) }}</textarea>
                <span class="se-hint">Recommended: 150–160 characters.</span>
                @error('description')
                    <span class="se-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="se-field">
                <div class="se-label-row">
                    <label for="seoKeywordsInput" class="se-label">Focus Keywords <span style="font-weight: 500; color: #64748B;">(comma separated)</span></label>
                </div>
                <textarea name="keywords"
                          id="seoKeywordsInput"
                          rows="2"
                          maxlength="1000"
                          placeholder="e.g. CBSE School Parbhani, Best School, Admissions 2027-28"
                          class="se-textarea">{{ old('keywords', $currentPage['keywords']) }}</textarea>
                @error('keywords')
                    <span class="se-error">{{ $message }}</span>
                @enderror
            </div>
        </form>
    </div>
</div>

<!-- Sticky Bottom Save Bar -->
<div class="se-savebar">
    <span class="se-savebar-note">
        <i class="fa-solid fa-circle-info text-orange me-1"></i> Changes apply immediately to search &amp; social previews.
    </span>
    <button type="button"
            class="se-btn se-btn-ghost"
            onclick="resetToDefault(@js($currentPage['default_title']), @js($currentPage['default_description']), @js($currentPage['default_keywords']), @js($currentPage['default_url'] ?? $currentPage['url']))">
        <i class="fa-solid fa-arrow-rotate-left"></i>
        <span>Restore Defaults</span>
    </button>
    <button type="submit" form="seoEditorForm" class="se-btn se-btn-primary">
        <i class="fa-solid fa-floppy-disk"></i>
        <span>Save Changes</span>
    </button>
</div>

<script>
function updateSerpPreview() {
    const titleInput = document.getElementById('seoTitleInput');
    const descInput = document.getElementById('seoDescInput');
    const urlInput = document.getElementById('seoUrlInput');
    const titleLen = titleInput.value.length;
    const descLen = descInput.value.length;

    const titleCharsElem = document.getElementById('titleChars');
    const descCharsElem = document.getElementById('descChars');
    titleCharsElem.textContent = titleLen;
    descCharsElem.textContent = descLen;

    titleCharsElem.style.color = titleLen > 65 ? '#DC2626' : '#64748B';
    descCharsElem.style.color = descLen > 165 ? '#DC2626' : '#64748B';

    document.getElementById('serpTitlePreview').textContent = titleInput.value.trim() || 'No Title Provided';
    document.getElementById('serpDescPreview').textContent = descInput.value.trim() || 'No description provided for search engine snippets.';

    const urlPreview = document.getElementById('serpUrlPreview');
    if (urlPreview && urlInput) {
        const base = @js(rtrim(url('/'), '/'));
        let path = urlInput.value.trim() || '/';
        if (!path.startsWith('/')) {
            path = '/' + path;
        }
        urlPreview.textContent = base + path;
    }
}

function resetToDefault(defTitle, defDesc, defKeywords, defUrl) {
    AppSwal.confirm(
        'Restore Recommended SEO?',
        'This will populate the recommended default URL, meta title, description, and keywords for this page.',
        'Yes, Restore Defaults',
        function() {
            document.getElementById('seoTitleInput').value = defTitle;
            document.getElementById('seoDescInput').value = defDesc;
            document.getElementById('seoKeywordsInput').value = defKeywords;
            const urlInput = document.getElementById('seoUrlInput');
            if (urlInput && !urlInput.readOnly && defUrl) {
                urlInput.value = defUrl;
            }
            updateSerpPreview();
            AppSwal.toast('success', 'Default SEO values restored!');
        },
        'question'
    );
}

document.addEventListener('DOMContentLoaded', updateSerpPreview);
</script>
@endsection
