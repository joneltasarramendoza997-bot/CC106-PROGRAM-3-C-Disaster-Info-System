<label for="title">Announcement title</label>
<input id="title" name="title" type="text" value="{{ old('title', $record->title) }}" maxlength="120" required>

<label for="body">Message</label>
<textarea id="body" name="body" rows="6" maxlength="4000" required>{{ old('body', $record->body) }}</textarea>

<label for="posted_by">Posted by</label>
<input id="posted_by" name="posted_by" type="text" value="{{ old('posted_by', $record->posted_by) }}" maxlength="120" required>
