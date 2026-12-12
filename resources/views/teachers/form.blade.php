<div class="card-body">
    <div class="form-grid">
        <div class="field">
            <label for="name">الاسم الكامل</label>
            <input id="name" type="text" name="name" value="{{ old('name', $teacher->name) }}" required class="@error('name') has-error @enderror">
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email', $teacher->email) }}" required class="ltr @error('email') has-error @enderror">
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="phone">الهاتف</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone', $teacher->phone) }}" placeholder="06XXXXXXXX" class="ltr">
        </div>
        <div class="field">
            <label for="role">الدور</label>
            <select id="role" name="role" required>
                @foreach (\App\Models\User::ROLES as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $teacher->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="password">كلمة المرور</label>
            <input id="password" type="password" name="password" class="ltr" @if (! $teacher->exists) required @endif>
            <span class="hint">{{ $teacher->exists ? 'اتركها فارغة للإبقاء على كلمة المرور الحالية.' : '6 أحرف على الأقل.' }}</span>
        </div>
        <div class="field">
            <label>الحالة</label>
            <label class="checkbox">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $teacher->is_active ?? true))>
                الحساب نشط ويستطيع الدخول
            </label>
        </div>
    </div>
</div>
<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('teachers.index') }}">إلغاء</a>
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
</div>
