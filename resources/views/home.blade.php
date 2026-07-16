<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
@include('app') 
    <div style="max-width: 420px; margin: 40px auto; padding: 24px; border: 1px solid #ddd; border-radius: 8px; font-family: Arial, sans-serif;">
        {{-- <h4>Welcome, {{$username}}</h4> --}}
    <div style="text-align: center;">
        <h2>Sign Up</h2>
        <p>Create your account below.</p>

    </div>
    @if (@isset($error))
              <span class="text-center">{{ $error }}</span>
    @endif
        <form action="/register" method="POST" class="card-body">
            @csrf
            <div style="margin-bottom: 12px;">
                <label for="firstname" style="display: block; margin-bottom: 6px;">First Name</label>
                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter first name"
                 value="{{ old('firstname') }}" style="width: 100%; padding: 8px;">
            </div>
            @if ($errors->get('firstname'))
                <span class="text-danger">{{$errors->first('firstname')}}</span>
            @endif
            
            <div style="margin-bottom: 12px;">
                <label for="lastname" style="display: block; margin-bottom: 6px;">Last Name</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter last name"
                 value="{{ old('lastname') }}" style="width: 100%; padding: 8px;">
            </div>
            @if ($errors->get('lastname'))
                <span class="text-danger">{{$errors->first('lastname')}}</span>
            @endif
            <div style="margin-bottom: 12px;">
                <label for="email" style="display: block; margin-bottom: 6px;">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email"
                 value="{{ old('email') }}" style="width: 100%; padding: 8px;">
            </div>
            @if ($errors->get('email'))
                <span class="text-danger">{{$errors->first('email')}}</span>
            @endif

            <div style="margin-bottom: 16px;">
                <label for="password" style="display: block; margin-bottom: 6px;">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password"
                 value="{{ old('password') }}" style="width: 100%; padding: 8px;">
            </div>
            @if ($errors->get('password'))
                <span class="text-danger">{{$errors->first('password')}}</span>
            @endif

            <button type="submit" style="width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer;">Sign Up</button>
        </form>
    </div>
</body>
</html>