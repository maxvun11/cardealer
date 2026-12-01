<div class="form-group">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" maxlength="191" required>
</div>
<div class="form-group">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" maxlength="191" required>
</div>
<div class="form-group">
    <label for="date">Date:</label>
    <input type="date" id="date" name="date" value="{{ old('date') }}" min="{{ today()->addDay()->toDateString() }}" required>
</div>
<div class="form-group">
    <label for="time">Time:</label>
    <input type="time" id="time" name="time" value="{{ old('time') }}" required>
</div>
