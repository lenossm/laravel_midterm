@php
    /** @var \App\Models\Student $student */
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="full_name">Full Name</label>
        <input id="full_name" name="full_name" class="form-control" value="{{ old('full_name', $student->full_name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $student->email) }}" required>
    </div>
</div>

<div class="row g-3 mt-0">
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="faculty">Faculty</label>
        <input id="faculty" name="faculty" class="form-control" value="{{ old('faculty', $student->faculty) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="portfolio_link">Portfolio Link</label>
        <input id="portfolio_link" name="portfolio_link" class="form-control" value="{{ old('portfolio_link', $student->portfolio_link) }}" placeholder="https://...">
    </div>
</div>

<div class="mb-3 mt-3">
    <label class="form-label fw-semibold" for="short_bio">Short Bio</label>
    <textarea id="short_bio" name="short_bio" class="form-control" rows="4" required>{{ old('short_bio', $student->short_bio) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold" for="skills">Skills</label>
    <textarea id="skills" name="skills" class="form-control" rows="3" required placeholder="e.g., Laravel, JavaScript, SQL">{{ old('skills', $student->skills) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold" for="experience">Experience</label>
    <textarea id="experience" name="experience" class="form-control" rows="5" placeholder="Describe projects, internships, responsibilities...">{{ old('experience', $student->experience) }}</textarea>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="github_link">GitHub Link</label>
        <input id="github_link" name="github_link" class="form-control" value="{{ old('github_link', $student->github_link) }}" placeholder="https://github.com/...">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="linkedin_link">LinkedIn Link</label>
        <input id="linkedin_link" name="linkedin_link" class="form-control" value="{{ old('linkedin_link', $student->linkedin_link) }}" placeholder="https://linkedin.com/in/...">
    </div>
</div>

