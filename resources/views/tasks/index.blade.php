<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>

<h1>Todo List</h1>

<h2>Add New Task</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <div>
        <label>Title</label><br>
        <input type="text" name="title">
    </div>

    <br>

    <div>
        <label>Description</label><br>
        <textarea name="description"></textarea>
    </div>

    <br>

    <button type="submit">Add Task</button>
</form>

<hr>

@foreach($tasks as $task)


<div>
    <h3>{{ $task->title }}</h3>
    <p>{{ $task->description }}</p>

    @if($task->completed)
        <span style="color: green;">✅ انجام شده</span>
    @else
        <span style="color: red;">❌ انجام نشده</span>
    @endif

    <form action="{{ route('tasks.complete', $task->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <button type="submit">
            علامت‌گذاری به عنوان انجام شده
        </button>
    </form>

    <hr>
</div>

@endforeach

</body>
</html>