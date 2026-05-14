<form action = "/students/{{$student->id}}" method = "POST">
    @csrf
    @method('PUT')

    <input type="text"
        name="name"
        value = "{{$student->name}}">

    <input type="text"
        name="course"
        value = "{{$student->course}}">

    <input type="number"
        name="age"
        value = "{{$student->age}}">

    <button type="submit"> save </button>

</form>