<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('/css/index.css')}}">
    <link rel="stylesheet" href="{{asset('/css/sanitize.css')}}">
    <title>ToDo</title>
</head>
<body>
    <header>
        <div class="top">
            <div class="top_todo">
                Todo
            </div>
            @if(session('message'))
            <div class="top_notice">
                {{session('message')}}
            </div>
            @endif
            @if($errors->any())
            <div class="top_danger">
                <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
                </ul>
            </div>
            @endif
        </div>
    </header>
    <main>               
        <form action="/" method="post" class="todo">
            @csrf
            <div class="todo_input">
                    <input type="text" name="todo" class="todo_input_text">
                    <input type="submit" value="作成" class="todo_input_button">
            </div>
        </form>
        <div class="todo_list">
            <div class="todo_list_title">
                    Todo
            </div>
                
            @foreach($lists as $list)
            <div class="todo_list_table">            
                <form  action="/update" class="todo_list_table_update" method="post">
                    @csrf
                    @method('patch')
                    <input class="todo_list_table_update_text" name="todo" value="{{$list->todo}}">
                    <input type="hidden" name="id" value="{{$list->id}}" >
                    <input type="submit" value="更新" class="todo_list_table_update_button">
                </form> 
                <form  action="/delete" class="todo_list_table_delete" method="post">     
                    @csrf
                    @method('delete')
                    <input type="hidden" name="id" value="{{$list->id}}">
                    <input type="submit" value="削除" class="todo_list_table_delete_button">     
                </form>
            </div>
            @endforeach 
        </div>
        
    </main>
</body>
</html>