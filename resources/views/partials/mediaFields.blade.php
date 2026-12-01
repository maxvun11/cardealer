<div class="form-group">
    <label for="brochureLink">Brochure Link:</label>
    <input type="url" id="brochureLink" name="brochureLink" value="{{ old('brochureLink', $category?->brochureLink) }}" maxlength="191" required>
</div>
<div class="form-group">
    <label for="imageURL">Image URL:</label>
    <input type="url" id="imageURL" name="imageURL" value="{{ old('imageURL', $category?->imageURL) }}" maxlength="191" required>
</div>
