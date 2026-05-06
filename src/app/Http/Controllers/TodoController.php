<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use App\Http\Requests\TodoRequest;

class TodoController extends Controller
{
    public function index()
    {
        $lists = Todo::all();
        //dd($lists);
        return view('index', ['lists' => $lists]);
    }

    public function create(TodoRequest $request)
    {

        $form = $request->all();

        unset($form['_token']);

        Todo::create($form);
        $lists = Todo::all();
        //dd($lists);
        //redirect+withでsessionに送られる
        return redirect('/')->with('message', 'ToDoを作成しました');
    }

    public function update(Request $request)
    {
        //dd($request);
        Todo::find($request->id)->update([
            'todo' => $request->todo
        ]);
        return redirect('/')->with('message', 'Todoを更新しました');
    }

    public function delete(Request $request)
    {
        Todo::find($request->id)->delete();
        return redirect('/')->with('message', 'Todoを削除しました');
    }
}
