<div class="card-body">
    <div class="form-grid">
        <div class="field">
            <label for="name">اسم القسم</label>
            <input id="name" type="text" name="name" value="{{ old('name', $class->name) }}" required placeholder="القسم أ" class="@error('name') has-error @enderror">
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="level">المستوى</label>
            <select id="level" name="level" required class="@error('level') has-error @enderror">
                @foreach (config('school.levels') as $level)
                    <option value="{{ $level }}" @selected(old('level', $class->level) === $level)>{{ $level }}</option>
                @endforeach
            </select>
            @error('level')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="teacher_id">الأستاذ المسؤول</label>
            <select id="teacher_id" name="teacher_id">
                <option value="">غير مسند</option>
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" @selected((int) old('teacher_id', $class->teacher_id) === $teacher->id)>{{ $teacher->name }}</option>
                @endforeach
            </select>
            <span class="hint">الأستاذ يرى فقط الأقسام المسندة إليه.</span>
        </div>

        <div class="field">
            <label for="room">القاعة</label>
            <input id="room" type="text" name="room" value="{{ old('room', $class->room) }}" placeholder="قاعة 3">
        </div>

        <div class="field">
            <label for="capacity">الطاقة الاستيعابية</label>
            <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $class->capacity ?? 30) }}" min="1" max="60" required class="ltr">
        </div>
    </div>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('classes.index') }}">إلغاء</a>
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
</div>
