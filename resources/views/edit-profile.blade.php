<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
  <form action="/profile/edit" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}">
    </div>

    <div>
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
    </div>

    <div>
        <label>Address</label>
        <input type="text" name="address" value="{{ old('address', $user->address) }}">
    </div>

    <div>
        <label>Gender</label>
        <select name="gender">
            <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
        </select>
    </div>

    <div>
        <label>Profile Image</label>
        <input type="file" name="image">
        @if($user->image)
            <p>Current image:</p>
            <img src="{{ asset($user->image) }}" alt="Profile Image" style="width:100px; height:100px; object-fit:cover;">
        @endif
    </div>

    <button type="submit">Update Profile</button>
  </form>

</body>
</html>