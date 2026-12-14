@extends('layouts.admin')
@section('content')
<div class="top"><h1>Profile, contact and CV</h1></div>
<form class="card" method="post" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
@csrf @method('put')
<h2>Brand and professional profile</h2>
<div class="grid"><div class="field"><label>Brand name</label><input name="brand" value="{{ old('brand',$settings['brand'] ?? '') }}" required>@error('brand')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>Full professional name</label><input name="full_name" value="{{ old('full_name',$settings['full_name'] ?? '') }}" required>@error('full_name')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>Professional headline</label><input name="headline" value="{{ old('headline',$settings['headline'] ?? '') }}" required>@error('headline')<div class="error">{{ $message }}</div>@enderror</div></div>
<div class="field"><label>Hero title</label><input name="hero_title" value="{{ old('hero_title',$settings['hero_title'] ?? '') }}" required></div>
<div class="field"><label>Hero introduction</label><textarea name="hero_intro" required>{{ old('hero_intro',$settings['hero_intro'] ?? '') }}</textarea></div>
<div class="field"><label>About / professional biography</label><textarea name="about" style="min-height:220px" required>{{ old('about',$settings['about'] ?? '') }}</textarea></div>
<div class="field"><label><input type="checkbox" style="width:auto" name="availability" value="1" @checked(($settings['availability'] ?? '0')==='1')> Show availability indicator</label></div>
<h2>Contact and social links</h2>
<div class="grid"><div class="field"><label>Location</label><input name="location" value="{{ old('location',$settings['location'] ?? '') }}" required></div><div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$settings['email'] ?? '') }}" required></div><div class="field"><label>Phone</label><input name="phone" value="{{ old('phone',$settings['phone'] ?? '') }}" required></div><div class="field"><label>WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp',$settings['whatsapp'] ?? '') }}"></div><div class="field"><label>LinkedIn URL</label><input type="url" name="linkedin" value="{{ old('linkedin',$settings['linkedin'] ?? '') }}">@error('linkedin')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>GitHub URL</label><input type="url" name="github" value="{{ old('github',$settings['github'] ?? '') }}">@error('github')<div class="error">{{ $message }}</div>@enderror</div></div>
<h2>Files</h2>
<div class="grid"><div class="field"><label>Profile photograph</label><input type="file" name="profile_photo" accept="image/*">@if($settings['profile_photo'] ?? false)<p>Current photo is uploaded.</p>@endif @error('profile_photo')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>CV PDF</label><input type="file" name="cv_file" accept="application/pdf">@if($settings['cv_path'] ?? false)<p>Current CV is uploaded. <a href="{{ route('cv.download') }}" target="_blank">Preview download</a></p>@endif @error('cv_file')<div class="error">{{ $message }}</div>@enderror</div></div>
<h2>Change admin password</h2>
<div class="grid"><div class="field"><label>Current password</label><input type="password" name="current_password">@error('current_password')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>New password</label><input type="password" name="new_password">@error('new_password')<div class="error">{{ $message }}</div>@enderror</div><div class="field"><label>Confirm new password</label><input type="password" name="new_password_confirmation"></div></div>
<button class="btn" type="submit">Save profile</button>
</form>
@endsection
