@extends('layouts.admin')

@section('title', 'Edit ' . $currentSection['name'] . ' · Pages Content Manager')
@section('page_title', 'Edit Page Content')

@section('content')
@php
    $groupLabels = [
        'hero' => ['label' => 'Hero Section', 'icon' => 'fa-solid fa-star'],
        'story' => ['label' => 'Story & Introduction', 'icon' => 'fa-solid fa-book-open'],
        'stat' => ['label' => 'Key Numbers & Stats', 'icon' => 'fa-solid fa-chart-simple'],
        'vmv' => ['label' => 'Vision & Mission', 'icon' => 'fa-solid fa-compass'],
        'vision' => ['label' => 'Vision', 'icon' => 'fa-solid fa-eye'],
        'mission' => ['label' => 'Mission', 'icon' => 'fa-solid fa-bullseye'],
        'philosophy' => ['label' => 'Philosophy & Approach', 'icon' => 'fa-solid fa-lightbulb'],
        'campus' => ['label' => 'Campus Showcase', 'icon' => 'fa-solid fa-school'],
        'cta' => ['label' => 'Call to Action Banner', 'icon' => 'fa-solid fa-bullhorn'],
        'panchakosha' => ['label' => 'Panchakosha Vikas Header', 'icon' => 'fa-solid fa-certificate'],
        'facilities' => ['label' => 'Facilities & Spaces', 'icon' => 'fa-solid fa-building'],
        'exp' => ['label' => 'Journeys Section Header', 'icon' => 'fa-solid fa-palette'],
        'openings' => ['label' => 'Job Openings Header', 'icon' => 'fa-solid fa-briefcase'],
        'form' => ['label' => 'Application Form', 'icon' => 'fa-solid fa-file-pen'],
        'perk' => ['label' => 'Highlight Cards', 'icon' => 'fa-solid fa-award'],
        'new_building' => ['label' => 'Upcoming New Building', 'icon' => 'fa-solid fa-building-flag'],
        'pdfs' => ['label' => 'PDF Documents', 'icon' => 'fa-solid fa-file-pdf'],
        'other' => ['label' => 'Additional Details', 'icon' => 'fa-solid fa-align-left'],
    ];

    $resolveGroupKey = function (string $fKey, array $fConfig): string {
        if (($fConfig['type'] ?? '') === 'pdf') {
            return 'pdfs';
        }

        // Remove page prefix (first segment before _)
        $parts = explode('_', $fKey);
        if (count($parts) >= 2) {
            array_shift($parts);
        }

        // Special friendly mappings
        $rest = implode('_', $parts);
        if (str_starts_with($rest, 'fac_img')) {
            return 'facilities';
        }
        if (str_starts_with($rest, 'new_building')) {
            return 'new_building';
        }
        if (str_starts_with($rest, 'play_image') || str_starts_with($rest, 'play_facilities')) {
            return 'facilities';
        }
        if (str_starts_with($rest, 'classroom_image')) {
            return 'facilities';
        }
        if (str_starts_with($rest, 'building_image')) {
            return 'new_building';
        }
        if (str_starts_with($rest, 'hr_email')) {
            return 'perk_3';
        }

        // Match numbered groups like kosha_1, exp_2, pillar_3, perk_1, card_2
        if (count($parts) >= 2 && is_numeric($parts[1])) {
            return $parts[0] . '_' . $parts[1];
        }

        return $parts[0] !== '' ? $parts[0] : 'other';
    };

    $resolveGroupMeta = function (string $groupKey) use ($groupLabels): array {
        if (isset($groupLabels[$groupKey])) {
            return $groupLabels[$groupKey];
        }

        if (preg_match('/^([a-z]+)_(\d+)$/', $groupKey, $m)) {
            $nice = match ($m[1]) {
                'kosha' => 'Kosha Card ' . $m[2],
                'exp' => 'Journey Card ' . $m[2],
                'pillar' => 'Pillar Card ' . $m[2],
                'perk' => 'Highlight Card ' . $m[2],
                'card' => 'Card ' . $m[2],
                default => ucfirst($m[1]) . ' ' . $m[2],
            };
            $icon = match ($m[1]) {
                'kosha' => 'fa-solid fa-seedling',
                'exp' => 'fa-solid fa-palette',
                'pillar' => 'fa-solid fa-shield-heart',
                'perk' => 'fa-solid fa-award',
                default => 'fa-solid fa-layer-group',
            };

            return ['label' => $nice, 'icon' => $icon];
        }

        return ['label' => ucwords(str_replace('_', ' ', $groupKey)), 'icon' => 'fa-solid fa-layer-group'];
    };

    $sectionsGrouped = [];
    foreach ($currentSection['fields'] as $fKey => $fConfig) {
        $gKey = $resolveGroupKey($fKey, $fConfig);
        if (! isset($sectionsGrouped[$gKey])) {
            $sectionsGrouped[$gKey] = [
                'meta' => $resolveGroupMeta($gKey),
                'texts' => [],
                'images' => [],
                'pdfs' => [],
            ];
        }

        if (($fConfig['type'] ?? '') === 'pdf') {
            $sectionsGrouped[$gKey]['pdfs'][$fKey] = $fConfig;
        } elseif (($fConfig['type'] ?? '') === 'image' || str_contains($fKey, '_image')) {
            $sectionsGrouped[$gKey]['images'][$fKey] = $fConfig;
        } else {
            $sectionsGrouped[$gKey]['texts'][$fKey] = $fConfig;
        }
    }

    $groupedPages = [];
    foreach ($sections as $k => $s) {
        $groupedPages[$s['category']][$k] = $s;
    }
