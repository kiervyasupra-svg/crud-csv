<h1 style="margin: 0 auto; text-align: center;"> STUDENT </h1>

<div style="text-align:center;">

    <a href="/students/create">add student</a>
    <br>
    <a href="/students/report/csv">download</a>

</div>

<hr>
<table border="1" cellpadding="10" cellspacing="0"
    style="margin: 0 auto; text-align: center;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Age</th>
        <th>Actions</th>
</tr>
@foreach($students as $student)
    <tr>
        <td>{{$student->id}}</td>
        <td>{{$student->name}}</td>
        <td>{{$student->course}}</td>
        <td>{{$student->age}}</td>
    <td>

    <a href="/students/{{$student->id}}/edit">
        edit 
</a>

<form action="/students/{{$student->id}}" method = "POST" 
    style = "display:inline;">

    @csrf
    @method('DELETE')

    <button type="submit">
        delete
</button>
</form>
</td>
</tr>
@endforeach
</table>