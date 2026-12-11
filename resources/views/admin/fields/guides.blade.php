<label for="title">Guide title</label>
<input id="title" name="title" type="text" value="{{ old('title', $record->title) }}" maxlength="120" required>

<label for="category">Category</label>
<input id="category" name="category" type="text" value="{{ old('category', $record->category) }}" maxlength="80" required>

<label for="content">Instructions</label>
<textarea id="content" name="content" rows="5" maxlength="4000" required>{{ old('content', $record->content) }}</textarea>

<label for="checklist">Checklist items <span class="muted">(optional)</span></label>
<textarea id="checklist" name="checklist" rows="4" maxlength="2000" aria-describedby="checklist-help">{{ old('checklist', $record->checklist) }}</textarea>
<p class="field-hint" id="checklist-help">Write one item per line.</p>
