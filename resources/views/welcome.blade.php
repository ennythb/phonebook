@include('app') 
 
<div class="text-danger">You are welcome</div>

 <h4> Welcome to Laravel.</h4>

    <a href="/home" >Go home</a>

    <button>Go home</button>

    <form action="/home" method="get">
        <button type="submit" class="btn btn-primary">Go home</button>
    </form>

{{-- @if, @elseif, @else, @for, @auth, @guest--}}

@if ($login)
    <p>Welcome in! You are a signed in user</p>
@else
    </p>You are not recongnized yet, Kindly sing in</p>
@endif


<ul>
    @foreach ($students as $clients)
        <li>{{$clients}}</li>
    @endforeach
</ul>