@endphp

<style>
.pe-wrap {
    max-width: 1140px;
    margin: 0 auto;
    padding-bottom: 90px;
}
.pe-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 15px 20px;
    margin-bottom: 14px;
}
.pe-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.pe-back-btn {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    color: #083B7A;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.pe-back-btn:hover {
    background: #083B7A;
    border-color: #083B7A;
    color: #FFFFFF;
}
.pe-page-title {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 800;
    color: #083B7A;
    line-height: 1.25;
}
.pe-page-url {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: #64748B;
    text-decoration: none;
    margin-top: 2px;
}
.pe-page-url:hover {
    color: #F37021;
}
.pe-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.pe-switcher {
    padding: 8px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 0.84rem;
    font-weight: 600;
    min-width: 210px;
    cursor: pointer;
}
.pe-btn {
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
.pe-btn-ghost {
    background: #FFFFFF;
    border-color: #CBD5E1;
    color: #334155;
}
.pe-btn-ghost:hover {
    border-color: #083B7A;
    color: #083B7A;
    background: #F8FAFC;
}
.pe-btn-primary {
    background: #F37021;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(243, 112, 33, 0.25);
}
.pe-btn-primary:hover {
    background: #DC5F16;
    color: #FFFFFF;
}

/* Quick Jump Pills */
.pe-jump-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 16px;
}
.pe-jump-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #475569;
    font-size: 0.76rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.15s ease;
}
.pe-jump-pill:hover {
    border-color: #083B7A;
    color: #083B7A;
    background: #EEF6FC;
}

