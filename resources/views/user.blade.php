@if(isset($id))
    <div>User with ID: {{ $id }}</div>
@elseif(isset($name) && isset($email))
    <div>The user name is: {{ $name }} and the email is: {{ $email }}</div>
@else
    <div>hello users</div>
@endif


