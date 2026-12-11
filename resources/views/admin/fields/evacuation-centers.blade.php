<label for="name">Center name</label>
<input id="name" name="name" type="text" value="{{ old('name', $record->name) }}" maxlength="120" required>

<label for="address">Address</label>
<input id="address" name="address" type="text" value="{{ old('address', $record->address) }}" maxlength="255" required>

<label for="landmark">Nearby landmark <span class="muted">(optional)</span></label>
<input id="landmark" name="landmark" type="text" value="{{ old('landmark', $record->landmark) }}" maxlength="255">

<label for="capacity">Estimated capacity in households <span class="muted">(optional)</span></label>
<input id="capacity" name="capacity" type="number" value="{{ old('capacity', $record->capacity) }}" min="1" max="999999">