/* Section Card (Text + Its Image Together) */
.pe-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 16px;
    scroll-margin-top: 84px;
}
.pe-card-title {
    margin: 0 0 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid #F1F5F9;
    font-size: 0.98rem;
    font-weight: 800;
    color: #083B7A;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pe-card-title i {
    color: #F37021;
}
.pe-card-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    gap: 20px;
    align-items: start;
}
.pe-card-layout.no-side {
    grid-template-columns: 1fr;
}
.pe-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
.pe-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-bottom: 12px;
}
.pe-field:last-child {
    margin-bottom: 0;
}
.pe-grid-2 .pe-field {
    margin-bottom: 0;
}
.pe-label {
    font-size: 0.79rem;
    font-weight: 700;
    color: #334155;
}
.pe-input,
.pe-textarea {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    font-size: 0.87rem;
    color: #0F172A;
    background: #FFFFFF;
    box-sizing: border-box;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.pe-input:focus,
.pe-textarea:focus {
    outline: none;
    border-color: #083B7A;
    box-shadow: 0 0 0 3px rgba(8, 59, 122, 0.08);
}
.pe-textarea {
    resize: vertical;
    min-height: 76px;
    line-height: 1.5;
}

/* Inline Image Box right next to its heading's fields */
.pe-side-images {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.pe-img-box {
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 10px;
    background: #F8FAFC;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.pe-img-preview {
    width: 100%;
    aspect-ratio: 16 / 10;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
}
.pe-img-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.pe-img-label {
    font-size: 0.78rem;
    font-weight: 700;
    color: #083B7A;
}
.pe-img-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.pe-upload-label {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 11px;
    border-radius: 7px;
    background: #083B7A;
    color: #FFFFFF;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
    flex: 1;
    justify-content: center;
}
.pe-upload-label input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}
.pe-remove-btn {
    padding: 6px 10px;
    border-radius: 7px;
    border: 1px solid #FECACA;
    background: #FEF2F2;
    color: #DC2626;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
}
.pe-remove-btn:disabled {
    opacity: 0.65;
    cursor: default;
}
.pe-path-details summary {
    font-size: 0.72rem;
    color: #64748B;
    cursor: pointer;
    user-select: none;
}
.pe-path-details input {
    margin-top: 5px;
    font-size: 0.75rem;
    padding: 6px 8px;
}

/* Sticky Save Footer */
.pe-savebar {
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
.pe-savebar-note {
    margin-right: auto;
    font-size: 0.8rem;
    color: #64748B;
    padding-left: 250px;
}
@media (max-width: 991px) {
    .pe-card-layout,
    .pe-grid-2 {
        grid-template-columns: 1fr;
    }
    .pe-savebar-note {
        padding-left: 0;
        display: none;
    }
    .pe-switcher {
        min-width: 0;
        width: 100%;
    }
}
</style>

<div class="pe-wrap">
    <!-- Single Clean Top Bar -->
    <div class="pe-topbar">
        <div class="pe-topbar-left">
            <a href="{{ route('admin.pages.index') }}" class="pe-back-btn" title="Back to All Pages">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="pe-page-title">{{ $currentSection['name'] }}</h1>
                <a href="{{ url($currentSection['url']) }}" target="_blank" class="pe-page-url">
                    <i class="fa-solid fa-globe"></i>
                    <span>{{ $currentSection['url'] }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                </a>
            </div>
        </div>

        <div class="pe-topbar-right">
            <select class="pe-switcher" aria-label="Switch page" onchange="if(this.value) window.location.href=this.value;">
                @foreach($groupedPages as $category => $items)
                    <optgroup label="{{ $category }}">
                        @foreach($items as $k => $item)
                            <option value="{{ route('admin.pages.edit', ['section' => $k]) }}" {{ $selectedKey === $k ? 'selected' : '' }}>
                                {{ $item['name'] }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>

            <a href="{{ route('admin.seo.index', ['page' => $currentSection['seo_key'] ?? 'home']) }}" class="pe-btn pe-btn-ghost">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>SEO</span>
            </a>

            <button type="submit" form="pageContentForm" class="pe-btn pe-btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Save</span>
            </button>
        </div>
    </div>

    <!-- Quick Jump Navigation Pills -->
    @if(count($sectionsGrouped) > 1)
    <div class="pe-jump-bar" aria-label="Jump to section">
        @foreach($sectionsGrouped as $gKey => $group)
            <a href="#pe-sec-{{ $gKey }}" class="pe-jump-pill">
                <i class="{{ $group['meta']['icon'] }}" style="font-size: 10px; color: #F37021;"></i>
                <span>{{ $group['meta']['label'] }}</span>
            </a>
        @endforeach
    </div>
    @endif

    <form action="{{ route('admin.pages.update', ['section' => $selectedKey]) }}" method="POST" id="pageContentForm" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" name="section_key" value="{{ $selectedKey }}">

        @foreach($sectionsGrouped as $gKey => $group)
            @php
                $hasTexts = count($group['texts']) > 0;
                $hasImages = count($group['images']) > 0;
                $hasPdfs = count($group['pdfs']) > 0;
                $singles = array_filter($group['texts'], fn ($c) => ($c['type'] ?? '') !== 'textarea');
                $textareas = array_filter($group['texts'], fn ($c) => ($c['type'] ?? '') === 'textarea');
            @endphp

            <section class="pe-card" id="pe-sec-{{ $gKey }}">
                <h2 class="pe-card-title">
                    <i class="{{ $group['meta']['icon'] }}"></i>
                    <span>{{ $group['meta']['label'] }}</span>
                </h2>

                @if($hasPdfs)
                    <div class="pe-grid-2">
                        @foreach($group['pdfs'] as $fKey => $fConfig)
                            <div class="pe-img-box">
                                <div class="pe-img-label">{{ $fConfig['label'] }}</div>
                                <input type="hidden" name="{{ $fKey }}_remove" id="{{ $fKey }}_remove" value="0">
                                <input type="file"
                                       name="{{ $fKey }}_file"
                                       id="{{ $fKey }}_file"
                                       accept="application/pdf,.pdf"
                                       class="pe-input"
                                       style="font-size: 0.8rem;"
                                       onchange="document.getElementById('{{ $fKey }}_remove').value='0';">
                                <div class="pe-img-actions">
                                    @if(!empty($fConfig['value']))
                                        <a href="{{ asset($fConfig['value']) }}" target="_blank" class="pe-btn pe-btn-ghost" style="padding: 5px 10px; font-size: 0.75rem;">
                                            <i class="fa-solid fa-eye"></i> View PDF
                                        </a>
                                        <button type="button"
                                                class="pe-remove-btn"
                                                onclick="document.getElementById('{{ $fKey }}_remove').value='1';document.getElementById('{{ $fKey }}_file').value='';this.textContent='Removed';this.disabled=true;">
                                            <i class="fa-solid fa-trash-can"></i> Remove
                                        </button>
                                    @else
                                        <span style="font-size: 0.75rem; color: #64748B;">No PDF uploaded yet.</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="pe-card-layout {{ ($hasTexts && $hasImages) ? '' : 'no-side' }}">
                        @if($hasTexts)
                            <div>
                                @if(count($singles) > 0)
                                    <div class="pe-grid-2" style="margin-bottom: {{ count($textareas) > 0 ? '12px' : '0' }};">
                                        @foreach($singles as $fKey => $fConfig)
                                            <div class="pe-field">
                                                <label for="{{ $fKey }}" class="pe-label">{{ $fConfig['label'] }}</label>
                                                <input type="text"
                                                       name="{{ $fKey }}"
                                                       id="{{ $fKey }}"
                                                       value="{{ old($fKey, $fConfig['value']) }}"
                                                       class="pe-input">
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @foreach($textareas as $fKey => $fConfig)
                                    <div class="pe-field">
                                        <label for="{{ $fKey }}" class="pe-label">{{ $fConfig['label'] }}</label>
                                        <textarea name="{{ $fKey }}"
                                                  id="{{ $fKey }}"
                                                  rows="3"
                                                  class="pe-textarea">{{ old($fKey, $fConfig['value']) }}</textarea>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($hasImages)
                            <div class="{{ $hasTexts ? 'pe-side-images' : 'pe-grid-2' }}">
                                @foreach($group['images'] as $fKey => $fConfig)
                                    <div class="pe-img-box">
                                        <div class="pe-img-preview">
                                            <img src="{{ asset($fConfig['value']) }}"
                                                 alt="{{ $fConfig['label'] }}"
                                                 id="preview_{{ $fKey }}"
                                                 onerror="this.onerror=null;this.src='{{ asset('assets/images/logo.png') }}';">
                                        </div>
                                        <div class="pe-img-label">{{ $fConfig['label'] }}</div>
                                        <div class="pe-img-actions">
                                            <label class="pe-upload-label">
                                                <i class="fa-solid fa-upload"></i>
                                                <span>Upload Image</span>
                                                <input type="file"
                                                       name="{{ $fKey }}_file"
                                                       id="{{ $fKey }}_file"
                                                       accept="image/*"
                                                       onchange="const rem=document.getElementById('{{ $fKey }}_remove');if(rem)rem.value='0';if(this.files[0]){const r=new FileReader();r.onload=(e)=>{document.getElementById('preview_{{ $fKey }}').src=e.target.result;};r.readAsDataURL(this.files[0]);}">
                                            </label>
                                            <button type="button"
                                                    class="pe-remove-btn"
                                                    onclick="const r=document.getElementById('{{ $fKey }}_remove');const i=document.getElementById('{{ $fKey }}');const f=document.getElementById('{{ $fKey }}_file');const p=document.getElementById('preview_{{ $fKey }}');if(r)r.value='1';if(i)i.value='';if(f)f.value='';if(p)p.src='{{ asset('assets/images/logo.png') }}';this.textContent='Removed';this.disabled=true;">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="{{ $fKey }}_remove" id="{{ $fKey }}_remove" value="0">
                                        <details class="pe-path-details">
                                            <summary>Image path</summary>
                                            <input type="text"
                                                   name="{{ $fKey }}"
                                                   id="{{ $fKey }}"
                                                   value="{{ old($fKey, $fConfig['value']) }}"
                                                   class="pe-input"
                                                   placeholder="assets/images/filename.jpg">
                                        </details>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        @endforeach
    </form>
</div>

<!-- Sticky Bottom Save Bar -->
<div class="pe-savebar">
    <span class="pe-savebar-note">
        <i class="fa-solid fa-circle-info text-orange me-1"></i> Click Save to update the live website immediately.
    </span>
    <a href="{{ route('admin.pages.index') }}" class="pe-btn pe-btn-ghost">Cancel</a>
    <button type="submit" form="pageContentForm" class="pe-btn pe-btn-primary">
        <i class="fa-solid fa-floppy-disk"></i>
        <span>Save Changes</span>
    </button>
</div>
@endsection
