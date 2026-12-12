<div class="card-body">
    <div class="form-grid">
        <div class="field span-2">
            <label for="name">الاسم الكامل للتلميذ</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required class="@error('name') has-error @enderror">
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="registration_no">رقم التسجيل</label>
            <input id="registration_no" type="text" name="registration_no" value="{{ old('registration_no', $student->registration_no) }}" required class="ltr @error('registration_no') has-error @enderror">
            @error('registration_no')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="class_id">القسم</label>
            <select id="class_id" name="class_id" required class="@error('class_id') has-error @enderror">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected((int) old('class_id', $student->class_id) === $class->id)>{{ $class->name }} — {{ $class->level }}</option>
                @endforeach
            </select>
            @error('class_id')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="gender">الجنس</label>
            <select id="gender" name="gender" required>
                @foreach (\App\Models\Student::GENDERS as $value => $label)
                    <option value="{{ $value }}" @selected(old('gender', $student->gender) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="birth_date">تاريخ الميلاد</label>
            <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" class="ltr">
        </div>

        <div class="field">
            <label for="guardian_name">اسم ولي الأمر</label>
            <input id="guardian_name" type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" required class="@error('guardian_name') has-error @enderror">
            @error('guardian_name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="guardian_phone">هاتف ولي الأمر</label>
            <input id="guardian_phone" type="tel" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" required placeholder="06XXXXXXXX" class="ltr @error('guardian_phone') has-error @enderror">
            @error('guardian_phone')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="guardian_relation">صفة الولي</label>
            <select id="guardian_relation" name="guardian_relation">
                @foreach (['الأب', 'الأم', 'الوصي'] as $relation)
                    <option value="{{ $relation }}" @selected(old('guardian_relation', $student->guardian_relation) === $relation)>{{ $relation }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="status">الحالة</label>
            <select id="status" name="status" required>
                @foreach (\App\Models\Student::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $student->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field span-2">
            <label for="notes">ملاحظات</label>
            <textarea id="notes" name="notes" placeholder="ملاحظات إدارية أو تربوية (اختياري)">{{ old('notes', $student->notes) }}</textarea>
        </div>
    </div>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('students.index') }}">إلغاء</a>
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
</div>
