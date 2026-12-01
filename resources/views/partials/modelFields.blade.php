<div class="form-group">
    <label for="model">Model:</label>
    <input type="text" id="model" name="model" value="{{ old('model', $carModel?->modelName) }}" maxlength="191" required>
</div>
<div class="form-group">
    <label for="modelDesc">Model Description:</label>
    <input type="text" id="modelDesc" name="modelDesc" value="{{ old('modelDesc', $carModel?->description) }}" maxlength="191" required>
</div>
<div class="form-group">
    <input type="text" name="modelDesc2" value="{{ old('modelDesc2', $carModel?->description2) }}" maxlength="191" aria-label="Model description line 2">
</div>
<div class="form-group">
    <input type="text" name="modelDesc3" value="{{ old('modelDesc3', $carModel?->description3) }}" maxlength="191" aria-label="Model description line 3">
</div>
