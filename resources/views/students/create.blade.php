<form action = "/students" method="POST">
    @csrf


    <input type="name"
        name = "name"
        placeholder ="Student Name">

    <input type="name"
        name = "course"
        placeholder ="Course">
    
    <input type="number"
        name = "age"
        placeholder ="Age">

    <button type="submit">
        add
</button>

<a href ="/students">
    back
</a>
</form>