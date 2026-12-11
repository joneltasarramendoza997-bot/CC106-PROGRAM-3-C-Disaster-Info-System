<label for="name">Office or organization</label>
<input id="name" name="name" type="text" value="{{ old('name', $record->name) }}" maxlength="120" required>

<p class="field-hint">Enter at least one phone number.</p>

<label for="telephone">Telephone</label>
<input id="telephone" name="telephone" type="tel" value="{{ old('telephone', $record->telephone) }}" maxlength="30">

<label for="mobile">Mobile</label>
<input id="mobile" name="mobile" type="tel" value="{{ old('mobile', $record->mobile) }}" maxlength="30">
