<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>

<h2>User Profile</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($user && $user->profile_picture)
    <img src="{{ asset($user->profile_picture) }}" width="150" height="150">
@else
    <p>No profile picture uploaded</p>
@endif

<hr>

<form action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="profile_picture" required>
    <br><br>
    <button type="submit">Upload Profile Picture</button>
</form>

</body>
</html>
